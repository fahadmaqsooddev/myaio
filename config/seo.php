<?php
return [
    'thresholds' => [
        'external_links_max' => 20,
        'dom_nodes_warning'  => 1500,
        'js_kb_max'          => 300,
        'css_kb_max'         => 300,
        'html_kb_max'        => 1024, // 1 MB
        'title_min'          => 30,
        'title_max'          => 60,
        'h2_min'             => 20,
        'h2_max'             => 70,
        'twitter_title_max'  => 55,
        'twitter_desc_max'   => 125,
        'og_title_max'       => 60,
        'og_desc_max'        => 65,
        'image_kb_max'       => 100,
    ],

    'analytics_patterns' => [
        'google_tag_manager' => 'googletagmanager.com',
        'gtag'               => 'gtag(',
        'google_analytics'   => 'analytics.js',
        'hotjar'             => 'static.hotjar.com',
        'clarity'            => 'clarity.ms',
        'mouseflow'          => 'mouseflow.com',
    ],
];
