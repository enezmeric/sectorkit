<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\MessageRequest;
use App\Mail\MessageReceived;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function create(): View
    {
        return view(sector()->view('contact'));
    }

    public function store(MessageRequest $request): RedirectResponse
    {
        abort_unless(setting('form_enabled', true), 404);

        // A filled trap field means a bot: answer as usual, store nothing.
        if (! $request->isTrapped()) {
            $message = Message::query()->create([
                ...$request->safe()->only(['name', 'email', 'phone', 'body']),
                'locale' => app()->getLocale(),
                'consented_at' => now(),
            ]);

            if ($to = setting('notification_email')) {
                rescue(fn () => Mail::to($to)->send(new MessageReceived($message)));
            }
        }

        return redirect(lroute('contact').'#form')->with('sent', true);
    }
}
