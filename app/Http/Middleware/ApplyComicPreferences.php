<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class ApplyComicPreferences
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $user = $user instanceof User ? $user : null;
        $locales = config('comic-security.locales', ['en', 'sw']);

        $locale = $request->session()->get('locale')
            ?? $user?->locale
            ?? config('app.locale');

        if (! is_string($locale) || ! in_array($locale, $locales, true)) {
            $locale = (string) config('app.locale', 'en');
        }

        App::setLocale($locale);

        if ($request->session()->has('low_data_mode')) {
            $lowData = (bool) $request->session()->get('low_data_mode');
        } else {
            $lowData = (bool) ($user?->low_data_mode ?? false);
        }

        View::share('lowDataMode', $lowData);
        View::share('currentLocale', $locale);

        return $next($request);
    }
}
