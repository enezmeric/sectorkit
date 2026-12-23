<?php

namespace App\Http\Middleware;

use App\Support\Locales;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SetLocale
{
    public function handle(Request $request, Closure $next, string $locale)
    {
        if (! in_array($locale, Locales::visible(), true)) {
            // Links in old emails keep working: an appointment opens in a language that is still on.
            $name = Str::after((string) $request->route()->getName(), "{$locale}.");
            $keeps = str_starts_with($name, 'appointment.');

            return redirect(lroute($keeps ? $name : 'home', $keeps ? $request->route()->originalParameters() : [], Locales::visible()[0]));
        }

        app()->setLocale($locale);
        Carbon::setLocale($locale);

        return $next($request);
    }
}
