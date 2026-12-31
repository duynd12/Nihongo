<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Domain\Shared\Seo\SitemapBuilder;
use App\Http\Controllers\Controller;
use Illuminate\Http\Response;

final class SeoFilesController extends Controller
{
    public function sitemap(SitemapBuilder $sitemap): Response
    {
        return response($sitemap->xml(), 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    /** Outside production nothing is crawlable, so staging copies never get indexed. */
    public function robots(): Response
    {
        $lines = app()->isProduction()
            ? [
                'User-agent: *',
                'Disallow: /admin',
                'Disallow: /dashboard',
                'Disallow: /settings',
                'Disallow: /tim-kiem',
                '',
                'Sitemap: '.route('sitemap'),
            ]
            : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
