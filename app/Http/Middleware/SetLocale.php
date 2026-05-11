<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->session()->get('locale');

        if (!$locale && $request->hasCookie('locale')) {
            $locale = $request->cookie('locale');
        }

        if (!$locale) {
            $locale = $this->detectBrowserLocale($request);
        }

        if (in_array($locale, ['ar', 'fr', 'en'])) {
            app()->setLocale($locale);
            \Log::info("SetLocale middleware executed. Target Locale: " . $locale . " App Locale now: " . app()->getLocale());
        }

        return $next($request);
    }

    private function detectBrowserLocale(Request $request): string
    {
        $accept = $request->header('Accept-Language', '');
        if (str_contains($accept, 'fr')) return 'fr';
        if (str_contains($accept, 'en')) return 'en';
        return 'ar';
    }
}
