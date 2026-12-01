<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SitemapService
{
    private const SITEMAP_NS = 'http://www.sitemaps.org/schemas/sitemap/0.9';

    /**
     * Render dynamic XML sitemap with 12h caching using pure DOMDocument (no xmlns:xhtml).
     */
    public function generateXml(bool $useCache = true): string
    {
        $build = function (): string {
            $dom = new \DOMDocument('1.0', 'UTF-8');
            $dom->formatOutput = true;

            $urlset = $dom->createElementNS(self::SITEMAP_NS, 'urlset');
            $dom->appendChild($urlset);

            // 1. Homepage
            $this->appendUrlNode($dom, $urlset, url('/'), Carbon::now(), 'daily', '1.0');

            // 2. Product Categories
            $this->appendModuleSlugs($dom, $urlset, 'tp_cate_products', '0.8', 'weekly');

            // 3. Products
            $this->appendModuleSlugs($dom, $urlset, 'tp_products', '0.9', 'daily');

            // 4. News Categories
            $this->appendModuleSlugs($dom, $urlset, 'tp_cate_news', '0.7', 'weekly');

            // 5. News Articles
            $this->appendModuleSlugs($dom, $urlset, 'tp_news', '0.8', 'weekly');

            // 6. Static Pages
            $this->appendModuleSlugs($dom, $urlset, 'tp_pages', '0.6', 'monthly');

            $xml = $dom->saveXML() ?: '';

            return ltrim($xml, "\xEF\xBB\xBF\r\n\t ");
        };

        if (! $useCache) {
            return $build();
        }

        return Cache::remember('dynamic_sitemap_xml', 60 * 60 * 12, $build);
    }

    protected function appendModuleSlugs(
        \DOMDocument $dom,
        \DOMElement $urlset,
        string $table,
        string $priority,
        string $frequency
    ): void {
        if (! Schema::hasTable($table)) {
            return;
        }

        $rows = DB::table($table)
            ->where('status', 1)
            ->select('slug', 'updated_at', 'created_at')
            ->get();

        foreach ($rows as $row) {
            $lastmod = Carbon::parse($row->updated_at ?? $row->created_at ?? now());
            $slugs = [];

            if (! empty($row->slug)) {
                if (is_string($row->slug) && (str_starts_with($row->slug, '{') || str_starts_with($row->slug, '['))) {
                    $slugs = json_decode($row->slug, true) ?: [];
                } elseif (is_string($row->slug)) {
                    $slugs = ['vi' => $row->slug];
                }
            }

            foreach ($slugs as $loc => $slugVal) {
                if (! empty($slugVal)) {
                    $path = ($loc === 'vi' || $loc === 'vn')
                        ? '/' . ltrim($slugVal, '/')
                        : '/' . $loc . '/' . ltrim($slugVal, '/');

                    $this->appendUrlNode($dom, $urlset, url($path), $lastmod, $frequency, $priority);
                }
            }
        }
    }

    protected function appendUrlNode(
        \DOMDocument $dom,
        \DOMElement $urlset,
        string $loc,
        Carbon $lastmod,
        string $changefreq,
        string $priority
    ): void {
        $urlNode = $dom->createElementNS(self::SITEMAP_NS, 'url');

        $locNode = $dom->createElementNS(self::SITEMAP_NS, 'loc');
        $locNode->appendChild($dom->createTextNode($loc));
        $urlNode->appendChild($locNode);

        $lastmodNode = $dom->createElementNS(self::SITEMAP_NS, 'lastmod');
        $lastmodNode->appendChild($dom->createTextNode($lastmod->toAtomString()));
        $urlNode->appendChild($lastmodNode);

        $freqNode = $dom->createElementNS(self::SITEMAP_NS, 'changefreq');
        $freqNode->appendChild($dom->createTextNode($changefreq));
        $urlNode->appendChild($freqNode);

        $priorityNode = $dom->createElementNS(self::SITEMAP_NS, 'priority');
        $priorityNode->appendChild($dom->createTextNode($priority));
        $urlNode->appendChild($priorityNode);

        $urlset->appendChild($urlNode);
    }
}
