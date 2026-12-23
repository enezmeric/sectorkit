<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\AppointmentUpdated;
use App\Models\Appointment;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function index(Request $request): View
    {
        $filter = in_array($request->query('show'), ['past', 'pending', 'cancelled'], true) ? $request->query('show') : 'upcoming';

        $query = Appointment::query()->with(['teamMember', 'service']);

        match ($filter) {
            'past' => $query->where('starts_at', '<', now())->where('status', '!=', 'cancelled')->latest('starts_at'),
            'pending' => $query->where('status', 'pending')->orderBy('starts_at'),
            'cancelled' => $query->where('status', 'cancelled')->latest('starts_at'),
            default => $query->where('starts_at', '>=', now())->where('status', '!=', 'cancelled')->orderBy('starts_at'),
        };

        if ($search = trim((string) $request->query('q'))) {
            $query->where(fn ($query) => $query->whereLike('name', "%{$search}%")->orWhereLike('phone', "%{$search}%")->orWhereLike('reference', "%{$search}%"));
        }

        return view('admin.appointments.index', ['filter' => $filter, 'appointments' => $query->paginate(50)->withQueryString()]);
    }

    public function show(Appointment $appointment): View
    {
        return view('admin.appointments.show', ['appointment' => $appointment->load(['teamMember', 'service'])]);
    }

    public function update(Request $request, Appointment $appointment): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(Appointment::STATUSES)]]);
        $changed = $appointment->status !== $data['status'];

        try {
            $appointment->update($data);
        } catch (UniqueConstraintViolationException) {
            return back()->withErrors(['status' => __('admin.slot_reused')]);
        }

        // The visitor hears about confirmations and cancellations only.
        if ($changed && $appointment->email && in_array($appointment->status, ['confirmed', 'cancelled'], true)) {
            rescue(fn () => Mail::to($appointment->email)->send(new AppointmentUpdated($appointment)));
        }

        return back()->with('status', __('admin.saved'));
    }

    public function destroy(Appointment $appointment): RedirectResponse
    {
        $appointment->delete();

        return redirect()->route('admin.appointments.index')->with('status', __('admin.deleted'));
    }
}
