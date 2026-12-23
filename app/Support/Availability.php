<?php

namespace App\Support;

use App\Models\Appointment;
use App\Models\Closure;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\WorkingHour;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/** Works out which appointment times are free. */
class Availability
{
    private ?Collection $hours = null;

    /**
     * Free start times of one team member for the coming days. $minutes is how long the visit takes.
     *
     * @return Collection<string, Collection<int, CarbonImmutable>> keyed by date, days without a free time left out
     */
    public function upcoming(TeamMember $member, ?int $days = null, ?int $minutes = null): Collection
    {
        $from = CarbonImmutable::today();
        $to = $from->addDays($days ?? $this->horizon());
        $minutes ??= $this->minutesFor(null);

        $taken = Appointment::query()
            ->where('status', '!=', 'cancelled')
            ->where('team_member_id', $member->id)
            ->where('ends_at', '>', $from)
            ->where('starts_at', '<=', $to->endOfDay())
            ->get(['starts_at', 'ends_at']);

        $closed = Closure::query()
            ->whereBetween('date', [$from->toDateString(), $to->endOfDay()])
            ->pluck('date')
            ->map(fn ($date) => $date->toDateString())
            ->flip();

        $result = collect();

        for ($day = $from; $day <= $to; $day = $day->addDay()) {
            if ($closed->has($day->toDateString())) {
                continue;
            }

            $free = $this->times($day, $minutes)->reject(fn (CarbonImmutable $time) => $taken->contains(
                fn (Appointment $other) => $time < $other->ends_at && $time->addMinutes($minutes) > $other->starts_at
            ))->values();

            if ($free->isNotEmpty()) {
                $result[$day->toDateString()] = $free;
            }
        }

        return $result;
    }

    public function isFree(TeamMember $member, CarbonImmutable $time, ?int $minutes = null): bool
    {
        return (bool) $this->upcoming($member, minutes: $minutes)
            ->get($time->toDateString())
            ?->contains(fn ($slot) => $slot->equalTo($time));
    }

    /** Opening hours of a day, or null when closed. */
    public function hoursFor(CarbonImmutable $day): ?WorkingHour
    {
        if (Closure::query()->whereDate('date', $day)->exists()) {
            return null;
        }

        return $this->openDay($day);
    }

    public function slotMinutes(): int
    {
        return max(5, (int) setting('slot_minutes', 30));
    }

    /** How long a visit for this service takes. Without a length of its own it takes the usual one, or one slot. */
    public function minutesFor(?Service $service): int
    {
        return max(5, (int) ($service?->duration ?: setting('visit_minutes') ?: $this->slotMinutes()));
    }

    public function horizon(): int
    {
        return min(120, max(1, (int) setting('booking_days', 30)));
    }

    /** Every start time that leaves enough room before the break and closing time, past times excluded. */
    private function times(CarbonImmutable $day, int $minutes): Collection
    {
        $times = collect();

        if (! $hours = $this->openDay($day)) {
            return $times;
        }

        $length = $this->slotMinutes();
        $earliest = CarbonImmutable::now()->addMinutes((int) setting('booking_notice', 120));
        $closes = $day->setTimeFromTimeString($hours->closes_at);
        $breakStart = $hours->break_starts_at ? $day->setTimeFromTimeString($hours->break_starts_at) : null;
        $breakEnd = $hours->break_ends_at ? $day->setTimeFromTimeString($hours->break_ends_at) : null;

        for ($start = $day->setTimeFromTimeString($hours->opens_at); $start->addMinutes($minutes) <= $closes; $start = $start->addMinutes($length)) {
            $duringBreak = $breakStart && $breakEnd && $start < $breakEnd && $start->addMinutes($minutes) > $breakStart;

            if (! $duringBreak && $start >= $earliest) {
                $times->push($start);
            }
        }

        return $times;
    }

    private function openDay(CarbonImmutable $day): ?WorkingHour
    {
        $this->hours ??= WorkingHour::query()->get()->keyBy('weekday');
        $hours = $this->hours->get($day->dayOfWeekIso);

        return $hours && $hours->opens_at && $hours->closes_at ? $hours : null;
    }
}
