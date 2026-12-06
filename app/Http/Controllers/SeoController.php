<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * robots.txt and sitemap.xml of every domain (replaces the static
 * public/robots.txt, which couldn't differ per tenant). The central domain
 * lists its public pages and keeps the console out of crawlers; tenant
 * domains are private workspaces with nothing to index.
 */
class SeoController extends Controller
{
    public function robots(Request $request): Response
    {
        $lines = $this->isCentral($request)
            ? ['User-agent: *', 'Disallow: /central', 'Disallow: /soporte/seguimiento', '', 'Sitemap: '.url('/sitemap.xml')]
            : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function sitemap(Request $request): Response
    {
        $paths = $this->isCentral($request) ? ['/' => '1.0'] : [];

        $urls = collect($paths)->map(fn (string $priority, string $path) => sprintf(
            '<url><loc>%s</loc><changefreq>weekly</changefreq><priority>%s</priority></url>',
            e(url($path)),
            $priority,
        ))->implode('');

        return response(
            '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'.$urls.'</urlset>',
            200,
            ['Content-Type' => 'application/xml; charset=UTF-8'],
        );
    }

    private function isCentral(Request $request): bool
    {
        return in_array($request->getHost(), config('tenancy.central_domains', []), true);
    }
}
