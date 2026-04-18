<?php

namespace App\Support;

class CrawlAggregator
{
    public static function aggregate(array $pagesApi, array $linksApi, array $resourcesApi, string $auditedUrl): array
    {
        $t = config('seo.thresholds');
        $analyticsPatterns = config('seo.analytics_patterns');

        // ---- Flatten helpers
        $pages = self::collectItems($pagesApi);
        $links = self::collectItems($linksApi);
        $resources = self::collectItems($resourcesApi);

        // find the audited page in `pages` (fall back to first)
        $page = self::findPage($pages, $auditedUrl) ?: ($pages[0] ?? []);
        $meta   = $page['meta'] ?? [];
        $checks = $page['checks'] ?? [];
        $soc    = $meta['social_media_tags'] ?? [];

        // ---- Link-derived metrics
        $byDirection = fn($d) => array_values(array_filter($links, fn($r)=> ($r['direction'] ?? '') === $d));
        $internalLinks = $byDirection('internal');
        $externalLinks = $byDirection('external');

        $brokenExt = count(array_filter($externalLinks, fn($r)=> (bool)($r['is_broken'] ?? false)));
        $brokenInt = count(array_filter($internalLinks, fn($r)=> (bool)($r['is_broken'] ?? false)));
        $redirectingInternal = count(array_filter($internalLinks, fn($r)=> (bool)($r['is_redirect'] ?? false)));
        $disallowedOut = count(array_filter($externalLinks, fn($r)=> (bool)($r['is_disallowed_by_robots'] ?? false)));

        // Incoming dofollow internal links to the audited page
        $incomingDofollow = count(array_filter($internalLinks, function($r) use ($auditedUrl){
            return !$r['is_external'] && ($r['is_dofollow'] ?? false) && (isset($r['target_url']) && self::urlsEqual($r['target_url'], $auditedUrl));
        }));

        // Valid rel attribute (policy)
        $allowedRel = ['nofollow','ugc','sponsored','noopener','noreferrer'];
        $invalidRel = count(array_filter($externalLinks, function($r) use ($allowedRel) {
            $rel = trim(strtolower($r['rel'] ?? ''));
            if ($rel === '') return false; // no rel is fine (policy choice)
            $tokens = preg_split('/\s+/', $rel);
            foreach ($tokens as $tok) {
                if ($tok !== '' && !in_array($tok, $allowedRel, true)) return true;
            }
            return false;
        }));

        // Orphaned page (no incoming internal)
        $incomingInternal = count(array_filter($internalLinks, fn($r)=> isset($r['target_url']) && self::urlsEqual($r['target_url'], $auditedUrl)));
        $isOrphan = ($incomingInternal === 0);

        // ---- Resources-derived: image formats/sizes + analytics
        $images = array_values(array_filter($resources, fn($r)=> str_starts_with($r['content_type'] ?? '', 'image/')));
        $modernCnt = count(array_filter($images, fn($r)=> in_array($r['content_type'] ?? '', ['image/webp','image/avif'], true)));
        $legacyCnt = count($images) - $modernCnt;
        $oversizedImg = count(array_filter($images, fn($r)=> (int)($r['transfer_size'] ?? 0) > (1024 * config('seo.thresholds.image_kb_max')) ));

        $analyticsFound = [];
        foreach ($analyticsPatterns as $name => $needle) {
            $hit = array_filter($resources, function($r) use ($needle){
                $hay = strtolower(($r['url'] ?? '') . ' ' . ($r['content'] ?? ''));
                return str_contains($hay, strtolower($needle));
            });
            if (!empty($hit)) $analyticsFound[] = $name;
        }

        // ---- Compose UI JSON
        $externalCount = (int)($meta['external_links_count'] ?? 0);
        $internalCount = (int)($meta['internal_links_count'] ?? 0);

        return [
            'url'        => $page['url'] ?? $auditedUrl,
            'fetched_at' => $page['fetch_time'] ?? null,
            'score_1000' => isset($page['onpage_score']) ? (int) round($page['onpage_score'] * 10) : null,
            'counts' => [
                'internal_links' => $internalCount,
                'external_links' => $externalCount,
                'images'         => (int)($meta['images_count'] ?? count($images)),
                'incoming_internal' => $incomingInternal,
            ],
            'links_panel' => [
                'too_many_external_links' => $externalCount > $t['external_links_max'],
                'redirecting_internal_links' => $redirectingInternal,
                'broken_external_links' => $brokenExt,
                'broken_internal_links' => $brokenInt,
                'disallowed_outlinks' => $disallowedOut,
                'invalid_rel_count' => $invalidRel,
                'incoming_dofollow_internal_links' => $incomingDofollow,
                'is_orphan' => $isOrphan,
            ],
            'images_panel' => [
                'missing_alt'   => (bool)($checks['no_image_alt'] ?? false),
                'missing_title' => (bool)($checks['no_image_title'] ?? false),
                'modern_images' => $modernCnt,
                'legacy_images' => $legacyCnt,
                'oversized_images' => $oversizedImg,
            ],
            'content_panel' => [
                'dom_nodes' => $page['total_dom_size'] ?? null,
                'render_blocking' => (bool)($checks['has_render_blocking_resources'] ?? false),
                'js_kb' => (int)ceil(($meta['scripts_size'] ?? 0)/1024),
                'css_kb' => (int)ceil(($meta['stylesheets_size'] ?? 0)/1024),
                'html_kb'=> (int)ceil(($page['size'] ?? 0)/1024),
            ],
            'headers' => $meta['htags'] ?? [],
            'social'  => $soc,
            'canonical' => [
                'present' => !empty($meta['canonical'] ?? null),
                'url'     => $meta['canonical'] ?? null,
                'matches' => isset($meta['canonical']) && self::urlsEqual($meta['canonical'], $page['url'] ?? $auditedUrl),
            ],
            'schema' => [
                'present' => (bool)($checks['has_micromarkup'] ?? false),
                'valid'   => !($checks['has_micromarkup_errors'] ?? false),
            ],
            'robots' => [
                'from_sitemap' => (bool)($checks['from_sitemap'] ?? false),
                'meta_follow'  => (bool)($meta['follow'] ?? true),
                'status_code'  => $page['status_code'] ?? null,
            ],
            'analytics' => [
                'vendors' => $analyticsFound,
            ],
            'raw' => [
                'page' => $page, 'links_sample' => array_slice($links,0,20), 'resources_sample' => array_slice($resources,0,20)
            ]
        ];
    }

    private static function collectItems(array $api): array
    {
        $tasks = $api['tasks'] ?? [];
        if (!$tasks) return [];
        $result = $tasks[0]['result'][0]['items'] ?? [];
        return $result;
    }

    private static function findPage(array $pages, string $url): ?array
    {
        foreach ($pages as $p) {
            if (isset($p['url']) && self::urlsEqual($p['url'], $url)) return $p;
        }
        return null;
    }

    private static function urlsEqual(string $a, string $b): bool
    {
        $na = rtrim($a,'/'); $nb = rtrim($b,'/');
        return strcasecmp($na, $nb) === 0;
    }
}
