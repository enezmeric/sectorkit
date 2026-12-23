<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Closure;
use App\Models\WorkingHour;
use App\Support\Settings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function edit(): View
    {
        return view('admin.schedule', [
            'hours' => WorkingHour::query()->get()->keyBy('weekday'),
            'closures' => Closure::query()->where('date', '>=', today())->orderBy('date')->get(),
        ]);
    }

    public function update(Request $request, Settings $settings): RedirectResponse
    {
        $books = sector()->offers('appointments');

        $data = $request->validate([
            'days' => ['required', 'array:1,2,3,4,5,6,7'],
            'days.*.opens_at' => ['nullable', 'required_with:days.*.closes_at', 'date_format:H:i'],
            'days.*.closes_at' => ['nullable', 'required_with:days.*.opens_at', 'date_format:H:i', 'after:days.*.opens_at'],
            'days.*.break_starts_at' => ['nullable', 'required_with:days.*.break_ends_at', 'date_format:H:i'],
            'days.*.break_ends_at' => ['nullable', 'required_with:days.*.break_starts_at', 'date_format:H:i', 'after:days.*.break_starts_at'],
            ...($books ? [
                'slot_minutes' => ['required', 'integer', 'min:5', 'max:240'],
                'visit_minutes' => ['nullable', 'integer', 'min:5', 'max:600'],
                'booking_days' => ['required', 'integer', 'min:1', 'max:120'],
                'booking_notice' => ['required', 'integer', 'min:0', 'max:10080'],
            ] : []),
        ], [], [
            'days.*.opens_at' => __('admin.opens'),
            'days.*.closes_at' => __('admin.closes'),
            'days.*.break_starts_at' => __('admin.break_start'),
            'days.*.break_ends_at' => __('admin.break_end'),
            'slot_minutes' => __('admin.slot_minutes'),
            'visit_minutes' => __('admin.visit_minutes'),
            'booking_days' => __('admin.booking_days'),
            'booking_notice' => __('admin.booking_notice'),
        ]);

        foreach ($data['days'] as $weekday => $times) {
            WorkingHour::query()->updateOrCreate(['weekday' => $weekday], $times);
        }

        if ($books) {
            $settings->put([
                'slot_minutes' => (int) $data['slot_minutes'],
                'visit_minutes' => isset($data['visit_minutes']) ? (int) $data['visit_minutes'] : null,
                'booking_days' => (int) $data['booking_days'],
                'booking_notice' => (int) $data['booking_notice'],
            ]);
        }

        return back()->with('status', __('admin.saved'));
    }

    public function storeClosure(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'reason' => ['nullable', 'array'],
            'reason.*' => ['nullable', 'string', 'max:120'],
        ], [], ['date' => __('admin.date')]);

        $closure = Closure::query()->whereDate('date', $data['date'])->first() ?? new Closure(['date' => $data['date']]);
        $closure->reason = array_filter($data['reason'] ?? []);
        $closure->save();

        return back()->with('status', __('admin.saved'));
    }

    public function destroyClosure(Closure $closure): RedirectResponse
    {
        $closure->delete();

        return back()->with('status', __('admin.deleted'));
    }
}
