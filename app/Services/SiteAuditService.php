<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class SiteAuditService
{

    private function analyzeHeaderWithOpenAI(array $header, string $baseWebsite): array
    {
        try {
            $apiKey = env('OPENAI_API_KEY');
            if (!$apiKey) {
                return [
                    'status'    => false,
                    'error' => 'Missing OPENAI_API_KEY',
                ];
            }

            // Wrap header in the "data" key so it matches your prompt text
            $jsonBody = json_encode(['data' => ['header' => $header]], JSON_UNESCAPED_SLASHES);
            $template = config('openai_prompts.header_footer_nav');
            // 2) Inject JSON into placeholder
            $prompt = str_replace('{{HEADER_JSON}}', $jsonBody, $template);

            // Your exact calling pattern
            $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type'  => 'application/json',
                ])
                ->timeout(120)
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model' => 'gpt-5.1',
                    'messages' => [
                        [
                            'role'    => 'system',
                            'content' => 'You are an SEO analyst. Return ONLY valid JSON with the specified schema.',
                        ],
                        [
                            'role'    => 'user',
                            'content' => trim($prompt),
                        ],
                    ],
                    'max_completion_tokens' => 3000,
                    'temperature' => 0.8,
                    'top_p'       => 0.9,
                ]);

            if ($response->failed()) {
                return [
                    'status'    => false,
                    'error' => [
                        'status' => $response->status(),
                        'body'   => $response->json() ?: $response->body(),
                    ],
                ];
            }

            $body    = $response->json();
            $content = data_get($body, 'choices.0.message.content');

            if (!is_string($content) || trim($content) === '') {
                return ['status' => false, 'error' => 'OpenAI: empty content'];
            }

            // Handle ```json ... ``` wrapping if model returns that
            $content = trim($content);
            $content = preg_replace('/^```json\s*/i', '', $content);
            $content = preg_replace('/```$/', '', $content);

            $decoded = json_decode($content, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return [
                    'status'    => false,
                    'error' => 'Invalid JSON from OpenAI: ' . json_last_error_msg(),
                    'raw'   => $content,
                ];
            }

            $headerBlock = $decoded['header'] ?? [];
            $summary     = $decoded['summary'] ?? null;

            // Default structures
            $flags = [
                'home'     => false,
                'about'    => false,
                'services' => false,
                'contact'  => false,
            ];

            $links = [
                'home'     => null,
                'about'    => null,
                'services' => null,
                'contact'  => null,
            ];

            // Support both the new format and old boolean format
            foreach (['home', 'about', 'services', 'contact'] as $key) {
                if (!array_key_exists($key, $headerBlock)) {
                    continue;
                }

                $value = $headerBlock[$key];

                // New format: { "exists": bool, "link": "..." }
                if (is_array($value) && array_key_exists('exists', $value)) {
                    $flags[$key] = (bool) ($value['exists'] ?? false);

                    $link = $value['link'] ?? null;
                    $links[$key] = is_string($link) && $link !== '' ? $link : null;
                }
                // Backward-compatible: simple boolean (true/false)
                elseif (is_bool($value)) {
                    $flags[$key] = $value;
                    $links[$key] = null;
                }
            }

            return [
                'status' => true,
                'flags'  => $flags,   // e.g. ['home' => true, 'about' => true, ...]
                'links'  => $links,   // e.g. ['home' => 'https://example.com/', ...]
                'summary'=> $summary,
                'raw'    => $decoded,
            ];

        } catch (\Throwable $e) {
            return [
                'status'    => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    private function checkUrlStatus(string $url, int $timeoutSeconds = 140): array
    {
        $url        = trim($url);
        $statusCode = null;
        $isActive   = false;
        $error      = null;

        if ($url === '') {
            return [
                'url'         => $url,
                'status_code' => null,
                'active'      => false,
                'error'       => 'empty_url',
            ];
        }

        try {
            // small timeout to avoid hanging too long
            $resp       = Http::timeout($timeoutSeconds)->get($url);
            $statusCode = $resp->status();

            // consider only HTTP 200 as "active"
            if ($statusCode === 200) {
                $isActive = true;
            }
        } catch (\Throwable $e) {
            $error = $e->getMessage();
        }

        return [
            'url'         => $url,
            'status_code' => $statusCode,
            'active'      => $isActive,
            'error'       => $error,
        ];
    }

    /**
     * get total pages of website from seo summary plugin api
    */
    private function getTotalPages(string $baseWebsite): array
    {
        $ttl = now()->addSeconds(2);
        $hostKey = md5($baseWebsite);

        return Cache::remember("sm:seo_summary:{$hostKey}", $ttl, function () use ($baseWebsite) {
            $endpoint = rtrim($baseWebsite, '/') . '/wp-json/myaio/v1/seo-summary?key=your_secret_api_key';

            try {
                $resp = Http::timeout(120)->get($endpoint);
                if (!$resp->ok()) {
                    return ['available' => false, 'raw' => null];
                }

                $json = $resp->json();

                return [
                    'available' => true,
                    'summary'   => $json['summary'] ?? [],
                    'data'      => $json['data'] ?? [],
                    'raw'       => $json,
                ];
            } catch (\Throwable $e) {
                return [
                    'available' => false,
                    'raw'       => ['exception' => $e->getMessage()],
                ];
            }
        });
    }

    private function checkUrlIndexedViaSerpApi(string $url): array
    {

        $apiKey = config('services.serpapi.key', env('SERPAPI_KEY', ''));
        $params = [
            'engine'        => 'google',
            'q'             => 'site:' . $url,
            'google_domain' => 'google.com',
            'device'        => 'desktop',
            'api_key'       => $apiKey,
        ];

        try {
            $resp = Http::timeout(120)->get('https://serpapi.com/search', $params);

            if (!$resp->ok()) {
                return [
                    'status'        => 'error',
                    'total_results' => 0,
                    'raw'           => $resp->json(),
                ];
            }

            $json         = $resp->json();
            $totalResults = (int) ($json['search_information']['total_results'] ?? 0);

            return [
                'status'        => 'ok',
                'total_results' => $totalResults,
                'raw'           => $json,
            ];
        } catch (\Throwable $e) {
            return [
                'status'        => 'error',
                'total_results' => 0,
                'raw'           => ['exception' => $e->getMessage()],
            ];
        }
    }

    public function checkSslCertificate(string $baseWebsite): array
    {
        // Normalize baseWebsite a bit
        $baseWebsite = rtrim($baseWebsite, '/');

        $cacheKey = 'sm:ssl:' . md5($baseWebsite);

        // Cache the WHOLE result (valid, score, details) for 12 hours
        return Cache::remember($cacheKey, now()->addSeconds(2), function () use ($baseWebsite) {
            $pluginUrl = $baseWebsite . "/wp-json/myaio/v1/ssl-audit?key=your_secret_api_key";

            try {
                $resp = Http::timeout(120)->get($pluginUrl);

                if (!$resp->successful()) {
                    // In case plugin fails, return a safe fallback
                    return [
                        'valid'   => false,
                        'score'   => 0,
                        'details' => [
                            'error'    => 'SSL audit plugin HTTP ' . $resp->status(),
                            'endpoint' => $pluginUrl,
                        ],
                    ];
                }

                $data = $resp->json() ?? [];

                // ---------- SCORING LOGIC ----------

                // 1) SSL validity
                $isCertValid = (bool) data_get($data, 'certificate.valid', false);
                $httpsOk     = (bool) data_get($data, 'https.final.ok', false);

                // 2) Your rule:
                //    score = 3 if links/http/urls is empty AND links/http/count = 0
                $httpCount = (int) data_get($data, 'links.http.count', 0);
                $httpUrls  = data_get($data, 'links.http.urls', []);

                $noInsecureHttpLinks = ($httpCount === 0) && empty($httpUrls);

                $score = ($isCertValid && $httpsOk && $noInsecureHttpLinks) ? 3 : 0;

                return [
                    'valid'   => ($isCertValid && $httpsOk),
                    'score'   => $score,
                    'details' => $data,
                ];
            } catch (\Throwable $e) {
                // Fallback if plugin/HTTP completely crashes
                return [
                    'valid'   => false,
                    'score'   => 0,
                    'details' => [
                        'error'    => $e->getMessage(),
                        'endpoint' => $pluginUrl,
                    ],
                ];
            }
        });
    }

    private function isValidLinkedInUrl(string $url): bool
    {
        $url = trim($url);
        if ($url === '') return false;

        // Must be https? and linkedin.com (or xx.linkedin.com)
        // Accepts common LinkedIn paths: /in/, /company/, /school/, /jobs/, /showcase/, /groups/, /posts/, /feed/, /events/
        $pattern = '#^https://([a-z]{2,3}\.)?linkedin\.com/(in|company|school|jobs|showcase|groups|posts|feed|events)(/[^ \t\r\n]*)?$#i';

        return (bool) preg_match($pattern, $url);
    }

    /**
     * Evaluate header & footer structure and return a score (0–2).
     *
     * Score rules:
     *  - 2: footer complete (contact + >=3 social links from allowed platforms)
     *       AND header has nav items (Home, About, Services, Contact).
     *  - 1: partial structure (some data present but missing something).
     *  - 0: no header & no footer at all.
     *
     * For now, uses the hard-coded example response.
     */
    public function checkHeaderFooter(string $baseWebsite): array
    {
        $ttl = now()->addSeconds(2);
        $hostKey  = md5($baseWebsite);

        // Cache the FINAL score+details so we don't recompute the whole thing
        $finalCacheKey = "sm:header_footer:score:{$hostKey}";
        if ($cached = Cache::get($finalCacheKey)) {
            return $cached;
        }

        // -------- 1) Fetch header/footer from plugin (cached raw response) --------
        $endpoint = rtrim($baseWebsite, '/') . '/wp-json/myaio/v1/get-header-footer?key=your_secret_api_key';

        $data = Cache::remember("sm:header_footer:raw:{$hostKey}", $ttl, function () use ($endpoint) {
            try {
                $resp = Http::timeout(120)->get($endpoint);

                if (!$resp->ok()) {
                    return null;
                }

                $json = $resp->json();

                return $json['data'] ?? null;
            } catch (\Throwable $e) {
                return null;
            }
        });
        
        if (!is_array($data)) {
            $result = [
                'score'   => 0,
                'details' => [
                    'reason' => 'header_footer_api_unreachable_or_invalid',
                    'raw'    => $data,
                ],
            ];

            Cache::put($finalCacheKey, $result, $ttl);
            return $result;
        }

        $header = $data['header'] ?? null;
        $footer = $data['footer'] ?? null;

        // If no header and no footer at all -> 0
        if (empty($header) && empty($footer)) {
            $result = [
                'score'   => 0,
                'details' => [
                    'reason' => 'no_header_and_footer_found',
                    'raw'    => $data,
                ],
            ];

            Cache::put($finalCacheKey, $result, $ttl);
            return $result;
        }

        // ----------------- 2) FOOTER CHECKS -----------------
        $emails  = $footer['contact']['emails'] ?? [];
        $phones  = $footer['contact']['phones'] ?? [];
        $address = $footer['contact']['address'] ?? null;

        $emailOk   = is_array($emails) && count(array_filter($emails)) > 0;
        $phoneOk   = is_array($phones) && count(array_filter($phones)) > 0;
        $addressOk = !empty(trim((string) $address));

        // Social links: need at least 3 from allowed platforms
        $allowedPlatforms = [
            'facebook',
            'linkedin',
            'youtube',
            'instagram',
            'pinterest',
            'tiktok',
            'twitter',
            'x'
        ];

        $socialCandidates = [];

        // footer.social: values are URLs
        foreach (($footer['social'] ?? []) as $url) {
            $socialCandidates[] = $url;
        }

        $footerSocial      = $footer['social'] ?? [];
        $checkedSocialLinks = [];
        $matchedSocialLinks = 0;

        foreach ($footerSocial as $platformKey => $url) {
            $platform = strtolower((string)$platformKey);
            if ($platform === 'linkedin') {
                $isValid = $this->isValidLinkedInUrl($url);

                $result = [
                    'active' => $isValid,
                ];
            } else {
                $result = $this->checkUrlStatus($url);
            }

            if ($result['active']) {
                $matchedSocialLinks++;
            }
            $checkedSocialLinks[] = $result;
        }

        $socialOk = $matchedSocialLinks >= 3;
        // Check if footer has any meaningful content at all
        $footerComplete = $emailOk && $phoneOk && $addressOk && $socialOk;
        // default
        $footerHasAny = false;

        // NEW: does the footer have *any* content at all?
        if (!$footerComplete) {
            $footerHasAny =
                $emailOk ||
                $phoneOk ||
                $addressOk ||
                $socialOk ||
                ($matchedSocialLinks >= 3);
        }


        // If footer is NOT complete but has *some* content -> score 1 and stop
        // If footer is totally empty, DO NOT return here; we'll analyze the header.
        if (!$footerComplete && $footerHasAny) {
            $result = [
                'score' => 1,
                'details' => [
                    'footer_checks' => [
                        'email_ok'        => $emailOk,
                        'phone_ok'        => $phoneOk,
                        'address_ok'      => $addressOk,
                        'social_ok'       => $socialOk,
                        'matched_socials' => $matchedSocialLinks,
                    ],
                    'header_checks' => [
                        'skipped_reason' => 'footer_incomplete_but_has_content',
                    ],
                    'raw' => $data,
                ],
            ];

            Cache::put($finalCacheKey, $result, $ttl);
            return $result;
        }

        // ----------------- 3) HEADER CHECKS VIA OPENAI -----------------
        // Only reach here if footerComplete == true

        $headerAnalysis = $this->analyzeHeaderWithOpenAI($header, $baseWebsite);

        $headerComplete = false;
        $headerHasAny   = false;
        $headerFlags    = [
            'home'     => false,
            'about'    => false,
            'services' => false,
            'contact'  => false,
        ];
        $headerSummary  = null;
        $headerError    = null;

        // NEW: store URL-level status for header nav
        $headerUrlChecks = [
            'home'     => null,
            'about'    => null,
            'services' => null,
            'contact'  => null,
        ];

        if (!empty($headerAnalysis['status'])) {
            $flags = $headerAnalysis['flags'] ?? [];
            $links = $headerAnalysis['links'] ?? [];

            // Initial flags from AI
            $headerFlags = [
                'home'     => (bool)($flags['home']     ?? false),
                'about'    => (bool)($flags['about']    ?? false),
                'services' => (bool)($flags['services'] ?? false),
                'contact'  => (bool)($flags['contact']  ?? false),
            ];
            $headerSummary = $headerAnalysis['summary'] ?? null;

            // For each TRUE flag, check URL status; if not 200, flip flag to false
            foreach (['home', 'about', 'services', 'contact'] as $key) {
                if (!$headerFlags[$key]) {
                    continue;
                }

                $link = $links[$key] ?? null;

                if (!$link) {
                    // No link even though AI said exists → invalid
                    $headerFlags[$key] = false;
                    $headerUrlChecks[$key] = [
                        'url'         => null,
                        'status_code' => null,
                        'active'      => false,
                        'error'       => 'missing_link',
                    ];
                    continue;
                }

                $check = $this->checkUrlStatus($link);
                $headerUrlChecks[$key] = $check;

                if (empty($check['active'])) {
                    // URL not active → treat as false
                    $headerFlags[$key] = false;
                }
            }

            $headerComplete =
                $headerFlags['home'] &&
                $headerFlags['about'] &&
                $headerFlags['services'] &&
                $headerFlags['contact'];

            if(!$headerComplete){
                $headerHasAny =
                $headerFlags['home'] ||
                $headerFlags['about'] ||
                $headerFlags['services'] ||
                $headerFlags['contact'];
            }

        } else {
            // OpenAI failed or returned invalid data → treat as partial
            $headerError    = $headerAnalysis['error'] ?? 'header_ai_evaluation_failed';
            $headerComplete = false;
            $headerHasAny   = false;
        }

        // Rule 1: Both complete → 2
        if ($footerComplete && $headerComplete) {
            $score = 2;

        // Rule 2: Either one is complete → 1
        } elseif ($footerComplete || $headerComplete) {
            $score = 1;

        // Rule 3: None complete, but any content exists → 1
        } elseif ($footerHasAny || $headerHasAny) {
            $score = 1;

        // Rule 4: Totally empty → 0
        } else {
            $score = 0;
        }

        $result = [
            'score' => $score,
            'details' => [
                'footer_checks' => [
                    'email_ok'        => $emailOk,
                    'phone_ok'        => $phoneOk,
                    'address_ok'      => $addressOk,
                    'social_ok'       => $socialOk,
                    'matched_socials' => $matchedSocialLinks,
                ],
                'header_checks' => [
                    'flags'           => $headerFlags,
                    'header_complete' => $headerComplete,
                    'summary'         => $headerSummary,
                    'error'           => $headerError,
                    'url_checks'      => $headerUrlChecks, // <-- NEW: per-nav URL status
                ],
                'raw' => $data,
            ],
        ];

        Cache::put($finalCacheKey, $result, $ttl);
        return $result;
    }

    public function checkSocialMediaLinks(string $baseWebsite, ?array $headerFooterDetails = null): array
    {
        $ttl = now()->addSeconds(2);
        $hostKey = md5($baseWebsite);

        // Extract header/footer from raw if provided
        if (!empty($headerFooterDetails['raw']) && is_array($headerFooterDetails['raw'])) {
            $header = $headerFooterDetails['raw']['header'] ?? [];
            $footer = $headerFooterDetails['raw']['footer'] ?? [];
        } else {
            // Fetch from API if not available or invalid
            $endpoint = rtrim($baseWebsite, '/') . '/wp-json/myaio/v1/get-header-footer?key=your_secret_api_key';

            $headerFooterDetails = Cache::remember("sm:header_footer:raw:{$hostKey}", $ttl, function () use ($endpoint) {
                try {
                    $resp = Http::timeout(120)->get($endpoint);
                    if (!$resp->ok()) {
                        return null;
                    }
                    $json = $resp->json();
                    return $json['data'] ?? null;
                } catch (\Throwable $e) {
                    return null;
                }
            });

            if (!is_array($headerFooterDetails)) {
                return [
                    'score' => 0,
                    'details' => [
                        'reason' => 'header_footer_api_unreachable_or_invalid',
                        'checked_links' => [],
                    ]
                ];
            }

            $header = $headerFooterDetails['header'] ?? [];
            $footer = $headerFooterDetails['footer'] ?? [];
        }

        // Platforms to check
        $allowedPlatforms = [
            'facebook', 'linkedin', 'youtube', 'instagram',
            'pinterest', 'tiktok', 'twitter', 'x'
        ];

        $socialLinks = [];

        // Extract social links from header and footer
        foreach ([$header, $footer] as $section) {
            foreach (($section['social'] ?? []) as $platform => $url) {
                $platform = strtolower($platform);
                if (in_array($platform, $allowedPlatforms)) {
                    $socialLinks[$platform] = $url; // de-dupe by platform key
                }
            }
        }

        $checkedLinks = [];
        $activeCount = 0;

        foreach ($socialLinks as $platform => $url) {
            if ($platform === 'linkedin') {
                $isActive = $this->isValidLinkedInUrl($url);
                $result = [
                    'platform' => $platform,
                    'url' => $url,
                    'active' => $isActive,
                    'special_check' => true,
                ];
            } else {
                $status = $this->checkUrlStatus($url);
                $result = array_merge($status, [
                    'platform' => $platform,
                    'url' => $url,
                    'special_check' => false,
                ]);
            }

            if (!empty($result['active'])) {
                $activeCount++;
            }

            $checkedLinks[] = $result;
        }

        // Score based on number of active links
        $score = match (true) {
            $activeCount >= 3 => 2,
            $activeCount >= 1 => 1,
            default => 0,
        };

        return [
            'score' => $score,
            'details' => [
                'active_links_count' => $activeCount,
                'checked_links' => $checkedLinks,
            ]
        ];
    }


    public function checkImageOptimization(string $baseWebsite): array
    {
        $baseWebsite = rtrim($baseWebsite, '/');

        // Adjust this endpoint name if your route is different
        $endpoint = $baseWebsite . "/wp-json/myaio/v1/homepage-image-alt-audit?key=your_secret_api_key";

        $cacheKey = 'sm:image_alt:' . md5($endpoint);
        $ttl = now()->addSeconds(2);

        // 1) Call + cache the image ALT API
        $data = Cache::remember($cacheKey, $ttl, function () use ($endpoint) {
            try {
                $resp = Http::timeout(120)->get($endpoint);

                if (!$resp->ok()) {
                    return null;
                }

                return $resp->json();
            } catch (\Throwable $e) {
                return null;
            }
        });

        // If API failed or invalid
        if (!is_array($data) || !isset($data['counts']) || !is_array($data['counts'])) {
            return [
                'score'  => 0,
                'status' => 'ERROR',
                'details' => [
                    'endpoint' => $endpoint,
                    'note'     => 'Image ALT API unreachable or invalid response.',
                    'raw'      => $data,
                ],
            ];
        }

        $counts = $data['counts'];

        // 2) Extract counts
        $totalFound         = (int) ($counts['total_found']         ?? 0);
        $decorativeRemoved  = (int) ($counts['decorative_removed']  ?? 0);
        $smallRemoved       = (int) ($counts['small_removed']       ?? 0);
        $eligibleTotal      = (int) ($counts['eligible_total']      ?? 0);
        $withAlt            = (int) ($counts['with_alt']            ?? 0);
        $withoutAlt         = (int) ($counts['without_alt']         ?? max(0, $eligibleTotal - $withAlt));

        // 3) No eligible images => NOT_APPLICABLE
        if ($eligibleTotal === 0) {
            return [
                'score'  => 0,
                'status' => 'NOT_APPLICABLE',
                'details' => [
                    'endpoint'             => $endpoint,
                    'total_found'          => $totalFound,
                    'decorative_removed'   => $decorativeRemoved,
                    'small_removed'        => $smallRemoved,
                    'eligible_total'       => 0,
                    'with_alt'             => 0,
                    'without_alt'          => 0,
                    'alt_coverage_percent' => null,
                    'note'                 => 'No eligible images on homepage.',
                    'raw'                  => $data,
                ],
            ];
        }

        // 4) Calculate percentage from eligible total
        $altCoverage         = ($withAlt / $eligibleTotal) * 100;
        $altCoverageRounded  = round($altCoverage, 2);

        // 5) Apply scoring rules:
        //    80%+    => 2 points
        //    50–80% => 1 point
        //    <50%   => 0 points
        if ($altCoverage >= 80) {
            $score = 2;
        } elseif ($altCoverage >= 50) {
            $score = 1;
        } else {
            $score = 0;
        }

        return [
            'score'  => $score,
            'status' => 'OK',
            'details' => [
                'endpoint'             => $endpoint,
                'total_found'          => $totalFound,
                'decorative_removed'   => $decorativeRemoved,
                'small_removed'        => $smallRemoved,
                'eligible_total'       => $eligibleTotal,
                'with_alt'             => $withAlt,
                'without_alt'          => $withoutAlt,
                'alt_coverage_percent' => $altCoverageRounded,
                'note'                 => 'Image optimization evaluated based on eligible homepage images.',
                // optional: if you want to expose raw image lists as well
                'images'               => $data['images'] ?? null,
                'raw'                  => $data,
            ],
        ];
    }

    public function checkKnowledgeGraph(string $baseWebsite, ?array $schemaResult = null, ?array $headerFooterDetails = null): array
    {
        $baseWebsite = rtrim($baseWebsite, '/');
        $schemaResult['details']['raw_api_response'] = null;

        if ($schemaResult && isset($schemaResult['details']['raw_api_response'])) {
            $data = $schemaResult['details']['raw_api_response'];
        } else {
            // fallback: fetch the plugin API normally
            $endpoint = $baseWebsite . "/wp-json/myaio/v1/knowledge-graph-signals?key=your_secret_api_key";
            $cacheKey = 'sm:kg:' . md5($endpoint);
            $ttl      = now()->addSeconds(2);

            $data = Cache::remember($cacheKey, $ttl, function () use ($endpoint) {
                try {
                    $resp = Http::timeout(120)->get($endpoint);
                    return $resp->ok() ? $resp->json() : null;
                } catch (\Throwable $e) {
                    return null;
                }
            });
        }

        // API failure
        if (!is_array($data) || !isset($data['signals'])) {
            return [
                'score'  => 0,
                'status' => 'ERROR',
                'details' => [
                    'reason' => 'Knowledge Graph API unreachable or invalid.',
                    'raw'    => $data,
                ],
            ];
        }

        $signals = $data['signals'];

        // --------------------------
        // 1️⃣ SCHEMA VALIDATION
        // --------------------------
        $schemaScore = $schemaResult['score'] ?? 0;
        $schemaValid = ($schemaScore === 7);

        // --------------------------
        // 2️⃣ NAP VALIDATION
        // --------------------------
        $entitySchema = $signals['entity_schema'] ?? [];
        $nap          = $signals['nap'] ?? [];

        $nameValid = !empty($entitySchema['name']);

        $addressValid = !empty(trim((string)($nap['address'] ?? '')));

        $phoneValid = false;
        if (!empty($nap['phones']) && is_array($nap['phones'])) {
            $nonEmptyPhones = array_filter($nap['phones'], fn($p) => trim((string)$p) !== '');
            $phoneValid = count($nonEmptyPhones) > 0;
        }

        $napValid = $nameValid && $addressValid && $phoneValid;

        // --------------------------
        // 3️⃣ SOCIAL PROFILE VALIDATION (MIN 3 ACTIVE)
        // --------------------------
        $allowedPlatforms = [
            'facebook', 'instagram', 'linkedin',
            'youtube', 'pinterest', 'tiktok',
            'twitter', 'x'
        ];

        $social          = $signals['social'] ?? [];
        $socialLinks     = $social['links'] ?? [];
        $validSocialCnt  = 0;

        foreach ($socialLinks as $url) {
            $lower = strtolower($url);

            foreach ($allowedPlatforms as $platform) {
                if (str_contains($lower, $platform)) {
                    // Special LinkedIn validation
                    if ($platform === 'linkedin') {
                        $isValid = $this->isValidLinkedInUrl($url);
                        if ($isValid) {
                            $validSocialCnt++;
                        }
                    } else {
                        // All other platforms — check URL status
                        $check = $this->checkUrlStatus($url);
                        if (!empty($check['active'])) {
                            $validSocialCnt++;
                        }
                    }
                    break; // stop checking other platforms for this URL
                }
            }
        }

        // NEW RULE: Must have at least 3 valid social media links
        $socialValid = $validSocialCnt >= 3;

        // --------------------------
        // 2) LOGO VALIDATION
        // --------------------------
        $logo = $signals['logo'] ?? [];
        $logoValid = false;
        $finalLogoUrl = null;

        // 2.1 Validate logo from Knowledge Graph API
        if (!empty($logo['html_logo'])) {
            $logoValid = true;
            $finalLogoUrl = $logo['html_logo'];
        } elseif (!empty($logo['schema_logo'])) {
            $logoValid = true;
            $finalLogoUrl = $logo['schema_logo'];
        }

        // 2.2 If missing, use headerFooterDetails passed from controller
        if (!$logoValid && $headerFooterDetails) {
            $hfLogo = $headerFooterDetails['raw']['header']['logo']['url'] ?? null;

            if (!empty($hfLogo)) {
                $logoValid = true;
                $finalLogoUrl = $hfLogo;
            }
        }

        // 2.3 If still missing → fetch header-footer endpoint manually
        if (!$logoValid && !$headerFooterDetails) {
            $hostKey = md5($baseWebsite);
            $ttl = now()->addSeconds(2);
            $hfEndpoint = $baseWebsite . "/wp-json/myaio/v1/get-header-footer?key=your_secret_api_key";

            $endpoint = rtrim($baseWebsite, '/') . '/wp-json/myaio/v1/get-header-footer?key=your_secret_api_key';
            $headerFooterDetails = Cache::remember("sm:header_footer:raw:{$hostKey}", $ttl, function () use ($endpoint) {
                try {
                    $resp = Http::timeout(120)->get($endpoint);
                    if (!$resp->ok()) {
                        return null;
                    }
                    $json = $resp->json();
                    return $json['data'] ?? null;
                } catch (\Throwable $e) {
                    return null;
                }
            });
            // Extract logo if found
            if (!empty($headerFooterDetails['header']['logo']['url'])) {
                $finalLogoUrl = $headerFooterDetails['header']['logo']['url'];
                $logoValid = true;
            }
        }


        // --------------------------
        // Count All Valid Components
        // --------------------------
        $validCount = 0;
        $validCount += $schemaValid ? 1 : 0;
        $validCount += $napValid ? 1 : 0;
        $validCount += $socialValid ? 1 : 0;
        $validCount += $logoValid ? 1 : 0;

        // --------------------------
        // Scoring
        // --------------------------
        if ($validCount >= 3) {
            $score  = 2;
            $status = "FULL";
            $note   = "Strong Knowledge Graph readiness (3 or more valid elements).";
        } elseif ($validCount >= 1) {
            $score  = 1;
            $status = "PARTIAL";
            $note   = "Partially optimized Knowledge Graph (1–2 valid elements).";
        } else {
            $score  = 0;
            $status = "MISSING";
            $note   = "Missing schema, logo, NAP, and social signals.";
        }

        return [
            'score'  => $score,
            'status' => $status,
            'details' => [
                'schema_valid' => $schemaValid,
                'nap_valid'    => $napValid,
                'social_valid' => $socialValid,
                'logo_valid'   => $logoValid,

                'name_valid'    => $nameValid,
                'address_valid' => $addressValid,
                'phone_valid'   => $phoneValid,

                'valid_social_count' => $validSocialCnt,

                'valid_count'   => $validCount,
                'note'          => $note,
                'raw'           => $data
            ]
        ];
    }

    public function checkUrlSlugStructure(string $baseWebsite): array
    {
        $baseWebsite = rtrim($baseWebsite, '/');

        // Adjust endpoint to match your actual WP route
        $endpoint = $baseWebsite . "/wp-json/myaio/v1/get-all-urls?key=your_secret_api_key";

        $cacheKey = 'sm:url_slug:' . md5($endpoint);
        $ttl = now()->addSeconds(2);

        // 1) Call + cache the URL list API
        $data = Cache::remember($cacheKey, $ttl, function () use ($endpoint) {
            try {
                $resp = Http::timeout(120)->get($endpoint);

                if (!$resp->ok()) {
                    return null;
                }

                return $resp->json();
            } catch (\Throwable $e) {
                return null;
            }
        });


        // Basic validation
        if (!is_array($data) || !isset($data['items']) || !is_array($data['items'])) {
            return [
                'score'  => 0,
                'status' => 'ERROR',
                'details' => [
                    'endpoint' => $endpoint,
                    'note'     => 'URL slug structure API unreachable or invalid.',
                    'raw'      => $data,
                ],
            ];
        }

        $items = $data['items'];

        // 2) Find the homepage item (homepage === true)
        $homepageItem = collect($items)->firstWhere('homepage', true);

        if (!$homepageItem) {
            return [
                'score'  => 0,
                'status' => 'NO_HOMEPAGE_FOUND',
                'details' => [
                    'endpoint' => $endpoint,
                    'note'     => 'No item marked as homepage in URL list.',
                    'raw'      => $data,
                ],
            ];
        }

        $homepageUrl  = (string) ($homepageItem['url']  ?? '');
        $homepageSlug = (string) ($homepageItem['slug'] ?? '');
        $mergedUrl = rtrim($homepageUrl, '/') . '/' . ltrim($homepageSlug, '/');

        // 3) Parse URL parts
        $parts      = parse_url($mergedUrl);
        $path       = $parts['path'] ?? '/';
        $query      = $parts['query']    ?? null;
        $fragment   = $parts['fragment'] ?? null;

        // Normalize path
        if ($path === '') {
            $path = '/';
        }

        $pathTrimmed = trim($path, '/');          // e.g. "", "home", "en", "index.php"
        $pathLower   = strtolower($pathTrimmed);

        $hasQuery    = $query !== null && $query !== '';
        $hasFragment = $fragment !== null && $fragment !== '';

        // 4) Detect “system-ish” ugly slug → score 0
        $hasPhpExtension = str_contains($pathLower, '.php');

        $classification = null;
        $score          = 0;

        if ($hasQuery || $hasFragment || $hasPhpExtension) {
            // Example: https://example.com/index.php?page=home
            $classification = 'system_slug';
            $score          = 0;
        } else {
            // No query/fragment/.php → check clean vs minor issues

            // ✅ Clean homepage:
            //  - root "/" → pathLower === ""
            //  - locale-style path like "en", "fr", "de", "en-us", "pt-br"
            $isLocale = false;

            if ($pathLower !== '') {
                // very simple locale heuristic: 2 letters or "xx-yy"
                if (preg_match('/^[a-z]{2}(-[a-z]{2})?$/', $pathLower)) {
                    $isLocale = true;
                }
            }

            if ($pathLower === '' || $isLocale) {
                // E.g. "/", "/en/", "/fr/"
                $classification = 'clean';
                $score          = 2;
            } else {
                // Everything else that is readable but not canonical → minor issue
                // e.g. "/home", "/start_here", "/index.html"
                $classification = 'minor_issue';
                $score          = 1;
            }
        }

        return [
            'score'  => $score,
            'status' => strtoupper($classification ?? 'UNKNOWN'),
            'details' => [
                'endpoint'        => $endpoint,
                'homepage'        => [
                    'id'   => $homepageItem['ID']   ?? null,
                    'url'  => $homepageUrl,
                    'slug' => $homepageSlug,
                    'type' => $homepageItem['type'] ?? null,
                ],
                'parsed'          => [
                    'path'       => $path,
                    'path_clean' => $pathTrimmed,
                    'query'      => $query,
                    'fragment'   => $fragment,
                ],
                'flags'           => [
                    'has_query'        => $hasQuery,
                    'has_fragment'     => $hasFragment,
                    'has_php_extension'=> $hasPhpExtension,
                ],
                'classification'  => $classification, // "clean", "minor_issue", "system_slug"
                'note'            => match ($classification) {
                    'clean'        => 'Homepage URL is clean and SEO-friendly.',
                    'minor_issue'  => 'Homepage URL is readable but not canonical (e.g., /home, /index.html).',
                    'system_slug'  => 'Homepage URL looks system-based or contains parameters (query, fragment, .php).',
                    default        => 'Unable to classify homepage URL.',
                },
                'raw'             => $data,
            ],
        ];
    }

    /**
     * Calculate Index Score (0–2) based on sitemap total_url_count and indexed pages from SerpAPI.
     *
     * Rules (Jira):
     * - At least 80% indexed  => score 2
     * - 50%–80% indexed       => score 1
     * - Less than 50% indexed => score 0
     * - Data unavailable      => score 0, status "DATA_UNAVAILABLE"
     */
    public function calculateIndexScore(string $baseWebsite): array
    {
        $baseWebsite = rtrim($baseWebsite, '/');

        // 1) Get SEO summary (total pages + list of posts/pages)
        $seoSummary = $this->getTotalPages($baseWebsite);

        $hasSeoSummary = (bool) ($seoSummary['available'] ?? false);
        $summary       = $seoSummary['summary'] ?? [];
        $items         = $seoSummary['data']    ?? [];

        if (!$hasSeoSummary || !is_array($items) || empty($items)) {
            return [
                'score'  => 0,
                'status' => 'DATA_UNAVAILABLE',
                'details' => [
                    'reason'          => 'SEO summary data unavailable or empty.',
                    'indexed_pages'   => 0,
                    'total_pages'     => null,
                    'index_ratio'     => null,
                    'seo_summary_raw' => $seoSummary['raw'] ?? null,
                ],
            ];
        }

        // 2) Filter only type === "Page" and collect URLs
        $pageUrls = [];
        foreach ($items as $row) {
            if (($row['type'] ?? null) === 'Page' && !empty($row['url'])) {
                $pageUrls[] = $row['url'];
            }
        }

        $pageUrls = array_values(array_unique($pageUrls));
        $totalPages = count($pageUrls);

        if ($totalPages === 0) {
            return [
                'score'  => 0,
                'status' => 'DATA_UNAVAILABLE',
                'details' => [
                    'reason'          => 'No pages of type "Page" found in SEO summary.',
                    'indexed_pages'   => 0,
                    'total_pages'     => 0,
                    'index_ratio'     => null,
                    'seo_summary_raw' => $seoSummary['raw'] ?? null,
                ],
            ];
        }

        // 3) For each page URL, hit SerpAPI with site:{url}
        $indexedPages = 0;
        $perPageResults = [];

        foreach ($pageUrls as $url) {
            $serpResult = $this->checkUrlIndexedViaSerpApi($url);

            $status        = $serpResult['status'] ?? 'error';
            $totalResults  = (int) ($serpResult['total_results'] ?? 0);
            $isIndexed     = $totalResults >= 1;

            if ($isIndexed) {
                $indexedPages++;
            }

            $perPageResults[$url] = [
                'status'        => $status,
                'indexed'       => $isIndexed,
                'total_results' => $totalResults,
                'raw'           => $serpResult['raw'] ?? null,
            ];
        }

        // If every single SerpAPI call failed, treat as data unavailable
        $allErrors = !array_filter($perPageResults, fn ($r) => ($r['status'] ?? 'error') === 'ok');
        if ($allErrors) {
            return [
                'score'  => 0,
                'status' => 'DATA_UNAVAILABLE',
                'details' => [
                    'reason'          => 'All SerpAPI requests failed.',
                    'indexed_pages'   => 0,
                    'total_pages'     => $totalPages,
                    'index_ratio'     => null,
                    'seo_summary_raw' => $seoSummary['raw'] ?? null,
                    'serpapi_per_page'=> $perPageResults,
                ],
            ];
        }

        // 4) Compute index ratio
        $ratio        = $totalPages > 0 ? $indexedPages / $totalPages : 0.0;
        $ratioRounded = round($ratio, 4);

        // 5) Apply scoring logic (same as before)
        if ($ratio >= 0.80) {
            $score = 2;
        } elseif ($ratio >= 0.50) {
            $score = 1;
        } else {
            $score = 0;
        }

        return [
            'score'  => $score,
            'status' => 'OK',
            'details' => [
                'indexed_pages'    => $indexedPages,
                'total_pages'      => $totalPages,
                'index_ratio'      => $ratioRounded,
                'seo_summary_raw'  => $seoSummary['raw'] ?? null,
                'per_page_results' => $perPageResults,
                'note'             => match (true) {
                    $score === 2 => 'At least 80% of site pages appear indexed.',
                    $score === 1 => 'Between 50% and 80% of site pages appear indexed.',
                    default      => 'Less than 50% of site pages appear indexed.',
                },
            ],
        ];
    }


    public function checkMenuStructure(string $baseWebsite): array
    {
        $baseWebsite = rtrim($baseWebsite, '/');

        $endpoint = $baseWebsite . "/wp-json/myaio/v1/menu-structure-check?api_key=your_secret_api_key";

        $cacheKey = 'sm:menu_structure:' . md5($endpoint);
        $ttl = now()->addSeconds(2);

        // 1) Call + cache plugin response
        $data = Cache::remember($cacheKey, $ttl, function () use ($endpoint) {
            try {
                $resp = Http::timeout(120)->get($endpoint);

                if (!$resp->ok()) {
                    return null;
                }

                return $resp->json();
            } catch (\Throwable $e) {
                return null;
            }
        });

        // Basic validation
        if (!is_array($data) || !isset($data['results']) || !is_array($data['results'])) {
            return [
                'score'  => 0,
                'status' => 'ERROR',
                'details' => [
                    'endpoint' => $endpoint,
                    'note'     => 'Menu structure API unreachable or invalid.',
                    'raw'      => $data,
                ],
            ];
        }

        // ---- Helpers (kept inside method to match your style) ----

        $baseHost = parse_url($baseWebsite, PHP_URL_HOST);
        $baseHost = $baseHost ? preg_replace('/^www\./i', '', $baseHost) : null;

        $isValidUrlString = function (?string $url): bool {
            $url = trim((string) $url);
            if ($url === '') return false;

            $lower = strtolower($url);
            if ($lower === '#') return false;
            if (str_starts_with($lower, 'javascript:')) return false;

            return true;
        };

        $isInternalUrl = function (string $url) use ($baseHost): bool {
            $url = trim($url);

            // Relative URLs are internal
            $parts = parse_url($url);
            if ($parts === false) return false;

            if (!isset($parts['host']) || $parts['host'] === null || $parts['host'] === '') {
                return true;
            }

            if (!$baseHost) return false;

            $host = preg_replace('/^www\./i', '', (string) $parts['host']);
            return strcasecmp($host, $baseHost) === 0;
        };

        $toAbsoluteUrl = function (string $url) use ($baseWebsite): string {
            $url = trim($url);

            // If already absolute, return as-is
            if (preg_match('#^https?://#i', $url)) {
                return $url;
            }

            // Protocol-relative: //example.com/path
            if (str_starts_with($url, '//')) {
                $scheme = parse_url($baseWebsite, PHP_URL_SCHEME) ?: 'https';
                return $scheme . ':' . $url;
            }

            // Relative path
            return rtrim($baseWebsite, '/') . '/' . ltrim($url, '/');
        };

        // ---- Evaluation ----

        $menus = $data['results'];
        $visibleMenus = [];

        foreach ($menus as $m) {
            $items = $m['menu_items'] ?? null;
            if (is_array($items) && count($items) > 0) {
                $visibleMenus[] = $m;
            }
        }

        // No visible menus at all
        if (count($visibleMenus) === 0) {
            return [
                'score'  => 0,
                'status' => 'NO_VISIBLE_MENU',
                'details' => [
                    'endpoint' => $endpoint,
                    'note'     => 'No visible menu (no menu_items found).',
                    'summary'  => $data['summary'] ?? null,
                    'raw'      => $data,
                ],
            ];
        }

        $bestScore = 0;
        $bestMenuEval = null;

        $menusEvaluated = [];

        foreach ($visibleMenus as $menu) {
            $menuItems = $menu['menu_items'] ?? [];

            // If you want only parent=0 items, keep this filter (safe):
            $topLevelItems = array_values(array_filter($menuItems, function ($it) {
                return (string)($it['menu_item_parent'] ?? '0') === '0';
            }));

            // --- Step A: find 3 active internal links (early stop) ---
            $activeInternalTopCount = 0;
            $checkedTop = [];

            foreach ($topLevelItems as $it) {
                $url = (string)($it['url'] ?? '');

                if (!$isValidUrlString($url)) {
                    continue;
                }

                if (!$isInternalUrl($url)) {
                    continue;
                }

                $abs = $toAbsoluteUrl($url);

                $check = $this->checkUrlStatus($abs);
                $checkedTop[] = [
                    'title'  => $it['title'] ?? null,
                    'url'    => $abs,
                    'status' => $check['status_code'] ?? null,
                    'active' => (bool)($check['active'] ?? false),
                ];

                if (!empty($check['active'])) {
                    $activeInternalTopCount++;
                }

                // optimization: stop once we have enough for score 1
                if ($activeInternalTopCount >= 3) {
                    break;
                }
            }

            $menuScore = 0;
            $hasQualifiedSubmenu = false;
            $checkedSubmenus = [];

            if ($activeInternalTopCount >= 3) {
                // qualifies for at least 1 point
                $menuScore = 1;

                // --- Step B: check if any submenu has 2 active internal child links ---
                foreach ($topLevelItems as $it) {
                    $subs = $it['sub_menus'] ?? [];
                    if (!is_array($subs) || count($subs) === 0) {
                        continue;
                    }

                    $activeInternalChildCount = 0;
                    $checkedChildren = [];

                    foreach ($subs as $child) {
                        $childUrl = (string)($child['url'] ?? '');

                        if (!$isValidUrlString($childUrl)) {
                            continue;
                        }

                        if (!$isInternalUrl($childUrl)) {
                            continue;
                        }

                        $absChild = $toAbsoluteUrl($childUrl);

                        $childCheck = $this->checkUrlStatus($absChild, 10);
                        $checkedChildren[] = [
                            'title'  => $child['title'] ?? null,
                            'url'    => $absChild,
                            'status' => $childCheck['status_code'] ?? null,
                            'active' => (bool)($childCheck['active'] ?? false),
                        ];

                        if (!empty($childCheck['active'])) {
                            $activeInternalChildCount++;
                        }

                        // optimization: only need 2
                        if ($activeInternalChildCount >= 2) {
                            break;
                        }
                    }

                    $checkedSubmenus[] = [
                        'parent_title' => $it['title'] ?? null,
                        'children_checked' => $checkedChildren,
                        'active_internal_children' => $activeInternalChildCount,
                    ];

                    if ($activeInternalChildCount >= 2) {
                        $hasQualifiedSubmenu = true;
                        break;
                    }
                }

                if ($hasQualifiedSubmenu) {
                    $menuScore = 2;
                }
            }

            $eval = [
                'location' => $menu['location'] ?? null,
                'menu_name'=> $menu['menu_name'] ?? null,
                'menu_id'  => $menu['menu_id'] ?? null,
                'active_internal_top_links' => $activeInternalTopCount,
                'has_qualified_submenu'     => $hasQualifiedSubmenu,
                'checked_top_links'         => $checkedTop,
                'checked_submenus'          => $checkedSubmenus,
                'score'                     => $menuScore,
            ];

            $menusEvaluated[] = $eval;

            if ($menuScore > $bestScore) {
                $bestScore = $menuScore;
                $bestMenuEval = $eval;
            }

            // If we already found 2, that's max possible; no need to evaluate others
            if ($bestScore === 2) {
                break;
            }
        }

        return [
            'score'  => $bestScore,
            'status' => 'OK',
            'details' => [
                'endpoint' => $endpoint,
                'summary'  => $data['summary'] ?? null,
                'best_menu_evaluation' => $bestMenuEval,
                'menus_evaluated'      => $menusEvaluated,
                'note' => match ($bestScore) {
                    2 => 'Main menu has 3+ active internal links and at least one submenu has 2+ active internal child links.',
                    1 => 'Main menu has 3+ active internal links but no submenu with 2+ active internal child links.',
                    default => 'No visible menu with 3+ active internal links.',
                },
                'raw' => $data,
            ],
        ];
    }

    public function checkRobotScore(string $baseWebsite)
    {
        try {
            $ttl5s = now()->addSeconds(2);
            $robotsUrl  = $baseWebsite . "/wp-json/myaio/v1/get-robots?api_key=your_secret_api_key";
            $robotsResp = Cache::remember('sm:robots:' . md5($robotsUrl), $ttl5s, function () use ($robotsUrl) {
                try {
                    $r = Http::get($robotsUrl);
                    return $r->ok() ? $r->json() : [];
                } catch (\Throwable $e) {
                    return [];
                }
            });
            if (empty($robotsResp)) {
                return [
                    'status'  => false,
                    'score'   => 'DATA_UNAVAILABLE',
                    'content' => null,
                    'robots_url' => null,
                    'info'    => 'robots API did not return any data',
                ];
            }

            $content    = $robotsResp['content'] ?? '';
            $robotsUrl  = $robotsResp['robots_url'] ?? null;
            $issues     = $robotsResp['issues'] ?? [];
            $status     = $robotsResp['status'] ?? 'unknown';
     
            if (empty($content)) {
                return [
                    'status'  => false,
                    'score'   => 0,
                    'content' => $content,
                    'robots_url' => $robotsUrl,
                    'info'    => 'robots.txt not found',
                ];
            }

            $blocksAll = false;

            // Regex to detect "User-agent: *" followed by "Disallow: /"
            if (preg_match('/User-agent:\s*\*\s*[\r\n]+Disallow:\s*\/\s*/i', $content)) {
                $blocksAll = true;
            }

            $score = $blocksAll ? 5 : 10;

            return [
                'status'     => $status === 'issues_found' ? false : true,
                'score'      => $score,
                'content'    => $content,
                'robots_url' => $robotsUrl,
                'issues'     => $issues,
                'info'       => $blocksAll ? 'robots.txt blocks entire site' : 'robots.txt allows crawling',
            ];

        } catch (\Exception $e) {
            return [
                'status'  => false,
                'score'   => 'DATA_UNAVAILABLE',
                'content' => null,
                'robots_url' => null,
                'info'    => 'Exception occurred: ' . $e->getMessage(),
            ];
        }
    }

    public function checkSiteMapQuality(string $website)
    {
        try {
            $ttl5s = now()->addSeconds(2);
            $sitemapUrl  = $website."/wp-json/myaio/v1/check-sitemap?key=your_secret_api_key";
            $sitemapBody = Cache::remember('sm:sitemap:' . md5(string: $sitemapUrl), $ttl5s, function () use ($sitemapUrl) {
                try {
                $response = Http::timeout(120)->get($sitemapUrl );
                $data = json_decode($response->body(), true);
                 return $data ?? null;
                } catch (\Throwable $e) {
                    return null;
                }
            });
        
            if (empty($sitemapBody)) {
            return [
                'status' => false,
                'score'  => 'DATA_UNAVAILABLE',
                'info'   => 'Sitemap API unavailable or failed',
            ];
        }
        $available      = $sitemapBody['available'] ?? false;
        $uniqueUrlCount = $sitemapBody['unique_url_count'] ?? 0;
        $totalUrlCount  = $sitemapBody['total_url_count'] ?? 0;
        $sitemapsFound  = $sitemapBody['sitemaps_found'] ?? [];

        if ($available === false && empty($sitemapsFound)) {
            return [
                'status' => false,
                'score'  => 0,
                'info'   => 'No sitemap found',
            ];
        }

        $validUrlCount = max($uniqueUrlCount, $totalUrlCount);

        if ($validUrlCount >= 3) {
            return [
                'status' => true,
                'score'  => 10,
                'info'   => 'Valid sitemap found with sufficient URLs',
            ];
        }

        return [
            'status' => true,
            'score'  => 5,
            'info'   => 'Sitemap exists but contains fewer than 3 URLs',
        ];


        } catch (\Exception $e) {

            return [
                'status' => false,
                'score'  => 'DATA_UNAVAILABLE',
                'info'   => $e->getMessage(),
            ];
        }
    }


    public function checkHeadingStructureScore(string $website)
    {
        try {
            $ttl5s = now()->addSeconds(2);
            $headingsUrl = $website . "/wp-json/myaio/v1/heading-audit?key=your_secret_api_key&url=" . $website;

            $headingsArr = Cache::remember(
                'sm:headings:' . md5($headingsUrl),
                $ttl5s,
                callback: function () use ($headingsUrl) {
                    try {
                        $r = Http::get($headingsUrl);
                        return $r->successful() ? $r->json() : null;
                    } catch (\Throwable $e) {
                        return null;
                    }
                }
            );
            if (
                empty($headingsArr) ||
                empty($headingsArr['order']) ||
                !is_array($headingsArr['order'])
            ) {
                return 'DATA_UNAVAILABLE';
            }

            $order     = $headingsArr['order'];
            $prevLevel = null;
            $h1Count   = 0;
            foreach ($order as $i => $heading) {
                if (empty($heading['level'])) {
                    continue;
                }

                $level = (int) substr($heading['level'], 1);
                if ($i === 0 && $level !== 1) {
                    return 0;
                }

                if ($level === 1) {
                    $h1Count++;
                }
                if (
                    $prevLevel !== null &&
                    $level !== $prevLevel &&
                    $level !== $prevLevel + 1
                ) {
                    return 0;
                }
                $prevLevel = $level;
            }

            if ($h1Count === 0) {
                return 0;
            }

            if ($h1Count === 1) {
                return 10;
            }

            return 5;

        } catch (\Throwable $e) {
            return 'DATA_UNAVAILABLE';
        }
    }


    public function checkBacklinksHealth($website)
    {
        try {
            $ttl5s = now()->addSeconds(2);
               $payload = [
                "id"     => "123",
                "method" => "SerpstatBacklinksProcedure.getSummaryV2",
                "params" => [
                    "query"      => $website,
                    "searchType" => "domain",
                ],
            ];

            $serpstatUrl = 'https://api.serpstat.com/v4/?token=ca9f081a522c703dba7845af3aa9cf6c#SerpstatBacklinksProcedure.getSummaryV2';
            $response = Cache::remember('sm:serpstat:summary:' . md5($website), $ttl5s, function () use ($serpstatUrl, $payload) {
                try {
                    $r = Http::withHeaders([
                        'Accept'       => 'application/json',
                        'Content-Type' => 'application/json',
                    ])->post($serpstatUrl, $payload);
                    return $r->json();
                } catch (\Throwable $e) {
                    return [];
                }
            });
            if (empty($response) || !isset($response['result']['data'])) {
                return 'DATA_UNAVAILABLE';
            }

            $data = $response['result']['data'];
            $total = (int) ($data['backlinks'] ?? 0);
            $follow = (int) ($data['dofollow_backlinks'] ?? 0);
            if ($total === 0) {
                return 2;
            }

            if ($follow < 0 || $total < 0 || $follow > $total) {
                return 'DATA_UNAVAILABLE';
            }

            $ratio = ($follow / $total) * 100;

            if ($ratio >= 50 && $ratio <= 100) return 10;
            if ($ratio >= 20 && $ratio < 50) return 7;
            if ($ratio < 20) return 3;

            return 3;

        } catch (\Exception $e) {
            return 'DATA_UNAVAILABLE';
        }
    }

    public function checkContentRelevanceScore($website, $keyword)
    {
        if (empty($keyword) || empty($website)) {
            return 0;
        }

        $ttl5s = now()->addSeconds(2);
        $cacheKey = 'sm:content_relevance:' . md5($website . '|' . $keyword);

        return Cache::remember($cacheKey, $ttl5s, function () use ($website, $keyword) {
            $bertApiKey = env('SEO_REVIEW_TOOLS_API_KEY');
            $bertDetails = [
                'endpoint' => 'https://api.seoreviewtools.com/bert-score/',
                'url'      => $website,
                'keyword'  => $keyword,
                'status'   => 'skipped',
                'score'    => null,
                'points'   => 0,
                'label'    => null,
                'raw'      => null,
                'error'    => null,
            ];

            try {
                $rawScore = 0;

                // --------------------- Step 1: Call BERT API ---------------------
                if (!empty($bertApiKey)) {
                    try {
                        $bertResp = Http::timeout(120)->get('https://api.seoreviewtools.com/bert-score/', [
                            'url'     => $website,
                            'keyword' => $keyword,
                            'key'     => $bertApiKey,
                        ]);

                        if ($bertResp->successful()) {
                            $data = $bertResp->json();
                            if (!empty($data['data']['data']['BERT score'])) {
                                $bertScore = $data['data']['data']['BERT score'];
                                $label = $data['data']['data']['label'];

                                if ($bertScore >= 0.7) {
                                    $rawScore += 100; 
                                } elseif ($bertScore >= 0.4) {
                                    $rawScore += 60;  
                                } else {
                                    $rawScore += 20;  
                                }

                                $bertDetails['status'] = 'ok';
                                $bertDetails['score'] = $bertScore;
                                $bertDetails['label'] = $label;
                                $bertDetails['points'] = $rawScore;
                            } else {
                                return 'DATA_UNAVAILABLE';
                            }

                        } else {
                            $bertDetails['status'] = 'error';
                            $bertDetails['error'] = 'API request failed with status ' . $bertResp->status();
                            return 'DATA_UNAVAILABLE';
                        }

                    } catch (\Throwable $e) {
                        $bertDetails['status'] = 'error';
                        $bertDetails['error'] = $e->getMessage();
                        return 'DATA_UNAVAILABLE';
                    }
                } else {
                    return 'DATA_UNAVAILABLE';
                }

                // --------------------- Step 2: Convert raw score to final score ---------------------
                if ($rawScore >= 90) {
                    $finalScore = 10;
                } elseif ($rawScore >= 60 && $rawScore <= 89) {
                    $finalScore = 5;
                } elseif ($rawScore >= 40 && $rawScore <= 59) {
                    $finalScore = 2;
                } else {
                    $finalScore = 0;
                }

                return [
                    'status' => 'ok',
                    'raw_score' => $rawScore,
                    'final_score' => $finalScore,
                    'details' => $bertDetails,
                ];

            } catch (\Exception $e) {
                return 'DATA_UNAVAILABLE';
            }
        });
    }

    public function getMozAuthorityScores(string $baseWebsite): array
    {
        $baseWebsite = rtrim($baseWebsite, '/');

        $hostOnly = parse_url($baseWebsite, PHP_URL_HOST);
        if (!$hostOnly) {
            $hostOnly = preg_replace('#^https?://#', '', rtrim($baseWebsite, '/'));
        }

        $mozBasicToken = config('services.moz.basic_token', env('MOZ_V2_BASIC_TOKEN', ''));

        $endpoint = 'https://lsapi.seomoz.com/v2/url_metrics';

        // ---- Provider unavailable (token/host missing) ----
        if (empty($mozBasicToken) || empty($hostOnly)) {
            return [
                'status' => 'PROVIDER_UNAVAILABLE',
                'details' => [
                    'reason' => empty($mozBasicToken) ? 'missing_moz_token' : 'invalid_host',
                    'target' => $hostOnly,
                    'endpoint' => $endpoint,
                    'raw' => null,
                ],
                'raw_values' => [
                    'da' => null,
                    'pa' => null,
                    'spam' => null,
                ],
                'scores' => [
                    'da' => ['score' => 0, 'status' => 'DATA_UNAVAILABLE'],
                    'pa' => ['score' => 0, 'status' => 'DATA_UNAVAILABLE'],
                    'spam' => ['score' => 0, 'status' => 'ERROR'],
                ],
            ];
        }

        // Cache (use 2 sec for dev, later you can set 12 hours/24 hours)
        $cacheKey = 'sm:moz:authority:' . md5($hostOnly . '|' . $mozBasicToken);
        $ttl      = now()->addSeconds(2);

        $mozBody = Cache::remember($cacheKey, $ttl, function () use ($mozBasicToken, $hostOnly, $endpoint) {
            try {
                $resp = Http::withHeaders([
                        'Authorization' => 'Basic ' . $mozBasicToken,
                        'Accept'        => 'application/json',
                    ])
                    ->asJson()
                    ->timeout(120)
                    ->post($endpoint, [
                        'targets' => [$hostOnly],
                    ]);

                return $resp->ok() ? $resp->json() : null;
            } catch (\Throwable $e) {
                return null;
            }
        });

        // ---- Parse provider response ----
        $first = null;

        // Your sample shape: { "results": { "0": {...} } }
        if (is_array($mozBody)) {
            if (isset($mozBody['results']) && is_array($mozBody['results'])) {
                // results might be associative with "0" key
                $first = $mozBody['results'][0] ?? $mozBody['results']['0'] ?? null;
            }
        }

        $daRaw   = is_array($first) ? ($first['domain_authority'] ?? null) : null;
        $paRaw   = is_array($first) ? ($first['page_authority'] ?? null) : null;
        $spamRaw = is_array($first) ? ($first['spam_score'] ?? null) : null;

        // ---- Scoring helpers ----
        $scoreDA = function ($daRaw): array {
            if (!is_numeric($daRaw)) {
                return ['score' => 0, 'status' => 'DATA_UNAVAILABLE'];
            }
            $da = (float) $daRaw;
            return ['score' => ($da >= 10 ? 8 : 5), 'status' => 'OK'];
        };

        $scorePA = function ($paRaw): array {
            if (!is_numeric($paRaw)) {
                return ['score' => 0, 'status' => 'DATA_UNAVAILABLE'];
            }
            $pa = (float) $paRaw;

            if ($pa >= 10) return ['score' => 8, 'status' => 'OK'];
            if ($pa >= 5)  return ['score' => 5, 'status' => 'OK'];
            return ['score' => 0, 'status' => 'OK'];
        };

        $scoreSpam = function ($spamRaw): array {
            // Null/missing/malformed/provider error => score 0
            if (!is_numeric($spamRaw)) {
                return ['score' => 0, 'status' => 'ERROR'];
            }

            $spam = (float) $spamRaw;

            // Requirement: -1 means "no score from Moz" -> treat as 0%
            if ($spam < 0) {
                $spam = 0;
            }

            // Thresholds (percentage)
            if ($spam <= 5) {
                return ['score' => 5, 'status' => 'OK'];      // 0–5%
            } elseif ($spam <= 15) {
                return ['score' => 3, 'status' => 'OK'];      // >5–15%
            }

            return ['score' => 1, 'status' => 'OK'];          // >15%
        };


        $daScored   = $scoreDA($daRaw);
        $paScored   = $scorePA($paRaw);
        $spamScored = $scoreSpam($spamRaw);

        return [
            'status' => 'OK',
            'details' => [
                'target'   => $hostOnly,
                'endpoint' => $endpoint,
                'raw'      => $mozBody,
            ],
            'raw_values' => [
                'da'   => is_numeric($daRaw) ? (float)$daRaw : $daRaw,
                'pa'   => is_numeric($paRaw) ? (float)$paRaw : $paRaw,
                'spam' => is_numeric($spamRaw) ? (float)$spamRaw : $spamRaw,
            ],
            'scores' => [
                'da'   => $daScored,
                'pa'   => $paScored,
                'spam' => $spamScored,
            ],
        ];
    }

    public function checkPsiMobilePerformance(string $baseWebsite): array
    {
        $baseWebsite = rtrim($baseWebsite, '/');

        // Plugin endpoint
        $endpoint = $baseWebsite . '/wp-json/myaio/v1/psi';

        // Small cache for dev (you can bump this later)
        $cacheKey = 'sm:psi_mobile:' . md5($endpoint);
        $ttl      = now()->addSeconds(2);

        $data = Cache::remember($cacheKey, $ttl, function () use ($endpoint) {
            try {
                $resp = Http::timeout(120)->get($endpoint);

                if (!$resp->ok()) {
                    return null;
                }

                return $resp->json();
            } catch (\Throwable $e) {
                return null;
            }
        });

        // ---- API fail / invalid top-level response ----
        if (!is_array($data)) {
            return [
                'score'  => 0,
                'status' => 'DATA_UNAVAILABLE',
                'details' => [
                    'endpoint' => $endpoint,
                    'note'     => 'PSI plugin API unreachable or invalid response.',
                    'raw'      => $data,
                ],
            ];
        }

        // Extract mobile performance score
        // Shape: results.mobile.scores.performance
        $perfRaw = data_get($data, 'results.mobile.scores.performance', null);

        if (!is_numeric($perfRaw)) {
            // Missing / null / malformed = DATA_UNAVAILABLE
            return [
                'score'  => 0,
                'status' => 'DATA_UNAVAILABLE',
                'details' => [
                    'endpoint'  => $endpoint,
                    'note'      => 'Mobile performance score missing or not numeric.',
                    'raw_value' => $perfRaw,
                    'raw'       => $data,
                ],
            ];
        }

        $performance = (float) $perfRaw;

        // Clamp to 0–100 just in case
        if ($performance < 0)   $performance = 0;
        if ($performance > 100) $performance = 100;

        // -------- Scoring per acceptance criteria --------
        // ≥80  → 5
        // 60–79 → 3
        // 40–59 → 2
        // <40  → 0
        if ($performance >= 80) {
            $score = 5;
        } elseif ($performance >= 60) {
            $score = 3;
        } elseif ($performance >= 40) {
            $score = 2;
        } else {
            $score = 0;
        }

        return [
            'score'  => $score,
            'status' => 'OK',
            'details' => [
                'endpoint'    => $endpoint,
                'performance' => $performance,
                'note'        => 'PSI mobile performance scored using thresholds ≥80/60–79/40–59/<40.',
                'raw'         => $data, // keep for debugging
            ],
        ];
    }

    public function calculateSchemaMarkupScore(string $baseWebsite): array
    {
        $baseWebsite = rtrim($baseWebsite, '/');
        $ttl = now()->addSeconds(2);

        $apiUrl = $baseWebsite . '/wp-json/myaio/v1/knowledge-graph-signals?key=your_secret_api_key';

        $response = Cache::remember(
            'sm:kg-schema:' . md5($apiUrl),
            $ttl,
            function () use ($apiUrl) {
                try {
                    $res = Http::timeout(120)->get($apiUrl);
                    return $res->successful() ? $res->json() : null;
                } catch (\Throwable $e) {
                    return null;
                }
            }
        );

        // API / fetch failure → DATA_UNAVAILABLE
        if (!is_array($response)) {
            return [
                'score'  => 0,
                'status' => 'DATA_UNAVAILABLE',
                'details' => [
                    'reason' => 'Knowledge graph API unavailable or malformed response',
                ],
            ];
        }

        // Safely pull entity_schema + sources
        $schema  = $response['signals']['entity_schema'] ?? [];
        $sources = $schema['sources'] ?? [];

        // JSON-LD presence:
        // 1) Preferred: signals.entity_schema.sources.jsonld
        // 2) Fallback: presence.jsonld (if older versions ever had it)
        $jsonLdPresent = (bool) ($sources['jsonld'] ?? ($response['presence']['jsonld'] ?? false));

        // JSON-LD missing => score 0
        if (!$jsonLdPresent) {
            return [
                'score'  => 0,
                'status' => 'OK',
                'details' => [
                    'jsonld' => false,
                    'reason' => 'JSON-LD schema not present',
                ],
            ];
        }

        // ---------------- New strict validation rules ----------------

        // Raw values
        $name = trim((string) ($schema['name'] ?? ''));
        $url  = trim((string) ($schema['url']  ?? ''));

        $types    = $schema['types']    ?? [];
        $contexts = $schema['contexts'] ?? [];

        if (!is_array($types)) {
            $types = (array) $types;
        }
        if (!is_array($contexts)) {
            $contexts = (array) $contexts;
        }

        // Presence flags
        $hasNamePresent    = (bool) ($schema['name_present']    ?? false);
        $hasUrlPresent     = (bool) ($schema['url_present']     ?? false);
        $hasContextPresent = (bool) ($schema['context_present'] ?? false);
        $hasTypesPresent   = !empty($types);

        // Value-level validations

        // 1) Name: only validate if name is present
        $hasValidName = $hasNamePresent
            ? ($name !== '')
            : false;

        // 2) URL: only validate if url is present
        $hasValidUrl = $hasUrlPresent
            ? ($url !== '' && rtrim($url, '/') === $baseWebsite)
            : false;

        // 3) Context: only validate if context is present
        $hasValidContext = $hasContextPresent
            ? in_array('https://schema.org', $contexts, true)
            : false;

        // 4) Type: only validate if types are present
        $allowedTypes = [
            'Organization',
            'LocalBusiness',
            'Place',
            'OnlineBusiness',
            'Corporation',
            'ProfessionalService',
        ];

        $hasValidType = $hasTypesPresent
            ? count(array_intersect($allowedTypes, $types)) > 0
            : false;


        // All must be valid to get full score
        $allValid = $hasValidName && $hasValidUrl && $hasValidContext && $hasValidType;

        // At least one valid field?
        $anyValid = $hasValidName || $hasValidUrl || $hasValidContext || $hasValidType;

        // Decide score
        if (!$anyValid) {
            // JSON-LD exists, but none of the required fields are valid → treat as 0
            $score = 0;
            $reason = 'JSON-LD present but none of @context, @type, name, or url are valid.';
        } elseif ($allValid) {
            $score = 7;
            $reason = 'Valid JSON-LD schema with correct @context, @type, name, and url.';
        } else {
            $score = 4;
            $reason = 'JSON-LD present but one or more of @context, @type, name, or url are missing or invalid.';
        }

        return [
            'score'  => $score,
            'status' => 'OK',
            'details' => [
                'jsonld'             => true,
                'name_present'       => $hasNamePresent,
                'url_present'        => $hasUrlPresent,
                'context_present'    => $hasContextPresent,
                'types_present'      => $hasTypesPresent,

                'name_valid'         => $hasValidName,
                'url_valid'          => $hasValidUrl,
                'context_valid'      => $hasValidContext,
                'type_valid'         => $hasValidType,

                'name'               => $name,
                'url'                => $url,
                'base_website'       => $baseWebsite,
                'contexts'           => $contexts,
                'types'              => $types,
                'allowed_types'      => $allowedTypes,

                'reason'             => $reason,
                'raw_schema'         => $schema,
                'raw_api_response' => $response
            ],
        ];
    }
}
