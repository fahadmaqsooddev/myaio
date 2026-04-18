<?php

namespace App\Support;

class InstantPageMapper
{
    public static function map(array $api): array
    {
        $item   = $api['tasks'][0]['result'][0]['items'][0] ?? [];
        $meta   = $item['meta'] ?? [];
        $checks = $item['checks'] ?? [];
        $soc    = $meta['social_media_tags'] ?? [];

        $score1000 = isset($item['onpage_score']) ? (int) round($item['onpage_score'] * 10) : null;

        // Core counts
        $internal = (int) ($meta['internal_links_count'] ?? 0);
        $external = (int) ($meta['external_links_count'] ?? 0);
        $images   = (int) ($meta['images_count'] ?? 0);
        $jsKB     = (int) ceil(($meta['scripts_size'] ?? 0) / 1024);
        $cssKB    = (int) ceil(($meta['stylesheets_size'] ?? 0) / 1024);
        $htmlKB   = (int) ceil(($item['size'] ?? 0) / 1024);

        return [
            'url'        => $item['url'] ?? null,
            'fetched_at' => $item['fetch_time'] ?? null,
            'score_1000' => $score1000,

            'counts' => compact('internal','external','images','jsKB','cssKB','htmlKB'),

            // Map key checks into categories
            'checks' => [
                // Links
                'broken_links'     => (bool)($item['broken_links'] ?? false),
                'https_links'      => !(bool)($checks['https_to_http_links'] ?? false),

                // Content
                'render_blocking'  => (bool)($checks['has_render_blocking_resources'] ?? false),
                'low_content_rate' => (bool)($checks['low_content_rate'] ?? false),

                // Images
                'no_image_alt'     => (bool)($checks['no_image_alt'] ?? false),
                'no_image_title'   => (bool)($checks['no_image_title'] ?? false),

                // Titles & Meta
                'title_too_long'   => (bool)($checks['title_too_long'] ?? false),
                'title_too_short'  => (bool)($checks['title_too_short'] ?? false),
                'duplicate_title'  => (bool)($item['duplicate_title'] ?? false),
                'duplicate_meta'   => (bool)($checks['duplicate_meta_tags'] ?? false),
                'no_description'   => (bool)($checks['no_description'] ?? false),

                // Robots & Sitemap
                'robots'           => !$checks['is_broken'] ?? true,
                'sitemap'          => (bool)($checks['from_sitemap'] ?? false),

                // Schema
                'has_schema'       => (bool)($checks['has_micromarkup'] ?? false),
                'schema_errors'    => (bool)($checks['has_micromarkup_errors'] ?? false),

                // Canonical
                'canonical'        => (bool)($checks['canonical'] ?? false),

                // Analytics
                'analytics'        => isset($meta['generator']) || isset($meta['google_analytics']) || false,
            ],

            'meta' => [
                'title'           => $meta['title'] ?? '',
                'title_length'    => $meta['title_length'] ?? null,
                'description'     => $meta['description'] ?? '',
                'description_len' => $meta['description_length'] ?? null,
                'htags'           => $meta['htags'] ?? [],
                'favicon'         => $meta['favicon'] ?? '',
                'social'          => $soc,
            ],

            'raw' => $item
        ];
    }
}
 