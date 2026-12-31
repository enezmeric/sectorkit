<?php

namespace Tests\Feature;

use App\Admin\ContentTypes;
use App\Admin\SettingGroups;
use App\Mail\AppointmentUpdated;
use App\Models\Appointment;
use App\Models\Message;
use App\Models\Post;
use App\Models\QuoteQuestion;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\User;
use App\Models\WorkingHour;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTest extends TestCase
{
    private function appointment(array $data = []): Appointment
    {
        return Appointment::query()->create(['team_member_id' => $this->demoId(TeamMember::class), 'service_id' => $this->demoId(Service::class), 'starts_at' => '2027-06-08 10:00', 'ends_at' => '2027-06-08 10:30', 'name' => 'Visitor', 'phone' => '555', 'email' => 'v@example.com', 'locale' => 'tr', 'consented_at' => now(), ...$data]);
    }

    public function test_every_admin_page_needs_an_admin(): void
    {
        $service = $this->demoId(Service::class);
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->delete("/admin/content/services/{$service}")->assertRedirect('/admin/login');

        $visitor = User::query()->create(['name' => 'V', 'email' => 'v@example.com', 'password' => 'long enough secret'])->fresh();
        $this->actingAs($visitor)->get('/admin')->assertForbidden();
        $this->actingAs($visitor)->delete("/admin/content/services/{$service}")->assertForbidden();
        $this->assertNotNull(Service::query()->find($service));
    }

    public function test_sign_in_and_out(): void
    {
        $this->admin();
        $this->post('/admin/login', ['email' => 'admin@example.com', 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/admin/login', ['email' => 'admin@example.com', 'password' => 'correct horse battery'])->assertRedirect('/admin');
        $this->assertAuthenticated();
        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_someone_without_admin_rights_cannot_sign_in(): void
    {
        User::query()->create(['name' => 'V', 'email' => 'v@example.com', 'password' => 'long enough secret']);
        $this->post('/admin/login', ['email' => 'v@example.com', 'password' => 'long enough secret'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_sign_in_is_rate_limited(): void
    {
        for ($i = 0; $i < 12; $i++) {
            $status = $this->post('/admin/login', ['email' => 'admin@example.com', 'password' => 'x'])->getStatusCode();
        }

        $this->assertSame(429, $status);
    }

    public function test_every_admin_page_opens_in_both_languages(): void
    {
        $appointment = $this->appointment();
        $message = Message::query()->create(['name' => 'M', 'email' => 'm@example.com', 'body' => 'Hello', 'locale' => 'en', 'consented_at' => now()]);
        $paths = ['', '/appointments', '/appointments?show=past', '/appointments?show=pending', '/appointments?show=cancelled', "/appointments/{$appointment->id}", '/messages', "/messages/{$message->id}", '/schedule', '/users', '/account'];

        foreach (array_keys(SettingGroups::all()) as $group) {
            $paths[] = "/settings/{$group}";
        }

        QuoteQuestion::query()->create(['question' => ['en' => 'Which floor?'], 'position' => 1]);

        foreach (ContentTypes::all() as $type => $config) {
            $id = $config['model']::query()->min('id');
            array_push($paths, "/content/{$type}", "/content/{$type}/create", "/content/{$type}/{$id}/edit");
        }

        $admin = $this->admin();

        foreach (['en', 'tr'] as $locale) {
            $admin->update(['locale' => $locale]);

            foreach ($paths as $path) {
                $response = $this->actingAs($admin)->get('/admin'.$path)->assertOk();
                $this->assertDoesNotMatchRegularExpression('/\b(admin|site)\.[a-z_]+(\.[a-z_]+)*(?=[<" ])/', strip_tags($response->getContent()), "Untranslated text on /admin{$path} ({$locale})");
            }
        }
    }

    public function test_content_can_be_created_edited_and_deleted(): void
    {
        $this->actingAs($this->admin());

        $this->post('/admin/content/services', ['title' => ['en' => 'Eye test', 'tr' => 'Göz muayenesi'], 'is_published' => '1'])->assertSessionHasNoErrors();
        $service = Service::query()->latest('id')->first();
        $this->assertSame(['en' => 'eye-test', 'tr' => 'goz-muayenesi'], $service->slug);
        $this->get('/tr/hizmetler/goz-muayenesi')->assertOk();

        $this->put("/admin/content/services/{$service->id}", ['title' => ['en' => 'Eye check'], 'slug' => $service->slug])->assertSessionHasNoErrors();
        $this->assertFalse($service->refresh()->is_published);
        $this->get('/en/services/eye-test')->assertNotFound();

        $this->delete("/admin/content/services/{$service->id}");
        $this->assertNull(Service::query()->find($service->id));
    }

    public function test_two_records_cannot_share_an_address(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/content/services', ['title' => ['en' => 'General check-up']])
            ->assertSessionHasErrors('slug.en');
    }

    public function test_only_images_can_be_uploaded(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());
        $data = ['name' => 'Dr. New', 'title' => ['en' => 'Doctor']];

        $this->post('/admin/content/team', [...$data, 'photo' => UploadedFile::fake()->createWithContent('shell.php', '<?php echo 1;')])->assertSessionHasErrors('photo');
        $this->post('/admin/content/team', [...$data, 'photo' => UploadedFile::fake()->createWithContent('shell.jpg', '<?php echo 1;')])->assertSessionHasErrors('photo');
        $this->post('/admin/content/team', [...$data, 'photo' => UploadedFile::fake()->create('vector.svg', 1, 'image/svg+xml')])->assertSessionHasErrors('photo');
        $this->post('/admin/content/team', [...$data, 'photo' => UploadedFile::fake()->image('me.png', 200, 200)])->assertSessionHasNoErrors();

        $photo = TeamMember::query()->latest('id')->first()->photo;
        $this->assertStringEndsWith('.png', $photo);
        Storage::disk('public')->assertExists($photo);
    }

    public function test_an_article_without_a_date_stays_a_draft(): void
    {
        $this->actingAs($this->admin())->post('/admin/content/posts', ['title' => ['en' => 'Draft post']])->assertSessionHasNoErrors();
        $this->assertNull(Post::query()->latest('id')->first()->published_at);
        $this->get('/en/articles/draft-post')->assertNotFound();
    }

    public function test_confirming_tells_the_visitor_in_their_language(): void
    {
        Mail::fake();
        $appointment = $this->appointment();
        $this->actingAs($this->admin())->patch("/admin/appointments/{$appointment->id}", ['status' => 'confirmed'])->assertSessionHasNoErrors();

        Mail::assertSent(AppointmentUpdated::class, fn ($mail) => $mail->hasTo('v@example.com') && $mail->locale === 'tr');
        $this->assertSame('confirmed', $appointment->refresh()->status);
    }

    public function test_a_cancelled_appointment_cannot_return_to_a_time_that_is_taken(): void
    {
        $old = $this->appointment(['status' => 'cancelled']);
        $this->appointment(['name' => 'Someone else']);

        $this->actingAs($this->admin())->patch("/admin/appointments/{$old->id}", ['status' => 'pending'])->assertSessionHasErrors('status');
    }

    public function test_opening_hours_can_be_changed(): void
    {
        $days = array_fill_keys(range(1, 7), ['opens_at' => '', 'closes_at' => '', 'break_starts_at' => '', 'break_ends_at' => '']);
        $days[7] = ['opens_at' => '10:00', 'closes_at' => '12:00', 'break_starts_at' => '', 'break_ends_at' => ''];
        $rest = ['slot_minutes' => 20, 'booking_days' => 10, 'booking_notice' => 0];

        $this->actingAs($this->admin())->put('/admin/schedule', ['days' => $days, ...$rest])->assertSessionHasNoErrors();
        $this->assertNull(WorkingHour::query()->firstWhere('weekday', 1)->opens_at);
        $this->get('/en/appointment?with=1')->assertSee('2027-06-13 10:20')->assertDontSee('2027-06-14 09:00');

        $days[7]['closes_at'] = '09:00';
        $this->put('/admin/schedule', ['days' => $days, ...$rest])->assertSessionHasErrors('days.7.closes_at');
    }

    public function test_changing_the_password_needs_the_current_one(): void
    {
        $admin = $this->admin();
        $new = ['password' => 'a brand new secret', 'password_confirmation' => 'a brand new secret'];
        $base = ['name' => 'Admin', 'email' => $admin->email, 'locale' => 'en'];

        $this->actingAs($admin)->put('/admin/account', [...$base, ...$new])->assertSessionHasErrors('current_password');
        $this->put('/admin/account', [...$base, 'email' => 'new@example.com'])->assertSessionHasErrors('current_password');
        $this->put('/admin/account', [...$base, ...$new, 'current_password' => 'correct horse battery'])->assertSessionHasNoErrors();
        $this->assertTrue(password_verify('a brand new secret', $admin->refresh()->password));
    }

    public function test_settings_reject_unsafe_links(): void
    {
        $this->actingAs($this->admin())
            ->put('/admin/settings/location', ['map_url' => 'javascript:alert(1)'])
            ->assertSessionHasErrors('map_url');
    }
}
