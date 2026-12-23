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

        $tables = sector()->booksTables();
        $services = $tables ? collect() : Service::query()->published()->get();
        $service = $services->firstWhere('id', (int) old('service_id', $request->integer('service')));

        $everybody = TeamMember::query()->bookable()->get();
        $team = $service?->offeredBy($everybody) ?? $everybody;
        $wanted = $request->integer('with') ?: (int) old('team_member_id');
        $most = $tables ? max(1, (int) $everybody->max('seats')) : null;
        $guests = $tables ? min($most, max(1, $request->integer('guests') ?: (int) old('guests') ?: min(2, $everybody->firstWhere('id', $wanted)?->seats ?? 2))) : null;

        // A party gets the smallest table that fits, so the big ones stay free for bigger parties.
        $team = $team->filter(fn (TeamMember $member) => $member->seatsFor($guests))->values();
        $member = $team->firstWhere('id', $wanted) ?? $team->sortBy(fn (TeamMember $member) => $tables ? $member->seats ?? 100 : 0)->first();

        return view(sector()->view('appointment.create'), [
            'team' => $team,
            'canChoose' => $everybody->count() > 1 && $team->isNotEmpty(),
            'member' => $member,
            'guests' => $guests,
            'mostGuests' => $most,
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
        $service = sector()->booksTables() ? null : Service::query()->find($request->validated('service_id'));
        $minutes = $availability->minutesFor($service);
        $time = CarbonImmutable::createFromFormat('Y-m-d H:i', $request->validated('time'))->startOfMinute();
        $taken = fn () => ValidationException::withMessages(['time' => label('appointment.taken')]);

        // The page only offers people who do this service, so this is an old page or a made-up request.
        throw_if($service?->offeredBy(collect([$member]))->isEmpty(), ValidationException::withMessages(['service_id' => label('appointment.other_person')]));
        throw_unless($member->seatsFor((int) $request->validated('guests')), ValidationException::withMessages(['guests' => label('appointment.too_small')]));
        throw_unless($availability->isFree($member, $time, $minutes), $taken);

        try {
            $appointment = Appointment::query()->create([
                ...$request->safe()->only(['guests', 'answer', 'name', 'phone', 'email', 'note']),
                'team_member_id' => $member->id,
                'service_id' => $service?->id,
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

    /** Export an appointment without exposing visitor details. */
    public function calendar(Appointment $appointment): Response
    {
        abort_unless(in_array($appointment->status, ['pending', 'confirmed'], true), 404);

        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//SectorKit//Appointments//EN',
            'BEGIN:VEVENT',
            'UID:'.hash('sha256', $appointment->reference).'@sectorkit',
            'DTSTAMP:'.now()->utc()->format('Ymd\THis\Z'),
            'DTSTART:'.$appointment->starts_at->utc()->format('Ymd\THis\Z'),
            'DTEND:'.$appointment->ends_at->utc()->format('Ymd\THis\Z'),
            'SUMMARY:'.label('appointment.calendar_title'),
            'STATUS:'.($appointment->status === 'pending' ? 'TENTATIVE' : 'CONFIRMED'),
            'END:VEVENT',
            'END:VCALENDAR',
        ];

        return response(implode("\r\n", $lines)."\r\n", 200, [
            'Content-Type' => 'text/calendar; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="appointment.ics"',
            'X-Robots-Tag' => 'noindex',
            'Cache-Control' => 'no-store, private',
            'Referrer-Policy' => 'no-referrer',
        ]);
    }
}
