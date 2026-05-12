<?php

namespace App\Http\Middleware;

use App\Models\Visitor;
use App\Models\PageView;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Jenssegers\Agent\Agent;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitor
{
    public function handle(Request $request, Closure $next): Response
    {
        // Skip admin/operator/client/api routes, bots, and asset requests
        $path = $request->path();
        if ($this->shouldSkip($request, $path)) {
            return $next($request);
        }

        $response = $next($request);

        // Only track successful HTML responses
        if (!$response instanceof Response || $response->getStatusCode() >= 400) {
            return $response;
        }

        try {
            $this->trackVisit($request, $response);
        } catch (\Throwable $e) {
            // Never let tracking break the site
            \Log::warning('Visitor tracking failed: ' . $e->getMessage());
        }

        return $response;
    }

    private function shouldSkip(Request $request, string $path): bool
    {
        // Skip non-GET requests
        if (!$request->isMethod('GET')) {
            return true;
        }

        // Skip admin, operator, client, API routes
        $skipPrefixes = ['admin', 'operator', 'client', 'api', '_debugbar', 'livewire', 'sanctum'];
        foreach ($skipPrefixes as $prefix) {
            if (str_starts_with($path, $prefix)) {
                return true;
            }
        }

        // Skip asset files
        if (preg_match('/\.(js|css|png|jpg|jpeg|gif|svg|ico|woff|woff2|ttf|map)$/i', $path)) {
            return true;
        }

        return false;
    }

    private function trackVisit(Request $request, Response $response): void
    {
        $agent = new Agent();
        $agent->setUserAgent($request->userAgent());

        // Skip bots/crawlers
        if ($agent->isRobot()) {
            return;
        }

        // Get or create visitor ID via cookie
        $visitorId = $request->cookie('visitor_id');
        $isReturning = !empty($visitorId);

        if (!$visitorId) {
            $visitorId = (string) Str::uuid();
        }

        // Detect device type
        $deviceType = 'desktop';
        if ($agent->isTablet()) {
            $deviceType = 'tablet';
        } elseif ($agent->isMobile()) {
            $deviceType = 'mobile';
        }

        // Parse referrer source
        $referrer = $request->header('referer');
        $referrerSource = $this->classifyReferrer($referrer, $request);

        // Detect location (non-blocking)
        $country = null;
        $city = null;
        try {
            $position = \Stevebauman\Location\Facades\Location::get($request->ip());
            if ($position) {
                $country = $position->countryName;
                $city = $position->cityName;
            }
        } catch (\Throwable) {
            // GeoIP may fail, that's fine
        }

        // Get session ID
        $sessionId = $request->session()->getId();

        // Create or update visitor
        $existingVisitor = Visitor::where('visitor_id', $visitorId)
            ->whereDate('created_at', today())
            ->first();

        if ($existingVisitor) {
            $existingVisitor->update([
                'last_visit_at' => now(),
                'is_returning' => true,
            ]);
        } else {
            Visitor::create([
                'visitor_id' => $visitorId,
                'ip_address' => $request->ip(),
                'user_agent' => Str::limit($request->userAgent(), 500),
                'device_type' => $deviceType,
                'browser' => $agent->browser() ?: null,
                'browser_version' => $agent->version($agent->browser()) ?: null,
                'os' => $agent->platform() ?: null,
                'os_version' => $agent->version($agent->platform()) ?: null,
                'country' => $country,
                'city' => $city,
                'language' => $request->getPreferredLanguage() ?? app()->getLocale(),
                'referrer_url' => $referrer ? Str::limit($referrer, 500) : null,
                'referrer_source' => $referrerSource,
                'utm_source' => $request->get('utm_source'),
                'utm_medium' => $request->get('utm_medium'),
                'utm_campaign' => $request->get('utm_campaign'),
                'is_returning' => $isReturning,
                'first_visit_at' => $isReturning ? null : now(),
                'last_visit_at' => now(),
            ]);
        }

        // Record page view
        PageView::create([
            'visitor_id' => $visitorId,
            'session_id' => $sessionId,
            'url' => Str::limit($request->fullUrl(), 500),
            'page_title' => null,
            'created_at' => now(),
        ]);

        // Set cookie for 2 years
        cookie()->queue('visitor_id', $visitorId, 60 * 24 * 365 * 2);
    }

    private function classifyReferrer(?string $referrer, Request $request): string
    {
        // Check UTM parameters first
        $utmSource = strtolower($request->get('utm_source', ''));
        if ($utmSource) {
            if (str_contains($utmSource, 'google')) return 'google';
            if (str_contains($utmSource, 'facebook') || str_contains($utmSource, 'fb')) return 'facebook';
            if (str_contains($utmSource, 'instagram') || str_contains($utmSource, 'ig')) return 'instagram';
            if (str_contains($utmSource, 'tiktok') || str_contains($utmSource, 'tt')) return 'tiktok';
            if (str_contains($utmSource, 'email') || str_contains($utmSource, 'newsletter')) return 'email';
        }

        $utmMedium = strtolower($request->get('utm_medium', ''));
        if (str_contains($utmMedium, 'email')) return 'email';

        if (!$referrer) {
            return 'direct';
        }

        $referrerHost = strtolower(parse_url($referrer, PHP_URL_HOST) ?? '');

        // Check if it's from the same site
        $siteHost = strtolower(parse_url(config('app.url'), PHP_URL_HOST) ?? '');
        if ($referrerHost === $siteHost) {
            return 'direct';
        }

        // Classify by referrer domain
        $patterns = [
            'google' => ['google.com', 'google.co', 'google.dz', 'google.fr', 'googleapis.com'],
            'facebook' => ['facebook.com', 'fb.com', 'fbcdn.net', 'fb.me', 'l.facebook.com'],
            'instagram' => ['instagram.com', 'l.instagram.com'],
            'tiktok' => ['tiktok.com', 'vm.tiktok.com'],
        ];

        foreach ($patterns as $source => $domains) {
            foreach ($domains as $domain) {
                if (str_contains($referrerHost, $domain)) {
                    return $source;
                }
            }
        }

        return 'referral';
    }
}
