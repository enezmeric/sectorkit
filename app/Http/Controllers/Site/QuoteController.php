<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\QuoteRequest;
use App\Mail\QuoteReceived;
use App\Models\Quote;
use App\Models\QuoteQuestion;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class QuoteController extends Controller
{
    public function create(Request $request): View
    {
        abort_unless(sector()->has('quotes'), 404);

        return view(sector()->view('quote'), [
            'services' => Service::query()->published()->get(),
            'chosen' => (int) old('service_id', $request->integer('service')),
            'questions' => QuoteQuestion::query()->published()->get(),
        ]);
    }

    public function store(QuoteRequest $request): RedirectResponse
    {
        abort_unless(sector()->has('quotes'), 404);

        // A filled trap field means a bot: answer as usual, store nothing.
        if (! $request->isTrapped()) {
            $quote = Quote::query()->create([
                ...$request->safe()->only(['service_id', 'name', 'phone', 'email', 'note']),
                'answers' => $request->answered(),
                'locale' => app()->getLocale(),
                'consented_at' => now(),
            ]);

            // A mail problem must not lose the request.
            if ($to = setting('notification_email')) {
                rescue(fn () => Mail::to($to)->send(new QuoteReceived($quote)));
            }
        }

        return redirect(lroute('quote').'#form')->with('sent', true);
    }
}
