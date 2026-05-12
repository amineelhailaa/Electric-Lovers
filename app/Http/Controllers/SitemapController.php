<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $products = Product::active()->orderBy('updated_at', 'desc')->get();

        $content = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $content .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        // Landing page
        $content .= $this->url(route('landing'), now()->format('Y-m-d'), 'daily', '1.0');

        // Menu page
        $content .= $this->url(route('menu'), now()->format('Y-m-d'), 'daily', '0.9');

        // Locale switch pages (for language versions)
        foreach (['ar', 'fr', 'en'] as $locale) {
            $content .= $this->url(route('locale.switch', $locale), now()->format('Y-m-d'), 'monthly', '0.3');
        }

        $content .= '</urlset>';

        return response($content, 200)->header('Content-Type', 'application/xml');
    }

    private function url(string $loc, string $lastmod, string $changefreq, string $priority): string
    {
        return "  <url>\n" .
               "    <loc>{$loc}</loc>\n" .
               "    <lastmod>{$lastmod}</lastmod>\n" .
               "    <changefreq>{$changefreq}</changefreq>\n" .
               "    <priority>{$priority}</priority>\n" .
               "  </url>\n";
    }
}
