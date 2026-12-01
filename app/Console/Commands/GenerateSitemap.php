<?php

namespace App\Console\Commands;

use App\Services\SitemapService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class GenerateSitemap extends Command
{
    protected $signature = 'sitemap:generate';

    protected $description = 'Generate the XML sitemap with pure DOMDocument (no xmlns:xhtml)';

    public function handle(SitemapService $sitemapService): int
    {
        $xml = $sitemapService->generateXml(false);

        file_put_contents(public_path('sitemap.xml'), $xml);
        Cache::put('dynamic_sitemap_xml', $xml, 60 * 60 * 12);

        $this->info('Sitemap generated successfully at public/sitemap.xml!');

        return self::SUCCESS;
    }
}
