<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Message;
use App\Models\Page;
use App\Models\Post;
use App\Models\Quote;
use App\Support\DemoLogin;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $upcoming = Appointment::query()->where('status', '!=', 'cancelled')->where('starts_at', '>=', now());
        $offersBooking = sector()->offers('appointments');

        return view('admin.dashboard', [
            'tiles' => array_values(array_filter([
                $offersBooking ? [__('admin.tiles.week'), (clone $upcoming)->where('starts_at', '<', now()->addWeek())->count(), route('admin.appointments.index')] : null,
                $offersBooking ? [__('admin.tiles.pending'), (clone $upcoming)->where('status', 'pending')->count(), route('admin.appointments.index', ['show' => 'pending'])] : null,
                sector()->offers('quotes') ? [__('admin.tiles.quotes'), Quote::query()->where('status', 'new')->count(), route('admin.quotes.index', ['show' => 'new'])] : null,
                [__('admin.tiles.unread'), Message::query()->whereNull('read_at')->count(), route('admin.messages.index')],
                [__('admin.tiles.posts'), Post::query()->published()->count(), route('admin.content.index', 'posts')],
            ])),
            'steps' => $this->steps(),
            'today' => Appointment::query()->with(['teamMember', 'service'])
                ->whereDate('starts_at', today())->where('status', '!=', 'cancelled')->orderBy('starts_at')->get(),
            'pending' => Appointment::query()->with(['teamMember', 'service'])
                ->where('status', 'pending')->where('starts_at', '>=', now())->orderBy('starts_at')->limit(20)->get(),
            'quotes' => Quote::query()->with('service')->where('status', 'new')->latest()->limit(20)->get(),
            'unread' => Message::query()->whereNull('read_at')->latest()->limit(10)->get(),
        ]);
    }

    /** What is left to do before the site can go live. */
    private function steps(): array
    {
        $demo = (require sector()->path('content.php'))['settings'];
        $privacy = Page::query()->firstWhere('key', 'privacy');

        return [
            'account' => ['done' => ! DemoLogin::exists(), 'link' => route('admin.account')],
            'business' => ['done' => setting()->raw('name') !== $demo['name'] && setting('phone') !== $demo['phone'], 'link' => route('admin.settings.edit', 'business')],
            'photos' => ['done' => ! str_contains((string) setting('cover_image'), 'demo-'), 'link' => route('admin.settings.edit', 'look')],
            'mail' => ['done' => filled(setting('notification_email')) && config('mail.default') !== 'log', 'link' => route('admin.settings.edit', 'requests')],
            'privacy' => ['done' => ! $privacy || $privacy->updated_at->gt($privacy->created_at), 'link' => $privacy ? route('admin.content.edit', ['pages', $privacy->id]) : route('admin.content.index', 'pages')],
        ];
    }
}
