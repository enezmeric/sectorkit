<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Message;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'today' => Appointment::query()->with(['teamMember', 'service'])
                ->whereDate('starts_at', today())->where('status', '!=', 'cancelled')->orderBy('starts_at')->get(),
            'pending' => Appointment::query()->with(['teamMember', 'service'])
                ->where('status', 'pending')->where('starts_at', '>=', now())->orderBy('starts_at')->limit(20)->get(),
            'unread' => Message::query()->whereNull('read_at')->latest()->limit(10)->get(),
        ]);
    }
}
