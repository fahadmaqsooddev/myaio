<?php
// filepath: d:\laragon-8.2.3\www\myaio\app\Services\SeoReviewToolsService.php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class SeoReviewToolsService
{
    private string $apiKey;
    private string $baseUrl = 'https://api.seoreviewtools.com';

    public function __construct()
    {
        $this->apiKey = (string) config('services.seoreview.api_key', env('SEOREVIEWTOOL_API_KEY', ''));
    }

    /**
     * Get keyword data for keyword research
     */
    public function getKeywordData(string $keyword, string $country = 'US'): array
    {
        if (empty($this->apiKey)) {
            throw new \Exception('SEO Review Tools: Missing API key');
        }

        Log::info('SEO Review Tools API: Starting comprehensive keyword data fetch', [
            'keyword' => $keyword,
            'country' => $country,
            'api_key_present' => !empty($this->apiKey)
        ]);

        $results = [];

        try {
            // 1. Get keyword difficulty and basic metrics
            $basicData = $this->getBasicKeywordData($keyword, $country);
            $results = array_merge($results, $basicData);

            // 2. Get SERP analysis
            $serpData = $this->getSerpAnalysis($keyword, $country);
            $results = array_merge($results, $serpData);

            // 3. Get competitor analysis
            $competitorData = $this->getCompetitorAnalysis($keyword, $country);
            $results = array_merge($results, $competitorData);

            // 4. Get Google Ads recommendations
            $adsData = $this->getGoogleAdsRecommendations($keyword, $country);
            $results = array_merge($results, $adsData);

            Log::info('SEO Review Tools API: Comprehensive keyword data completed', [
                'keyword' => $keyword,
                'final_results' => $results,
                'has_basic_data' => !empty($basicData),
                'has_serp_data' => !empty($serpData),
                'has_competitor_data' => !empty($competitorData),
                'has_ads_data' => !empty($adsData),
                'result_keys' => array_keys($results)
            ]);

        } catch (\Exception $e) {
            Log::error('SEO Review Tools API: Error getting comprehensive data', [
                'keyword' => $keyword,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }

        return $results;
    }

    /**
     * Get basic keyword data
     */
    private function getBasicKeywordData(string $keyword, string $country): array
    {
        Log::info('SEO Review Tools API: Fetching basic keyword data', [
            'keyword' => $keyword,
            'country' => $country,
            'endpoint' => '/keyword-difficulty/'
        ]);

        try {
            // Use correct endpoint format with query parameters
            $response = Http::timeout(30)->get($this->baseUrl . '/keyword-difficulty/', [
                'keyword' => $keyword,
                'country' => strtolower($country),
                'key' => $this->apiKey
            ]);

            Log::info('SEO Review Tools API: Basic keyword data raw response', [
                'keyword' => $keyword,
                'status_code' => $response->status(),
                'headers' => $response->headers(),
                'raw_body' => $response->body(),
                'successful' => $response->successful()
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                Log::info('SEO Review Tools API: Basic keyword data parsed response', [
                    'keyword' => $keyword,
                    'parsed_data' => $data
                ]);

                if ($data['status'] === 'ok') {
                    $formattedData = [
                        'volume' => (int) ($data['data']['search_volume'] ?? 0),
                        'cpc' => (float) ($data['data']['cpc'] ?? 0),
                        'difficulty' => (int) ($data['data']['difficulty'] ?? 0),
                        'competition' => (int) ($data['data']['competition'] ?? 0),
                        'competition_level' => $data['data']['competition_level'] ?? 'Medium'
                    ];

                    Log::info('SEO Review Tools API: Basic keyword data formatted result', [
                        'keyword' => $keyword,
                        'formatted_data' => $formattedData
                    ]);

                    return $formattedData;
                }
            } else {
                Log::error('SEO Review Tools API: Basic keyword data request failed', [
                    'keyword' => $keyword,
                    'status_code' => $response->status(),
                    'response_body' => $response->body()
                ]);
            }
        } catch (\Exception $e) {
            Log::error('SEO Review Tools: Basic keyword data exception', [
                'keyword' => $keyword,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }

        $defaultData = [
            'volume' => 0,
            'cpc' => 0,
            'difficulty' => 0,
            'competition' => 0,
            'competition_level' => 'Medium'
        ];

        Log::info('SEO Review Tools API: Returning default basic data', [
            'keyword' => $keyword,
            'default_data' => $defaultData
        ]);

        return $defaultData;
    }

    /**
     * Get SERP analysis
     */
    private function getSerpAnalysis(string $keyword, string $country): array
    {
        Log::info('SEO Review Tools API: Fetching SERP analysis', [
            'keyword' => $keyword,
            'country' => $country,
            'endpoint' => '/serp-checker/'
        ]);

        try {
            // Use correct endpoint format
            $response = Http::timeout(30)->get($this->baseUrl . '/serp-checker/', [
                'keyword' => $keyword,
                'country' => strtolower($country),
                'key' => $this->apiKey
            ]);

            Log::info('SEO Review Tools API: SERP analysis raw response', [
                'keyword' => $keyword,
                'status_code' => $response->status(),
                'raw_body' => $response->body(),
                'successful' => $response->successful()
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                Log::info('SEO Review Tools API: SERP analysis parsed response', [
                    'keyword' => $keyword,
                    'parsed_data' => $data
                ]);

                if ($data['status'] === 'ok') {
                    $serpData = [];
                    $results = $data['data']['serp_results'] ?? [];

                    foreach ($results as $index => $result) {
                        $serpData[] = [
                            'position' => $index + 1,
                            'url' => $result['url'] ?? '',
                            'title' => $result['title'] ?? '',
                            'description' => $result['description'] ?? '',
                            'domain_authority' => $this->getDomainAuthority($result['url'] ?? ''),
                            'backlinks' => $result['backlinks'] ?? 0,
                            'referring_domains' => $result['referring_domains'] ?? 0,
                            'organic_traffic' => $result['organic_traffic'] ?? 0
                        ];
                    }

                    $formattedResult = ['serp_data' => $serpData];

                    Log::info('SEO Review Tools API: SERP analysis formatted result', [
                        'keyword' => $keyword,
                        'results_count' => count($serpData),
                        'formatted_result' => $formattedResult
                    ]);

                    return $formattedResult;
                }
            } else {
                Log::error('SEO Review Tools API: SERP analysis request failed', [
                    'keyword' => $keyword,
                    'status_code' => $response->status(),
                    'response_body' => $response->body()
                ]);
            }
        } catch (\Exception $e) {
            Log::error('SEO Review Tools: SERP analysis exception', [
                'keyword' => $keyword,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }

        $defaultResult = ['serp_data' => []];
        
        Log::info('SEO Review Tools API: Returning default SERP data', [
            'keyword' => $keyword,
            'default_result' => $defaultResult
        ]);

        return $defaultResult;
    }

    /**
     * Get competitor analysis
     */
    private function getCompetitorAnalysis(string $keyword, string $country): array
    {
        Log::info('SEO Review Tools API: Fetching competitor analysis', [
            'keyword' => $keyword,
            'country' => $country
        ]);

        try {
            $serpData = $this->getSerpAnalysis($keyword, $country);
            $competitors = [];

            foreach ($serpData['serp_data'] ?? [] as $result) {
                $competitors[] = [
                    'url' => $result['url'],
                    'title' => $result['title'],
                    'domain_authority' => $result['domain_authority'],
                    'backlinks' => $result['backlinks'],
                    'referring_domains' => $result['referring_domains'],
                    'organic_traffic' => $result['organic_traffic']
                ];
            }

            $formattedResult = ['competitors' => $competitors];

            Log::info('SEO Review Tools API: Competitor analysis result', [
                'keyword' => $keyword,
                'competitors_count' => count($competitors),
                'formatted_result' => $formattedResult
            ]);

            return $formattedResult;
        } catch (\Exception $e) {
            Log::error('SEO Review Tools: Competitor analysis exception', [
                'keyword' => $keyword,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }

        $defaultResult = ['competitors' => []];
        
        Log::info('SEO Review Tools API: Returning default competitors data', [
            'keyword' => $keyword,
            'default_result' => $defaultResult
        ]);

        return $defaultResult;
    }

    /**
     * Get Google Ads recommendations
     */
    private function getGoogleAdsRecommendations(string $keyword, string $country): array
    {
        Log::info('SEO Review Tools API: Fetching Google Ads recommendations', [
            'keyword' => $keyword,
            'country' => $country,
            'endpoint' => '/api/v1/keyword/suggestions'
        ]);

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json'
            ])->post($this->baseUrl . '/api/v1/keyword/suggestions', [
                'keyword' => $keyword,
                'country' => $country,
                'limit' => 20
            ]);

            Log::info('SEO Review Tools API: Google Ads recommendations raw response', [
                'keyword' => $keyword,
                'status_code' => $response->status(),
                'headers' => $response->headers(),
                'raw_body' => $response->body(),
                'successful' => $response->successful()
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                Log::info('SEO Review Tools API: Google Ads recommendations parsed response', [
                    'keyword' => $keyword,
                    'parsed_data' => $data
                ]);

                $recommendations = [];

                foreach ($data['suggestions'] ?? [] as $suggestion) {
                    $recommendations[] = [
                        'keyword' => $suggestion['keyword'] ?? '',
                        'search_volume' => (int) ($suggestion['search_volume'] ?? 0),
                        'cpc' => (float) ($suggestion['cpc'] ?? 0),
                        'competition' => (int) ($suggestion['competition'] ?? 0),
                        'purchase_rating' => 'Average',
                        'competitors' => 1
                    ];
                }

                $formattedResult = ['google_ads_recommendations' => $recommendations];

                Log::info('SEO Review Tools API: Google Ads recommendations formatted result', [
                    'keyword' => $keyword,
                    'recommendations_count' => count($recommendations),
                    'formatted_result' => $formattedResult
                ]);

                return $formattedResult;
            } else {
                Log::error('SEO Review Tools API: Google Ads recommendations request failed', [
                    'keyword' => $keyword,
                    'status_code' => $response->status(),
                    'response_body' => $response->body()
                ]);
            }
        } catch (\Exception $e) {
            Log::error('SEO Review Tools: Google Ads recommendations exception', [
                'keyword' => $keyword,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }

        $defaultResult = ['google_ads_recommendations' => []];
        
        Log::info('SEO Review Tools API: Returning default recommendations data', [
            'keyword' => $keyword,
            'default_result' => $defaultResult
        ]);

        return $defaultResult;
    }

    /**
     * Get domain authority for a URL (simplified)
     */
    private function getDomainAuthority(string $url): int
    {
        // This is a simplified implementation
        // In a real scenario, you'd call a domain authority API
        $domain = parse_url($url, PHP_URL_HOST);
        
        // Simple heuristic based on domain
        if (strpos($domain, 'google.com') !== false) return 100;
        if (strpos($domain, 'wikipedia.org') !== false) return 95;
        if (strpos($domain, 'youtube.com') !== false) return 90;
        if (strpos($domain, 'facebook.com') !== false) return 85;
        if (strpos($domain, 'amazon.com') !== false) return 80;
        
        // Random authority for other domains (for demo purposes)
        return rand(20, 75);
    }

    /**
     * Perform full page analysis (readability + seo content analysis URL)
     * Docs:
     * - Readability (URL): GET /readability-score/?url={URL}&key={KEY}
     * - SEO Content Analysis (URL): GET /seo-content-analysis-4-1/?url={URL}&keyword={KW}&key={KEY}
     */
    public function analyzePage(string $url, string $keyword): array
    {
        if (empty($this->apiKey)) {
            Log::error('SEO Review Tools: Missing API key');
            return $this->errorResponse('Missing API key for SEO Review Tools');
        }

        Log::info('SEO Review Tools API: Starting page analysis', [
            'url' => $url,
            'keyword' => $keyword
        ]);

        $readability = $this->fetchReadability($url);
        $seo = $this->fetchSeoChecker($url, $keyword);

        $normalized = [
            'readability'     => $readability['data'] ?? [],
            'seo_overview'    => $seo['data']['overview'] ?? [],
            'section_scores'  => $seo['data']['section_scores'] ?? [],
            'timestamp'       => now()->toIso8601String(),
            'errors'          => array_filter([
                $readability['error'] ?? null,
                $seo['error'] ?? null
            ])];

        Log::info('SEO Review Tools API: Analysis completed', [
            'url' => $url,
            'readability_ok' => empty($readability['error']),
            'seo_ok' => empty($seo['error'])
        ]);

        return $normalized;
    }

    private function fetchReadability(string $url): array
    {
        Log::info('SEO Review Tools API: Fetching readability data', [
            'url' => $url,
            'endpoint' => '/readability-score/'
        ]);

        try {
            $endpoint = rtrim($this->baseUrl, '/') . '/readability-score/';

            $resp = Http::acceptJson()
                ->timeout(45)
                ->get($endpoint, [
                    'url' => $url,
                    'key' => $this->apiKey,
                ]);

            Log::info('SEO Review Tools API: Readability raw response', [
                'url' => $url,
                'status_code' => $resp->status(),
                'headers' => $resp->headers(),
                'raw_body' => $resp->body(),
                'successful' => $resp->successful()
            ]);

            if (!$resp->ok()) {
                Log::warning('SEO Review Tools Readability: Non-200', [
                    'url' => $url,
                    'status'       => $resp->status(),
                    'content_type' => $resp->header('Content-Type'),
                    'body_preview' => \Illuminate\Support\Str::limit($resp->body(), 400),
                ]);
                return ['error' => 'readability_request_failed'];
            }

            // Detect HTML error pages defensively
            if ($this->isHtmlResponse($resp)) {
                Log::warning('SEO Review Tools Readability: HTML error page detected', [
                    'url' => $url,
                    'status'       => $resp->status(),
                    'content_type' => $resp->header('Content-Type'),
                    'body_preview' => \Illuminate\Support\Str::limit($resp->body(), 400),
                ]);
                return ['error' => 'readability_html_error'];
            }

            $json = $resp->json();
            
            Log::info('SEO Review Tools API: Readability parsed response', [
                'url' => $url,
                'parsed_json' => $json
            ]);

            if (!$json || ($json['status'] ?? null) !== 'ok') {
                Log::warning('SEO Review Tools Readability: non-JSON or status!=ok', [
                    'url' => $url,
                    'content_type' => $resp->header('Content-Type'),
                    'body_preview' => \Illuminate\Support\Str::limit($resp->body(), 400),
                    'parsed_json' => $json
                ]);
                return ['error' => 'readability_non_json_or_error'];
            }

            Log::info('SEO Review Tools Readability response (trimmed)', [
                'url' => $url,
                'status_code' => $json['status_code'] ?? 'unknown',
                'has_result' => isset($json['data']) ? 'yes' : 'no',
                'data' => $json['data'] ?? [],
                'scores_preview' => [
                    'flesch_reading_ease' => data_get($json, 'data.flesch_reading_ease'),
                    'grade_level'         => data_get($json, 'data.flesch_kincaid_grade_level'),
                ],
            ]);

            return ['data' => $json['data'] ?? $json];
        } catch (\Throwable $e) {
            Log::error('SEO Review Tools Readability exception', [
                'url' => $url,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return ['error' => 'readability_exception'];
        }
    }

    private function fetchSeoChecker(string $url, string $keyword, ?string $relatedKeywords = null): array
    {
        Log::info('SEO Review Tools API: Fetching SEO content analysis', [
            'url' => $url,
            'keyword' => $keyword,
            'related_keywords' => $relatedKeywords,
            'endpoint' => '/seo-content-analysis-4-1/'
        ]);

        try {
            $endpoint = rtrim($this->baseUrl, '/') . '/seo-content-analysis-4-1/'; // correct endpoint
            $query = [
                'url'     => $url,
                'keyword' => $keyword,
                'key'     => $this->apiKey,
            ];
            if ($relatedKeywords) {
                $query['relatedkeywords'] = $relatedKeywords; // optional
            }

            Log::info('SEO Review Tools API: SEO content analysis request parameters', [
                'url' => $url,
                'query_params' => $query
            ]);

            $resp = Http::acceptJson()
                ->timeout(60)
                ->get($endpoint, $query);

            Log::info('SEO Review Tools API: SEO content analysis raw response', [
                'url' => $url,
                'status_code' => $resp->status(),
                'headers' => $resp->headers(),
                'raw_body' => $resp->body(),
                'successful' => $resp->successful()
            ]);

            if (!$resp->ok()) {
                Log::warning('SRT SEO Content Analysis: Non-200', [
                    'url' => $url,
                    'status'        => $resp->status(),
                    'content_type'  => $resp->header('Content-Type'),
                    'body_preview'  => \Illuminate\Support\Str::limit($resp->body(), 500),
                ]);
                return ['error' => 'seo_checker_request_failed'];
            }

            if ($this->isHtmlResponse($resp)) {
                Log::warning('SRT SEO Content Analysis: HTML error page detected', [
                    'url' => $url,
                    'status'        => $resp->status(),
                    'content_type'  => $resp->header('Content-Type'),
                    'body_preview'  => \Illuminate\Support\Str::limit($resp->body(), 500),
                ]);
                return ['error' => 'seo_checker_html_error'];
            }

            $json = $resp->json();
            
            Log::info('SEO Review Tools API: SEO content analysis parsed response', [
                'url' => $url,
                'parsed_json' => $json
            ]);

            if (!$json || ($json['status'] ?? null) !== 'ok') {
                Log::warning('SRT SEO Content Analysis: non-json or status!=ok', [
                    'url' => $url,
                    'content_type' => $resp->header('Content-Type'),
                    'body_preview' => \Illuminate\Support\Str::limit($resp->body(), 500),
                    'parsed_json' => $json
                ]);
                return ['error' => 'seo_checker_non_json_or_error'];
            }

            $data = $json['data'] ?? [];

            // Minimal, stable normalization based on docs (Overview & sections)
            $scores = [
                'overall_seo_score'      => data_get($data, 'Overview.Overall SEO score'),
                'available_seo_points'   => data_get($data, 'Overview.Available SEO points'),
                'earned_seo_points'      => data_get($data, 'Overview.Earned SEO points'),
                'errors'                 => data_get($data, 'Overview.Summary.Errors'),
                'warnings'               => data_get($data, 'Overview.Summary.Warnings'),
                'optimized'              => data_get($data, 'Overview.Summary.Optimized'),
            ];

            $sectionScores = [
                'title_tag'          => data_get($data, 'Title tag.SEO Score'),
                'meta_description'   => data_get($data, 'Meta description.SEO Score'),
                'headings'           => data_get($data, 'Page Headings summary.SEO Score'),
                'word_count'         => data_get($data, 'Word count.SEO Score'),
                'links'              => data_get($data, 'On page links summary.SEO Score'),
                'images'             => data_get($data, 'Image analysis.SEO Score'),
                'keyword_density'    => data_get($data, 'Keyword density.SEO Score'),
                'related_keywords'   => data_get($data, 'Related keywords.SEO Score'),
            ];

            Log::info('SRT SEO Content Analysis response (trimmed)', [
                'url' => $url,
                'overview' => array_filter($scores, fn($v) => $v !== null),
                'sections' => array_filter($sectionScores, fn($v) => $v !== null),
            ]);

            $result = [
                'data' => [
                    'raw'             => $data,
                    'overview'        => array_filter($scores, fn($v) => $v !== null),
                    'section_scores'  => array_filter($sectionScores, fn($v) => $v !== null),
                ]
            ];

            Log::info('SEO Review Tools API: SEO content analysis final result', [
                'url' => $url,
                'final_result' => $result
            ]);

            return $result;

        } catch (\Throwable $e) {
            Log::error('SRT SEO Content Analysis exception', [
                'url'   => $url,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return ['error' => 'seo_checker_exception'];
        }
    }

    private function headers(): array
    {
        return [
            // Note: SEO Review Tools expects ?key= in query; header is optional.
            'Accept' => 'application/json'
        ];
    }

    private function errorResponse(string $message): array
    {
        return [
            'readability' => [],
            'seo_analysis' => [],
            'content_metrics' => [],
            'timestamp' => now()->toIso8601String(),
            'errors' => [$message]
        ];
    }

    private function isHtmlResponse(\Illuminate\Http\Client\Response $r): bool
    {
        $ct = strtolower($r->header('Content-Type') ?? '');
        if (str_contains($ct, 'text/html')) return true;
        $body = ltrim($r->body());
        return str_starts_with($body, '<!DOCTYPE html') || str_starts_with($body, '<html');
    }
}
