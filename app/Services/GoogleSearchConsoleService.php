<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class GoogleSearchConsoleService
{
    protected $siteUrl;
    protected $accessToken;
    protected $batchSize = 25000;
    
    public function __construct($accessToken = null)
    {
        $this->accessToken = $accessToken;
    }

    protected function calculateSummaryStats($keywords)
{
    $totalKeywords = count($keywords);
    $top3Count = 0;
    $top10Count = 0;
    $top20Count = 0;
    
    foreach ($keywords as $keyword) {
        $position = $keyword['position'] ?? $keyword['avg_position'] ?? 999;
        
        if ($position <= 3) {
            $top3Count++;
        }
        if ($position <= 10) {
            $top10Count++;
        }
        if ($position <= 20) {
            $top20Count++;
        }
    }
    
    return [
        'total_keywords' => $totalKeywords,
        'keywords_top_3' => $top3Count,
        'keywords_top_10' => $top10Count,
        'keywords_top_20' => $top20Count,
        'keywords_11_20' => $top20Count - $top10Count,
        'keywords_beyond_20' => $totalKeywords - $top20Count
    ];
}
    
    /**
     * Get keywords with flexible field selection
     */
    public function getKeywords($siteUrl, array $options = [])
    {
        $this->siteUrl = $this->normalizeSiteUrl($siteUrl);
        
        // Extract options with defaults
        $dateRange = $options['date_range'] ?? 'last_30_days';
        $country = $options['country'] ?? null;
        $limit = $options['limit'] ?? 1000;
        $fields = $options['fields'] ?? 'all';
        $minImpressions = $options['min_impressions'] ?? 0;
        $minPosition = $options['min_position'] ?? 0;
        $maxPosition = $options['max_position'] ?? 100;
        
        $cacheKey = $this->generateCacheKey($siteUrl, $options);
        
        // Try cache first (1 hour cache)
        if ($options['use_cache'] ?? true) {
            $cached = Cache::get($cacheKey);
            if ($cached) return $cached;
        }
        
        // Get date ranges
        $dates = $this->getDateRanges($dateRange, $options['start_date'] ?? null, $options['end_date'] ?? null);
        
        // Fetch from GSC API
        $keywords = $this->fetchKeywordsFromAPI($dates, $country);

            // Aggregate by keyword if pages are included
        $includePages = $options['include_pages'] ?? true;
        if ($includePages) {
        $keywords = $this->aggregateKeywordsByQuery($keywords);
    }
         
        // Apply filters
        $keywords = $this->applyFilters($keywords, $minImpressions, $minPosition, $maxPosition, $limit);

            $summary = $this->calculateSummaryStats($keywords);
        
        // Format response based on requested fields
        $result = $this->formatResponse($keywords, $fields);

        if ($options['include_summary'] ?? false) {
        $result = [
            'keywords' => $result,
            'summary' => $summary
        ];
    }
        
        // Cache the result
        if ($options['use_cache'] ?? true) {
            Cache::put($cacheKey, $result, 3600);
        }
        
        return $result;
    }
    
    /**
     * Fetch keywords from GSC API
     */
    protected function fetchKeywordsFromAPI($dates, $country = null)
    {
        $url = "https://www.googleapis.com/webmasters/v3/sites/" . 
               urlencode($this->siteUrl) . "/searchAnalytics/query";
        
        $requestBody = [
            'startDate' => $dates['start'],
            'endDate' => $dates['end'],
            'dimensions' => ['query', 'page'],
            'rowLimit' => $this->batchSize,
            'dataState' => 'final'
        ];
        
        if ($country) {
            $requestBody['dimensionFilterGroups'] = [
                [
                    'filters' => [
                        [
                            'dimension' => 'country',
                            'expression' => strtolower($country),
                            'operator' => 'equals'
                        ]
                    ]
                ]
            ];
        }
        
        $response = Http::withToken($this->accessToken)
            ->timeout(30)
            ->retry(2, 100)
            ->post($url, $requestBody);
        
        if (!$response->successful()) {
            throw new \Exception('Failed to fetch keywords from GSC');
        }
        
        $data = $response->json();
        return $this->parseKeywordData($data['rows'] ?? []);
    }
    
    /**
     * Parse keyword data from API response
     */
    protected function parseKeywordData($rows)
    {
        $keywords = [];
        
        foreach ($rows as $row) {
            if (!isset($row['keys'][0])) continue;
            
            $keywords[] = [
                'keyword' => $row['keys'][0],
                'page' => $row['keys'][1] ?? null,
                'clicks' => (int) ($row['clicks'] ?? 0),
                'impressions' => (int) ($row['impressions'] ?? 0),
                'ctr' => round(($row['ctr'] ?? 0) * 100, 2),
                'position' => round($row['position'] ?? 0, 1)
            ];
        }
        
        return $keywords;
    }
    
    /**
     * Apply filters to keywords
     */
    protected function applyFilters($keywords, $minImpressions, $minPosition, $maxPosition, $limit)
    {
        $filtered = array_filter($keywords, function($keyword) use ($minImpressions, $minPosition, $maxPosition) {
            return $keyword['impressions'] >= $minImpressions &&
                   $keyword['position'] >= $minPosition &&
                   $keyword['position'] <= $maxPosition;
        });
        
        // Sort by impressions (highest first)
        usort($filtered, function($a, $b) {
            return $b['impressions'] - $a['impressions'];
        });
        
        // Apply limit
        return array_slice($filtered, 0, $limit);
    }
    
    /**
     * Format response based on requested fields
     */
    protected function formatResponse($keywords, $fields)
    {
        if ($fields === 'all') {
            return $keywords;
        }
        
        if ($fields === 'basic') {
            return array_map(function($k) {
                return [
                    'keyword' => $k['keyword'],
                    'clicks' => $k['clicks'],
                    'impressions' => $k['impressions']
                ];
            }, $keywords);
        }
        
        if ($fields === 'position') {
            return array_map(function($k) {
                return [
                    'keyword' => $k['keyword'],
                    'position' => $k['position']
                ];
            }, $keywords);
        }
        
        if (is_array($fields)) {
            return array_map(function($k) use ($fields) {
                $result = [];
                foreach ($fields as $field) {
                    if (isset($k[$field])) {
                        $result[$field] = $k[$field];
                    }
                }
                return $result;
            }, $keywords);
        }
        
        return $keywords;
    }
    
    /**
     * Get aggregated keyword metrics
     */
    public function getKeywordMetrics($siteUrl, array $options = [])
    {
        $keywords = $this->getKeywords($siteUrl, array_merge($options, ['fields' => 'all']));
        
        $totalClicks = array_sum(array_column($keywords, 'clicks'));
        $totalImpressions = array_sum(array_column($keywords, 'impressions'));
        $avgCTR = $totalImpressions > 0 ? ($totalClicks / $totalImpressions) * 100 : 0;
        $avgPosition = count($keywords) > 0 ? 
            array_sum(array_column($keywords, 'position')) / count($keywords) : 0;
        
        return [
            'total_keywords' => count($keywords),
            'total_clicks' => $totalClicks,
            'total_impressions' => $totalImpressions,
            'average_ctr' => round($avgCTR, 2),
            'average_position' => round($avgPosition, 1),
            'top_keywords' => array_slice($keywords, 0, 10)
        ];
    }
    
    /**
     * Get keyword distribution by position ranges
     */
    public function getKeywordDistribution($siteUrl, array $options = [])
    {
        $keywords = $this->getKeywords($siteUrl, array_merge($options, ['fields' => 'position', 'limit' => 25000]));
        
        $distribution = [
            'top_3' => 0,
            'top_10' => 0,
            'top_20' => 0,
            'top_50' => 0,
            'top_100' => 0,
            'beyond_100' => 0
        ];
        
        foreach ($keywords as $keyword) {
            $pos = $keyword['position'];
            if ($pos <= 3) $distribution['top_3']++;
            elseif ($pos <= 10) $distribution['top_10']++;
            elseif ($pos <= 20) $distribution['top_20']++;
            elseif ($pos <= 50) $distribution['top_50']++;
            elseif ($pos <= 100) $distribution['top_100']++;
            else $distribution['beyond_100']++;
        }
        
        return $distribution;
    }
    
    /**
     * Generate cache key
     */
    protected function generateCacheKey($siteUrl, $options)
    {
        return 'gsc_keywords_' . md5($siteUrl . serialize($options));
    }
    
    /**
     * Get date ranges
     */
    protected function getDateRanges($preset, $startDate = null, $endDate = null)
    {
        if ($startDate && $endDate) {
            return [
                'start' => Carbon::parse($startDate)->format('Y-m-d'),
                'end' => Carbon::parse($endDate)->format('Y-m-d')
            ];
        }
        
        $endDate = Carbon::now()->subDays(3);
        
        switch ($preset) {
            case 'last_7_days':
                $startDate = $endDate->copy()->subDays(6);
                break;
            case 'last_14_days':
                $startDate = $endDate->copy()->subDays(13);
                break;
            case 'last_30_days':
                $startDate = $endDate->copy()->subDays(29);
                break;
            case 'last_90_days':
                $startDate = $endDate->copy()->subDays(89);
                break;
            default:
                $startDate = $endDate->copy()->subDays(29);
        }
        
        return [
            'start' => $startDate->format('Y-m-d'),
            'end' => $endDate->format('Y-m-d')
        ];
    }
    
    /**
     * Normalize site URL
     */
    protected function normalizeSiteUrl($url)
    {
        if (!str_starts_with($url, 'http://') && 
            !str_starts_with($url, 'https://') && 
            !str_starts_with($url, 'sc-domain:')) {
            $url = 'https://' . $url;
        }
        
        if (!str_contains($url, 'sc-domain:') && !str_ends_with($url, '/')) {
            $url .= '/';
        }
        
        return $url;
    }
    
    /**
     * Set access token
     */
    public function setAccessToken($token)
    {
        $this->accessToken = $token;
        return $this;
    }

    /**
 * Get sitemaps from GSC with detailed information
 */
public function getSitemaps($siteUrl)
{
    $this->siteUrl = $this->normalizeSiteUrl($siteUrl);
    
    $url = "https://www.googleapis.com/webmasters/v3/sites/" . 
           urlencode($this->siteUrl) . "/sitemaps";
    
    $response = Http::withToken($this->accessToken)
        ->timeout(30)
        ->retry(2, 100)
        ->get($url);
    
    if (!$response->successful()) {
        throw new \Exception('Failed to fetch sitemaps from GSC');
    }
    
    $data = $response->json();
    $sitemaps = [];
    
    foreach ($data['sitemap'] ?? [] as $sitemap) {
        // Parse the sitemap path to get just the filename
        $fullPath = $sitemap['path'] ?? '';
        $filename = str_replace($this->siteUrl, '/', $fullPath);
        
        // Determine status based on errors/warnings
        $errors = $sitemap['errors'] ?? 0;
        $warnings = $sitemap['warnings'] ?? 0;
        
        if ($errors > 0) {
            $status = 'error';
        } elseif ($warnings > 0) {
            $status = 'warning';
        } elseif ($sitemap['isPending'] ?? false) {
            $status = 'pending';
        } else {
            $status = 'success';
        }
        
        // Parse contents for pages/videos/images
        $contents = $sitemap['contents'] ?? [];
        $discoveredPages = 0;
        $discoveredVideos = 0;
        $discoveredImages = 0;
        
        foreach ($contents as $content) {
            $type = strtolower($content['type'] ?? '');
            $submitted = $content['submitted'] ?? 0;
            
            switch ($type) {
                case 'web':
                    $discoveredPages = $submitted;
                    break;
                case 'video':
                    $discoveredVideos = $submitted;
                    break;
                case 'image':
                    $discoveredImages = $submitted;
                    break;
            }
        }
        
        $sitemaps[] = [
            'sitemap' => $filename,
            'full_path' => $fullPath,
            'type' => $sitemap['isSitemapsIndex'] ?? false ? 'Sitemap Index' : 'Sitemap',
            'submitted' => $sitemap['lastSubmitted'] ?? null,
            'last_read' => $sitemap['lastDownloaded'] ?? null,
            'status' => $status,
            'discovered_pages' => $discoveredPages,
            'discovered_videos' => $discoveredVideos,
            'discovered_images' => $discoveredImages,
            'errors' => $errors,
            'warnings' => $warnings,
            'is_pending' => $sitemap['isPending'] ?? false,
            'contents_detail' => $this->parseSitemapContents($contents)
        ];
    }
    
    return $sitemaps;
}

/**
 * Parse sitemap contents with more detail
 */
protected function parseSitemapContents($contents)
{
    $parsed = [];
    
    foreach ($contents as $content) {
        $type = $content['type'] ?? '';
        $submitted = $content['submitted'] ?? 0;
        $indexed = $content['indexed'] ?? 0;
        
        $parsed[] = [
            'type' => $type,
            'submitted' => $submitted,
            'indexed' => $indexed,
            'indexing_rate' => $submitted > 0 ? round(($indexed / $submitted) * 100, 2) : 0
        ];
    }
    
    return $parsed;
}

// Aggregate Keywords
protected function aggregateKeywordsByQuery($keywords)
{
    $aggregated = [];
    
    foreach ($keywords as $kw) {
        $query = $kw['keyword'];
        
        if (!isset($aggregated[$query])) {
            $aggregated[$query] = [
                'keyword' => $query,
                'total_clicks' => 0,
                'total_impressions' => 0,
                'pages' => [],
                'best_position' => 999,
                'avg_position' => 0,
                'position_sum' => 0,
                'position_count' => 0
            ];
        }
        
        // Aggregate metrics
        $aggregated[$query]['total_clicks'] += $kw['clicks'];
        $aggregated[$query]['total_impressions'] += $kw['impressions'];
        $aggregated[$query]['position_sum'] += $kw['position'];
        $aggregated[$query]['position_count']++;
        
        // Track best position
        if ($kw['position'] < $aggregated[$query]['best_position']) {
            $aggregated[$query]['best_position'] = $kw['position'];
        }
        
        // Add page data
        $aggregated[$query]['pages'][] = [
            'url' => $kw['page'],
            'clicks' => $kw['clicks'],
            'impressions' => $kw['impressions'],
            'position' => $kw['position'],
            'ctr' => $kw['ctr']
        ];
    }
    
    // Calculate averages and format
    $result = [];
    foreach ($aggregated as $query => $data) {
        $avgPosition = $data['position_sum'] / $data['position_count'];
        $ctr = $data['total_impressions'] > 0 ? 
               ($data['total_clicks'] / $data['total_impressions']) * 100 : 0;
        
        // Sort pages by impressions
        usort($data['pages'], function($a, $b) {
            return $b['impressions'] - $a['impressions'];
        });
        
        $result[] = [
            'keyword' => $query,
            'clicks' => $data['total_clicks'],
            'impressions' => $data['total_impressions'],
            'ctr' => round($ctr, 2),
            'position' => round($data['best_position'], 1),
            'avg_position' => round($avgPosition, 1),
            'ranking_pages' => count($data['pages']),
            'top_page' => $data['pages'][0]['url'] ?? null,
            'pages' => $data['pages']
        ];
    }
    
    return $result;
}

}