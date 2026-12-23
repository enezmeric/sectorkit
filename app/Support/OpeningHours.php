<?php

namespace App\Support;

use App\Models\WorkingHour;
use Carbon\CarbonImmutable;

/** Opening hours as visitors read them. */
class OpeningHours
{
    public function __construct(private readonly Availability $availability) {}

    /** @return list<array{day: string, today: bool, hours: ?string, break: ?string}> */
    public function week(): array
    {
        $saved = WorkingHour::query()->get()->keyBy('weekday');
        $monday = CarbonImmutable::now()->startOfWeek(CarbonImmutable::MONDAY);
        $rows = [];

        for ($day = 1; $day <= 7; $day++) {
            $hours = $saved->get($day);
            $open = $hours?->opens_at && $hours->closes_at;

            $rows[] = [
                'day' => $monday->addDays($day - 1)->isoFormat('dddd'),
                'today' => $day === CarbonImmutable::now()->dayOfWeekIso,
                'hours' => $open ? "{$hours->opens_at} – {$hours->closes_at}" : null,
                'break' => $open && $hours->break_starts_at ? label('hours.break', ['from' => $hours->break_starts_at, 'to' => $hours->break_ends_at]) : null,
            ];
        }

        return $rows;
    }

    /** @return array{open: bool, text: string} */
    public function now(): array
    {
        $now = CarbonImmutable::now();
        $hours = $this->availability->hoursFor($now->startOfDay());
        $time = $now->format('H:i');

        return match (true) {
            ! $hours, $time >= $hours->closes_at => ['open' => false, 'text' => label('hours.closed_now')],
            $time < $hours->opens_at => ['open' => false, 'text' => label('hours.opens_at', ['time' => $hours->opens_at])],
            $hours->break_starts_at && $time >= $hours->break_starts_at && $time < $hours->break_ends_at => ['open' => false, 'text' => label('hours.on_break', ['time' => $hours->break_ends_at])],
            default => ['open' => true, 'text' => label('hours.open_until', ['time' => $hours->closes_at])],
        };
    }
}
