<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\AppointmentRequest;
use App\Mail\AppointmentReceived;
use App\Mail\AppointmentUpdated;
use App\Models\Appointment;
use App\Models\Service;
use App\Models\TeamMember;
use App\Support\Availability;
use Carbon\CarbonImmutable;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function __construct()
    {
        // People who already have an appointment can still open and cancel it when booking is switched off.
        abort_unless(sector()->offers('appointments'), 404);
    }

    public function create(Request $request, Availability $availability): View
    {
        abort_unless(sector()->has('appointments'), 404);

        $team = TeamMember::query()->bookable()->get();
        $wanted = $request->integer('with') ?: (int) old('team_member_id');
        $member = $team->firstWhere('id', $wanted) ?? $team->first();

        $services = Service::query()->published()->get();
        $service = $services->firstWhere('id', (int) old('service_id', $request->integer('service')));

        return view(sector()->view('appointment.create'), [
            'team' => $team,
            'member' => $member,
            'services' => $services,
            'service' => $service,
            'minutes' => $availability->minutesFor($service),
            'days' => $member ? $availability->upcoming($member, minutes: $availability->minutesFor($service)) : collect(),
            'selectedTime' => old('time', $request->string('time')->toString()),
        ]);
    }

    public function store(AppointmentRequest $request, Availability $availability): RedirectResponse
    {
        abort_unless(sector()->has('appointments'), 404);

        if ($request->isTrapped()) {
            return redirect(lroute('home'));
        }

        $member = TeamMember::query()->bookable()->findOrFail($request->integer('team_member_id'));
        $minutes = $availability->minutesFor(Service::query()->find($request->validated('service_id')));
        $time = CarbonImmutable::createFromFormat('Y-m-d H:i', $request->validated('time'))->startOfMinute();
        $taken = fn () => ValidationException::withMessages(['time' => label('appointment.taken')]);

        throw_unless($availability->isFree($member, $time, $minutes), $taken);

        try {
            $appointment = Appointment::query()->create([
                ...$request->safe()->only(['service_id', 'name', 'phone', 'email', 'note']),
                'team_member_id' => $member->id,
                'starts_at' => $time,
                'ends_at' => $time->addMinutes($minutes),
                'locale' => app()->getLocale(),
                'consented_at' => now(),
            ]);
        } catch (UniqueConstraintViolationException) {
            // Someone else took the same time a moment ago.
            throw $taken();
        }

        // A mail problem must not lose the booking.
        if ($to = setting('notification_email')) {
            rescue(fn () => Mail::to($to)->send(new AppointmentReceived($appointment)));
        }

        if ($appointment->email) {
            rescue(fn () => Mail::to($appointment->email)->send(new AppointmentUpdated($appointment)));
        }

        return redirect(lroute('appointment.show', $appointment->reference));
    }

    /** Anyone with the link can open this page, so it shows no personal details. */
    public function show(Appointment $appointment): Response
    {
        $appointment->load(['teamMember', 'service']);

        return response()
            ->view(sector()->view('appointment.show'), ['appointment' => $appointment])
            ->withHeaders(['X-Robots-Tag' => 'noindex', 'Cache-Control' => 'no-store, private', 'Referrer-Policy' => 'no-referrer']);
    }
}
