<?php

namespace Tests\Feature;

use App\Mail\AppointmentReceived;
use App\Models\Appointment;
use App\Models\TeamMember;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class VeterinarianPackTest extends TestCase
{
    protected string $sector = 'veterinarian';

    private function book(array $data)
    {
        return $this->from('/en/appointment')->post('/en/appointment', [
            'team_member_id' => TeamMember::query()->first()->id, 'time' => '2027-06-08 09:00',
            'name' => 'Test Visitor', 'phone' => '+90 555 111 22 33', 'consent' => '1', ...$data,
        ]);
    }

    public function test_every_page_opens_in_both_languages(): void
    {
        foreach (['/en', '/tr', '/en/services', '/tr/hizmetler/yasli-hayvanlar', '/en/team/turgut-camgoz', '/tr/ekip', '/en/articles/cat-in-the-carrier', '/tr/iletisim', '/en/appointment', '/tr/randevu', '/llms.txt'] as $path) {
            $this->get($path)->assertOk()->assertDontSee('>site.', false)->assertDontSee('Doctors');
        }

        $this->get('/en')->assertSee('"@type":"VeterinaryCare"', false)->assertSee('Do not book, call:');
    }

    public function test_an_own_cover_photo_gets_a_normal_frame(): void
    {
        $this->get('/en')->assertSee('class="animals is-row"', false);

        setting()->put(['cover_image' => 'uploads/our-clinic.webp']);
        $this->get('/en')->assertSee('class="animals"', false)->assertSee('our-clinic.webp');
    }

    public function test_the_visitor_answers_the_owners_question(): void
    {
        Mail::fake();
        setting()->put(['notification_email' => 'owner@example.com']);

        $this->get('/tr/randevu')->assertSee('Hangi hayvan ve adı ne?');
        $this->book([])->assertSessionHasErrors('answer');
        $this->book(['answer' => str_repeat('a', 201)])->assertSessionHasErrors('answer');
        $this->book(['answer' => 'Cat, <b>Duman</b>'])->assertSessionHasNoErrors();

        $appointment = Appointment::query()->sole();
        $this->assertSame('Cat, <b>Duman</b>', $appointment->answer);

        // The owner sees it in the panel. Emails and the public page do not carry it.
        $this->actingAs($this->admin(['locale' => 'en']))->get("/admin/appointments/{$appointment->id}")
            ->assertSee('What animal is it, and what is its name?')->assertSee('Cat, <b>Duman</b>');
        $this->get('/admin/appointments')->assertSee('Cat, <b>Duman</b>');
        $this->get("/en/appointment/{$appointment->reference}")->assertOk()->assertDontSee('Duman');
        Mail::assertSent(AppointmentReceived::class, fn (AppointmentReceived $mail) => ! str_contains($mail->render(), 'Duman'));
    }

    public function test_the_owner_changes_the_question_or_asks_nothing(): void
    {
        $this->actingAs($this->admin(['locale' => 'en']))->get('/admin/settings/requests')
            ->assertSee('Your own question on the booking form')->assertSee('People have to answer it');

        setting()->put(['booking_question_required' => false]);
        $this->book([])->assertSessionHasNoErrors();

        // An answer to a question that is not asked is ignored.
        setting()->put(['booking_question' => null, 'booking_question_required' => true]);
        $this->get('/en/appointment')->assertDontSee('name="answer"', false);
        $this->book(['time' => '2027-06-08 10:00', 'answer' => 'Hello'])->assertSessionHasNoErrors();
        $this->assertSame(0, Appointment::query()->whereNotNull('answer')->count());
    }
}
