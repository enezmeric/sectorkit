<?php

namespace Tests\Feature;

use App\Admin\SettingGroups;
use App\Models\Appointment;
use App\Models\Post;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\User;
use App\Support\HomeSections;
use App\Support\Settings;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    /** Send a settings page the way the browser does: unticked switches are missing. */
    private function save(string $group, array $changes = [])
    {
        $data = [];

        foreach (SettingGroups::all()[$group] as $field) {
            $value = app(Settings::class)->raw($field->name) ?? $field->default;

            if ($field->type === 'toggle') {
                $data += $value ? [$field->name => '1'] : [];
            } elseif ($field->type === 'sections') {
                $data[$field->name] = array_map(fn ($section) => $section['on'] ? ['on' => '1', 'position' => $section['position']] : ['position' => $section['position']], HomeSections::all());
            } elseif ($field->type !== 'image') {
                $data[$field->name] = $value;
            }
        }

        return $this->actingAs(User::query()->firstWhere('is_admin', true) ?? $this->admin())
            ->put("/admin/settings/{$group}", array_filter(array_replace_recursive($data, $changes), fn ($value) => $value !== false));
    }

    public function test_every_group_can_be_saved_without_changing_the_site(): void
    {
        $before = $this->get('/en')->getContent();

        foreach (array_keys(SettingGroups::all()) as $group) {
            $this->save($group)->assertSessionHasNoErrors();
        }

        $strip = fn (string $html) => preg_replace('/name="_token" value="[^"]+"/', '', $html);
        $this->assertSame($strip($before), $strip($this->get('/en')->getContent()));
    }

    public function test_whatsapp_button_can_be_changed_moved_and_removed(): void
    {
        $this->get('/tr')->assertSee('https://wa.me/905550000000?text=Merhaba%2C%20randevu', false);

        $this->save('whatsapp', ['whatsapp' => '+44 20 7946 0000', 'whatsapp_label' => ['en' => 'Chat with us'], 'whatsapp_text' => ['en' => 'Hi & hello'], 'whatsapp_side' => 'left']);
        $this->get('/en')->assertSee('https://wa.me/442079460000?text=Hi%20%26%20hello', false)->assertSee('Chat with us')->assertSee('whatsapp is-left', false);

        $this->save('whatsapp', ['whatsapp_button' => false]);
        $this->get('/en')->assertDontSee('class="whatsapp', false);
    }

    public function test_home_sections_can_be_hidden_and_moved(): void
    {
        $this->get('/en')->assertSeeInOrder(['Measuring blood pressure at home', 'Rather talk to somebody?']);

        $this->save('home', ['home_sections' => ['closing' => ['position' => 1], 'posts' => ['on' => null]]]);
        $this->get('/en')->assertDontSee('Measuring blood pressure at home')->assertSeeInOrder(['Rather talk to somebody?', 'General check-up']);
    }

    public function test_a_language_can_be_switched_off(): void
    {
        $this->get('/en')->assertSee('flags/tr.svg', false)->assertSee('hreflang="tr"', false);
        $this->save('languages', ['language_tr' => false]);

        $this->get('/en')->assertDontSee('hreflang="tr"', false)->assertDontSee('flags/', false);
        $this->get('/tr/hizmetler')->assertRedirect('/en');
        $this->get('/', ['Accept-Language' => 'tr'])->assertRedirect('/en');
        $this->get('/sitemap.xml')->assertDontSee('/tr');

        $this->save('languages', ['language_en' => false])->assertSessionHasErrors('language_en');
    }

    public function test_the_default_language_can_be_switched_off(): void
    {
        $this->save('languages', ['language_en' => false])->assertSessionHasNoErrors();

        $this->get('/')->assertRedirect('/tr');
        $this->get('/en')->assertRedirect('/tr');
        $this->get('/tr')->assertOk()->assertDontSee('hreflang="en"', false);
        $this->get('/llms.txt')->assertOk()->assertSee('/tr');
        $this->get('/sitemap.xml')->assertOk()->assertDontSee('/en/');
    }

    public function test_start_language_and_flags(): void
    {
        $this->save('languages', ['start_language' => 'tr', 'show_flags' => false]);

        $this->get('/', ['Accept-Language' => 'en'])->assertRedirect('/tr');
        $this->get('/tr')->assertDontSee('flags/', false)->assertSee('hreflang="en"', false);
    }

    public function test_booking_can_be_switched_off_but_old_appointments_stay_reachable(): void
    {
        $appointment = Appointment::query()->create(['team_member_id' => $this->demoId(TeamMember::class), 'service_id' => $this->demoId(Service::class), 'starts_at' => '2027-06-08 10:00', 'ends_at' => '2027-06-08 10:30', 'name' => 'Visitor', 'phone' => '555', 'email' => 'v@example.com', 'locale' => 'tr', 'consented_at' => now()]);
        $manage = lroute('appointment.show', $appointment->reference, 'tr');
        $this->get($manage)->assertOk();

        $this->save('requests', ['booking_enabled' => false]);

        foreach (['/en', '/en/services/general-check-up', '/en/team/deniz-aksoy', '/en/contact'] as $path) {
            $this->get($path)->assertOk()->assertDontSee('/en/appointment"', false);
        }

        $this->get('/en/appointment')->assertNotFound();
        $this->post('/en/appointment', [])->assertRedirect();
        $this->assertSame(1, Appointment::query()->count());
        $this->get($manage)->assertOk();
        $this->get('/admin/appointments')->assertOk()->assertSee('Visitor');

        $this->save('languages', ['language_tr' => false]);
        $this->get($manage)->assertRedirect(lroute('appointment.show', $appointment->reference, 'en'));
    }

    public function test_message_form_and_menu_links_can_be_hidden(): void
    {
        $this->save('requests', ['form_enabled' => false]);
        $this->get('/en/contact')->assertOk()->assertDontSee('name="body"', false);
        $this->post('/en/contact', ['name' => 'A', 'email' => 'a@example.com', 'body' => 'Hello there', 'consent' => '1'])->assertNotFound();

        $this->save('home', ['menu_posts' => false]);
        $this->get('/en/contact')->assertDontSee('href="'.lroute('posts.index', [], 'en').'"', false);
    }

    public function test_own_colour_must_be_readable(): void
    {
        $this->get('/brand.css')->assertNotFound();
        $this->save('look', ['own_color' => '1', 'brand_color' => '#ffee00'])->assertSessionHasErrors('brand_color');
        $this->save('look', ['own_color' => '1', 'brand_color' => 'red;}'])->assertSessionHasErrors('brand_color');

        $this->save('look', ['own_color' => '1', 'brand_color' => '#0a6b4f'])->assertSessionHasNoErrors();
        $this->get('/brand.css')->assertOk()->assertSee('--brand: #0a6b4f', false)->assertHeader('Content-Type', 'text/css; charset=UTF-8');
        $this->get('/en')->assertSee('/brand.css?c=0a6b4f', false);
    }

    public function test_logo_and_photos_can_be_replaced_and_removed(): void
    {
        $old = setting('cover_image');
        Storage::disk('public')->assertExists($old);

        $this->save('look', ['logo' => UploadedFile::fake()->image('logo.png', 200, 60), 'remove_cover_image' => '1', 'show_credit' => false])->assertSessionHasNoErrors();

        Storage::disk('public')->assertMissing($old);
        Storage::disk('public')->assertExists(setting('logo'));
        $this->get('/en')->assertOk()->assertSee(media(setting('logo')), false)->assertDontSee('demo-hero', false)->assertDontSee('class="credit"', false);
    }

    public function test_texts_can_be_reworded_and_reset(): void
    {
        $this->save('texts', ['text_services' => ['en' => 'What we do <b>']]);
        $this->get('/en')->assertSee('What we do <b>');
        $this->get('/tr')->assertSee('Hizmetler');

        $this->save('texts', ['text_services' => ['en' => null]]);
        $this->get('/en')->assertDontSee('What we do');
    }

    public function test_lists_can_be_searched_and_items_hidden(): void
    {
        $this->actingAs($this->admin());
        $this->get('/admin/content/services?q=ÇOCUK')->assertOk()->assertSee('Child')->assertDontSee('Vaccinations');
        $this->get('/admin/appointments?q=nobody')->assertOk();
        $this->get('/admin/messages?q=nobody')->assertOk();

        $service = Service::query()->firstOrFail();
        $this->patch("/admin/content/services/{$service->id}/toggle")->assertRedirect();
        $this->assertFalse($service->refresh()->is_published);
        $this->patch("/admin/content/services/{$service->id}/toggle");
        $this->assertTrue($service->refresh()->is_published);
        $this->patch('/admin/content/posts/'.Post::query()->value('id').'/toggle')->assertNotFound();
    }

    public function test_people_can_be_added_and_removed(): void
    {
        $admin = $this->admin();
        $new = ['name' => 'Reception', 'email' => 'desk@example.com', 'password' => 'a long enough secret'];

        $this->actingAs($admin)->post('/admin/users', $new)->assertSessionHasErrors('current_password');
        $this->post('/admin/users', [...$new, 'current_password' => 'correct horse battery'])->assertSessionHasNoErrors();

        $user = User::query()->firstWhere('email', 'desk@example.com');
        $this->assertTrue($user->is_admin);

        $this->delete("/admin/users/{$admin->id}")->assertForbidden();
        $this->delete("/admin/users/{$user->id}")->assertRedirect();
        $this->assertModelMissing($user);
    }
}
