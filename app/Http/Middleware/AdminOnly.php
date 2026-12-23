<?php

namespace App\Http\Middleware;

use App\Support\DemoLogin;
use App\Support\Locales;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;

class AdminOnly
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless($request->user()?->is_admin, 403);

        // A trial session must not survive a move to a real server.
        abort_if($request->user()->email === DemoLogin::NAME && ! DemoLogin::allowed($request), 403);

        $locale = $request->user()->locale ?? $request->getPreferredLanguage(Locales::codes());

        if (in_array($locale, Locales::codes(), true)) {
            app()->setLocale($locale);
            Carbon::setLocale($locale);
        }

        $response = $next($request);
        $response->headers->set('Cache-Control', 'no-store, private');

        return $response;
    }
}
