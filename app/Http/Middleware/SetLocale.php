<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

/**
 * Picks the request's language from the "locale" cookie the language
 * switcher sets (resources/js/composables/useLocale.ts), limited to
 * config('app.supported_locales'). Without a choice it stays on
 * config('app.locale') (Spanish): the browser's Accept-Language is
 * deliberately ignored, since many users run English-configured browsers
 * but expect the product in Spanish.
 */
class SetLocale
{
    public const Cookie = 'locale';

    public function handle(Request $request, Closure $next): Response
    {
        /** @var list<string> $supported */
        $supported = config('app.supported_locales', [config('app.locale')]);

        $cookie = $request->cookie(self::Cookie);

        $locale = is_string($cookie) && in_array($cookie, $supported, true)
            ? $cookie
            : config('app.locale');

        App::setLocale($locale);
        Carbon::setLocale($locale);

        return $next($request);
    }
}
