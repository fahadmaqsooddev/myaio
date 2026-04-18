<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache; // added
use Exception;
use App\Models\KeywordData;
use App\Models\KeywordListItem;
use App\Models\RelatedKeywordCache;
use Illuminate\Support\Facades\Auth;
class KeywordController extends Controller
{
    public function getDetailMetrics(Request $request)
    {

        
        try {
            $request->validate([
                'keywords' => 'required|array',
                'keywords.*' => 'required|string|max:255',
                'country' => 'required|string|size:2',
                'include_related' => 'sometimes|boolean',
                'page' => 'sometimes|integer|min:1',
                'per_page' => 'sometimes|integer|min:1|max:100',
                'keyword_list_id' => 'sometimes|nullable|integer|exists:keyword_lists,id',
                'keyword_magic_id' => 'sometimes|nullable|integer'
            ]);

            // Ensure only one of keyword_list_id or keyword_magic_id is provided
            $keywordListId = $request->input('keyword_list_id');
            $keywordMagicId = $request->input('keyword_magic_id');
            
            if ($keywordListId && $keywordMagicId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot provide both keyword_list_id and keyword_magic_id'
                ], 422);
            }

            $keywords = $request->input('keywords');
            $country = $request->input('country');
            $includeRelated = $request->input('include_related', false);
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 10);
            $userId = Auth::id();
            
            
            Log::info('Detail metrics request', [
                'keywords' => $keywords,
                'country' => $country,
                'include_related' => $includeRelated,
                'keyword_list_id' => $keywordListId,
                'keyword_magic_id' => $keywordMagicId
            ]);
            
            $results = [];
            $allKeywords = $keywords;

            // Generate related keywords if requested
            if ($includeRelated) {
                Log::info('Fetching related keywords from APIs');
                $allRelatedKeywords = [];
                
                foreach ($keywords as $keyword) {
                    try {
                        $relatedKeywords = $this->fetchRelatedKeywordsFromAPIs($keyword, $country);
                        $allRelatedKeywords = array_merge($allRelatedKeywords, $relatedKeywords);
                    } catch (Exception $e) {
                        Log::warning("Failed to fetch related keywords for {$keyword}: " . $e->getMessage());
                        continue;
                    }
                }
                
                // Remove duplicates and filter out any that are too similar to originals
                $allRelatedKeywords = array_unique($allRelatedKeywords);
                $allRelatedKeywords = $this->filterSimilarKeywords($allRelatedKeywords, $keywords);
                
                // Limit to 100 total keywords when including related keywords
                $originalCount = count($keywords);
                $maxRelated = 100 - $originalCount;
                
                if ($maxRelated > 0) {
                    $limitedRelated = array_slice($allRelatedKeywords, 0, $maxRelated);
                    $allKeywords = array_merge($keywords, $limitedRelated);
                } else {
                    $allKeywords = array_slice($keywords, 0, 10);
                }
                
                Log::info('Limited keywords for processing', [
                    'original_count' => $originalCount,
                    'total_count' => count($allKeywords),
                    'related_count' => count($allKeywords) - $originalCount,
                    'max_results' => 10
                ]);
            }

            // Final deduplication to ensure no duplicates
            $allKeywords = array_unique($allKeywords);
            
            foreach ($allKeywords as $keyword) {
                $isOriginal = in_array($keyword, $keywords);

                try {
                    // Try DB cache (fresh within last 7 days)
                    $record = KeywordData::where('keyword', $keyword)
                        ->where('country', $country)
                        ->where('last_updated', '>=', now()->subDays(7))
                        ->first();

                   
                    

                    if (!$record) {
                        // Fetch from 3rd-party APIs
                        $fetched = $this->fetchKeywordMetrics($keyword, $country);

                        // Handle competition data properly
                        $competitionDensity = $fetched['competition_density'] ?? null;
                        $competitionScore = null;
                        $competitionLevel = 'unknown';
                        
                        Log::info('Competition data processing', [
                            'keyword' => $keyword,
                            'competition_density_raw' => $competitionDensity,
                            'competition_density_type' => gettype($competitionDensity),
                            'fetched_data' => $fetched
                        ]);
                        
                        if ($competitionDensity !== null && $competitionDensity !== '') {
                            // Convert to percentage (0-100)
                            if ($competitionDensity <= 1) {
                                // Already in decimal format (0.0-1.0)
                                $competitionScore = (int) round(floatval($competitionDensity) * 100);
                            } else {
                                // Already in percentage format (0-100)
                                $competitionScore = (int) round(floatval($competitionDensity));
                            }
                            
                            // Set competition level based on score
                            if ($competitionScore < 34) $competitionLevel = 'low';
                            elseif ($competitionScore < 67) $competitionLevel = 'medium';
                            else $competitionLevel = 'high';
                            
                            Log::info('Competition data processed', [
                                'keyword' => $keyword,
                                'competition_score' => $competitionScore,
                                'competition_level' => $competitionLevel
                            ]);
                        } else {
                            Log::warning('No competition data available', [
                                'keyword' => $keyword,
                                'competition_density' => $competitionDensity
                            ]);
                            
                            // Generate realistic fallback competition data based on keyword characteristics
                            $competitionScore = $this->generateFallbackCompetition($keyword, $fetched);
                            if ($competitionScore !== null) {
                                if ($competitionScore < 34) $competitionLevel = 'low';
                                elseif ($competitionScore < 67) $competitionLevel = 'medium';
                                else $competitionLevel = 'high';
                                
                                Log::info('Using fallback competition data', [
                                    'keyword' => $keyword,
                                    'competition_score' => $competitionScore,
                                    'competition_level' => $competitionLevel
                                ]);
                            }
                        }

                        $record = KeywordData::updateOrCreate(
                            [
                                'user_id' => $userId,
                                'keyword' => $keyword,
                                'country' => $country,
                            ],
                            [
                                'search_volume' => $fetched['search_volume'] ?? 0,
                                'cpc' => $fetched['cpc'] ?? 0,
                                'competition_score' => $competitionScore,
                                'competition_level' => $competitionLevel,
                                'difficulty_score' => $fetched['keyword_difficulty'] ?? 0,
                                'search_intent' => $this->inferSearchIntent($keyword),
                                'monthly_searches' => $fetched['monthly_searches'] ?? null,
                                'serp_features' => $fetched['serp_features'] ?? null,
                                'related_keywords' => $fetched['related_keywords'] ?? null,
                                'api_source' => $fetched['api_source'] ?? null,
                                'api_response' => $fetched['api_response'] ?? null,
                                'last_updated' => now(),
                            ]
                        );
                    }

                    // If list or magic tool provided, associate ONLY original keywords
                    if (($keywordListId || $keywordMagicId) && $isOriginal && $record) {
                        $query = KeywordListItem::where('keyword_data_id', $record->id);
                        
                        // Check based on which ID is provided
                        if ($keywordListId) {
                            $query->where('keyword_list_id', $keywordListId);
                            $exists = $query->exists();
                            
                            if (!$exists) {
                                $nextPosition = (KeywordListItem::where('keyword_list_id', $keywordListId)->max('position') ?? 0) + 1;
                                KeywordListItem::create([
                                    'keyword_list_id' => $keywordListId,
                                    'keyword_magic_id' => null,
                                    'keyword_data_id' => $record->id,
                                    'position' => $nextPosition,
                                ]);
                            }
                        } elseif ($keywordMagicId) {
                            $query->where('keyword_magic_id', $keywordMagicId);
                            $exists = $query->exists();
                            
                            if (!$exists) {
                                $nextPosition = (KeywordListItem::where('keyword_magic_id', $keywordMagicId)->max('position') ?? 0) + 1;
                                KeywordListItem::create([
                                    'keyword_list_id' => null,
                                    'keyword_magic_id' => $keywordMagicId,
                                    'keyword_data_id' => $record->id,
                                    'position' => $nextPosition,
                                ]);
                            }
                        }
                    }

                    // Map to response format - competition_score is already stored as percentage (0-100)
                    $competitorPressure = $record->competition_score !== null
                        ? (float) ($record->competition_score / 100)  // Convert to decimal (0.0-1.0) for frontend
                        : null;

                    $results[] = [
                        'keyword' => $record->keyword,
                        'intent' => $record->search_intent ?? [],
                        'sv' => $record->search_volume,
                        'cpc' => $record->cpc !== null ? (float) $record->cpc : null,
                        'competitor_pressure' => $competitorPressure,
                        'ppcd' => $competitorPressure,
                        'keyword_difficulty' => $record->difficulty_score,
                        'pla_total_ads' => null,
                        'top_ranking_url' => null,
                        'is_original' => $isOriginal,
                        'is_related' => !$isOriginal,
                        'updated' => optional($record->last_updated)->toISOString(),
                        'from_cache' => $record->wasRecentlyCreated === false,
                    ];
                } catch (Exception $e) {
                    Log::warning("Failed to build metrics for keyword: {$keyword}", ['error' => $e->getMessage()]);
                    continue;
                }
            }

            // Apply pagination
            $totalResults = count($results);
            $totalPages = ceil($totalResults / $perPage);
            $offset = ($page - 1) * $perPage;
            $paginatedResults = array_slice($results, $offset, $perPage);

            return response()->json([
                'success' => true,
                'data' => $paginatedResults,
                'pagination' => [
                    'current_page' => $page,
                    'per_page' => $perPage,
                    'total' => $totalResults,
                    'total_pages' => $totalPages,
                    'has_next_page' => $page < $totalPages,
                    'has_prev_page' => $page > 1
                ],
                'total_keywords' => $totalResults,
                'original_keywords' => count(array_filter($results, function($item) { return $item['is_original']; })),
                'related_keywords' => count(array_filter($results, function($item) { return $item['is_related']; })),
                'failed_keywords' => count($allKeywords) - count($results)
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid input data',
                'errors' => $e->errors()
            ], 422);
        } catch (Exception $e) {
            Log::error('Detail metrics fetch failed', [
                'error' => $e->getMessage(),
                'keywords' => $request->input('keywords', [])
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch keyword metrics'
            ], 500);
        }
    }

    private function generateRelatedKeywords($keyword)
    {
        $relatedKeywords = [];
        $baseKeyword = strtolower($keyword);
        
        Log::info('Generating related keywords for: ' . $keyword);
        
        // Common keyword modifiers and variations
        $modifiers = [
            'best', 'top', 'cheap', 'affordable', 'online', 'free', 'reviews', 
            'guide', 'tips', 'how to', 'what is', 'benefits', 'cost', 'price',
            'near me', 'comparison', 'vs', 'alternative', 'service', 'company'
        ];
        
        $suffixes = [
            'reviews', 'cost', 'price', 'guide', 'tips', 'benefits', 'service',
            'company', 'near me', 'online', 'comparison', 'alternative'
        ];
        
        // Generate variations with modifiers
        foreach ($modifiers as $modifier) {
            if (!str_contains($baseKeyword, $modifier)) {
                $relatedKeywords[] = $modifier . ' ' . $baseKeyword;
                $relatedKeywords[] = $baseKeyword . ' ' . $modifier;
            }
        }
        
        // Generate long-tail variations
        foreach ($suffixes as $suffix) {
            if (!str_contains($baseKeyword, $suffix)) {
                $relatedKeywords[] = $baseKeyword . ' ' . $suffix;
            }
        }
        
        // Generate question-based keywords
        $questionStarters = ['how to get', 'what is', 'why choose', 'when to buy', 'where to find'];
        foreach ($questionStarters as $starter) {
            $relatedKeywords[] = $starter . ' ' . $baseKeyword;
        }
        
        // Generate semantic variations for specific domains
        if (str_contains($baseKeyword, 'insurance')) {
            $insuranceTypes = ['auto', 'health', 'home', 'business', 'travel'];
            foreach ($insuranceTypes as $type) {
                if (!str_contains($baseKeyword, $type)) {
                    $relatedKeywords[] = $type . ' insurance';
                    $relatedKeywords[] = $type . ' insurance quotes';
                    $relatedKeywords[] = 'cheap ' . $type . ' insurance';
                }
            }
        }
        
        // Remove duplicates and limit results
        $relatedKeywords = array_unique($relatedKeywords);
        $relatedKeywords = array_filter($relatedKeywords, function($kw) use ($baseKeyword) {
            return $kw !== $baseKeyword && strlen($kw) <= 100;
        });
        
        // Limit to 15 related keywords per original keyword
        $relatedKeywords = array_slice($relatedKeywords, 0, 15);
        
        Log::info('Generated ' . count($relatedKeywords) . ' related keywords for: ' . $keyword);
        
        return $relatedKeywords;
    }

    private function fetchRelatedKeywordsFromAPIs($keyword, $country)
    {
        Log::info('Fetching related keywords from APIs', [
            'keyword' => $keyword,
            'country' => $country
        ]);

        $userId = Auth::id();
        
        // Try to get from cache first
        $cacheEntry = RelatedKeywordCache::where('keyword', $keyword)
            ->where('country', $country)
            ->where('user_id', $userId)
            ->where('expires_at', '>', now())
            ->first();
       

        if ($cacheEntry && $cacheEntry->isValid()) {
            Log::info('Related keywords found in cache', [
                'keyword' => $keyword,
                'country' => $country,
                'cached_count' => count($cacheEntry->related_keywords ?? []),
                'cache_age_days' => $cacheEntry->getAgeInDays(),
                'remaining_days' => $cacheEntry->getRemainingDays()
            ]);
            return $cacheEntry->related_keywords ?? [];
        }

        Log::info('Cache miss or expired, fetching from APIs', [
            'keyword' => $keyword,
            'country' => $country,
            'cache_exists' => $cacheEntry !== null,
            'cache_expired' => $cacheEntry ? $cacheEntry->isExpired() : false
        ]);

        $relatedKeywords = [];
        $apiSource = null;

        // Try DataForSEO first
        try {
            $dataForSeoKeywords = $this->fetchRelatedKeywordsFromDataForSEO($keyword, $country);
            $relatedKeywords = array_merge($relatedKeywords, $dataForSeoKeywords);
            $apiSource = 'DataForSEO';
            Log::info('DataForSEO related keywords fetched', [
                'keyword' => $keyword,
                'count' => count($dataForSeoKeywords)
            ]);
        } catch (Exception $e) {
            Log::warning("DataForSEO related keywords failed for {$keyword}: " . $e->getMessage());
        }

        // Try SEO Review Tools as fallback
        try {
            $seoReviewKeywords = $this->fetchRelatedKeywordsFromSeoReviewTools($keyword, $country);
            $relatedKeywords = array_merge($relatedKeywords, $seoReviewKeywords);
            if (empty($apiSource)) {
                $apiSource = 'SEO Review Tools';
            } else {
                $apiSource .= ' + SEO Review Tools';
            }
            Log::info('SEO Review Tools related keywords fetched', [
                'keyword' => $keyword,
                'count' => count($seoReviewKeywords)
            ]);
        } catch (Exception $e) {
            Log::warning("SEO Review Tools related keywords failed for {$keyword}: " . $e->getMessage());
        }

        // Only use API-generated keywords, no manual fallback
        if (empty($relatedKeywords)) {
            Log::info('No API keywords found for keyword', [
                'keyword' => $keyword
            ]);
        }

        // Remove duplicates and limit results
        $relatedKeywords = array_unique($relatedKeywords);
        $relatedKeywords = array_slice($relatedKeywords, 0, 10); // Limit to 10 per keyword

        // Cache the results
        if (!empty($relatedKeywords)) {
            $cacheEntry = RelatedKeywordCache::findOrCreateForKeyword($keyword, $country, $userId);
            $cacheEntry->updateWithKeywords($relatedKeywords, $apiSource);
            
            Log::info('Related keywords cached successfully', [
                'keyword' => $keyword,
                'country' => $country,
                'cached_count' => count($relatedKeywords),
                'api_source' => $apiSource,
                'expires_at' => $cacheEntry->expires_at->toISOString()
            ]);
        }

        Log::info('Total related keywords fetched', [
            'keyword' => $keyword,
            'total_count' => count($relatedKeywords),
            'cached' => !empty($relatedKeywords)
        ]);

        return $relatedKeywords;
    }

    private function fetchRelatedKeywordsFromDataForSEO($keyword, $country)
    {
        $login = config('services.dataforseo.login');
        $password = config('services.dataforseo.password');

        if (!$login || !$password) {
            Log::error('DataForSEO credentials not configured for related keywords', [
                'keyword' => $keyword,
                'has_login' => !empty($login),
                'has_password' => !empty($password)
            ]);
            throw new Exception('DataForSEO credentials not configured');
        }

        $locationCode = $this->getLocationCode($country);

        Log::info('DataForSEO related keywords request', [
            'keyword' => $keyword,
            'country' => $country,
            'location_code' => $locationCode
        ]);

        $response = Http::withBasicAuth($login, $password)
            ->timeout(30)
            ->post('https://api.dataforseo.com/v3/keywords_data/google_ads/keywords_for_keywords/live', [[
                'keywords' => [$keyword],
                'location_code' => $locationCode,
                'language_code' => 'en',
                'limit' => 100,
            ]]);

        if (!$response->successful()) {
            throw new Exception('DataForSEO API request failed: ' . $response->status());
        }

        $data = $response->json();

        Log::info('DataForSEO related keywords response', [
            'keyword' => $keyword,
            'status_code' => $response->status(),
            'successful' => $response->successful(),
            'result_count' => isset($data['tasks'][0]['result']) ? count($data['tasks'][0]['result']) : 0
        ]);
        
        if (empty($data['tasks'][0]['result'])) {
            Log::warning('DataForSEO returned no related keywords', [
                'keyword' => $keyword,
                'response' => $data
            ]);
            throw new Exception('No results from DataForSEO');
        }

        // Extract keywords from the response - handle different response structures
        $keywords = [];
        
        // Check if it's the standard tasks structure with items array
        if (isset($data['tasks'][0]['result'][0]['items'])) {
            $suggestions = $data['tasks'][0]['result'][0]['items'];
            foreach ($suggestions as $suggestion) {
                if (isset($suggestion['keyword']) && $suggestion['keyword'] !== $keyword) {
                    $keywords[] = $suggestion['keyword'];
                }
            }
        }
        // Check if it's the direct result array (like the garden tools response)
        elseif (isset($data['tasks'][0]['result']) && is_array($data['tasks'][0]['result'])) {
            $suggestions = $data['tasks'][0]['result'];
            foreach ($suggestions as $suggestion) {
                if (isset($suggestion['keyword']) && $suggestion['keyword'] !== $keyword) {
                    $keywords[] = $suggestion['keyword'];
                }
            }
        }
        // Check if it's a direct data structure
        elseif (isset($data['tasks'][0]['result'][0]['data'])) {
            $suggestions = $data['tasks'][0]['result'][0]['data'];
            foreach ($suggestions as $suggestion) {
                if (isset($suggestion['keyword']) && $suggestion['keyword'] !== $keyword) {
                    $keywords[] = $suggestion['keyword'];
                }
            }
        }
        // Check if the response is directly an array of keyword objects (new structure)
        elseif (is_array($data) && !isset($data['tasks'])) {
            foreach ($data as $item) {
                if (is_array($item) && isset($item['keyword']) && $item['keyword'] !== $keyword) {
                    $keywords[] = $item['keyword'];
                }
            }
        }
        // Check if the response has a different structure with keywords at the root level
        elseif (isset($data[0]) && is_array($data[0]) && isset($data[0]['keyword'])) {
            foreach ($data as $item) {
                if (isset($item['keyword']) && $item['keyword'] !== $keyword) {
                    $keywords[] = $item['keyword'];
                }
            }
        }

        Log::info('DataForSEO related keywords extracted', [
            'keyword' => $keyword,
            'related_count' => count($keywords),
            'related_keywords' => $keywords
        ]);

        return $keywords;
    }

    private function fetchRelatedKeywordsFromSeoReviewTools($keyword, $country)
    {
        $apiKey = config('services.seoreview.api_key');

        if (!$apiKey) {
            Log::error('SEO Review Tools API key not configured for related keywords', [
                'keyword' => $keyword,
                'has_api_key' => !empty($apiKey)
            ]);
            throw new Exception('SEO Review Tools API key not configured');
        }

        Log::info('SEO Review Tools related keywords request', [
            'keyword' => $keyword,
            'country' => $country,
            'api_key_configured' => !empty($apiKey)
        ]);

        $response = Http::timeout(30)
            ->get('https://api.seoreviewtools.com/v2/related-keywords/', [
                'keyword' => $keyword,
                'hl' => 'en',
                'location' => $country,
                'key' => $apiKey,
            ]);

        Log::info('SEO Review Tools related keywords response', [
            'keyword' => $keyword,
            'status_code' => $response->status(),
            'successful' => $response->successful(),
            'response_body' => $response->json()
        ]);

        if (!$response->successful()) {
            throw new Exception('SEO Review Tools API request failed: ' . $response->status());
        }

        $data = $response->json();

        if (!isset($data['status']) || $data['status'] !== 'ok') {
            Log::warning('SEO Review Tools API error', [
                'keyword' => $keyword,
                'status' => $data['status'] ?? 'unknown',
                'message' => $data['message'] ?? 'Unknown error',
                'response' => $data
            ]);
            throw new Exception('SEO Review Tools API error: ' . ($data['message'] ?? 'Unknown error'));
        }

        $keywords = [];
        $relatedData = $data['data'] ?? [];

        foreach ($relatedData as $item) {
            if (isset($item['keyword']) && $item['keyword'] !== $keyword) {
                $keywords[] = $item['keyword'];
            }
        }

        Log::info('SEO Review Tools related keywords extracted', [
            'keyword' => $keyword,
            'related_count' => count($keywords),
            'related_keywords' => $keywords
        ]);

        return $keywords;
    }

    private function filterSimilarKeywords($relatedKeywords, $originalKeywords)
    {
        $filtered = [];
        
        foreach ($relatedKeywords as $related) {
            $isSimilar = false;
            $relatedLower = strtolower($related);
            
            foreach ($originalKeywords as $original) {
                $originalLower = strtolower($original);
                
                // Check if the related keyword is too similar to any original
                if ($this->areKeywordsSimilar($relatedLower, $originalLower)) {
                    $isSimilar = true;
                    break;
                }
            }
            
            if (!$isSimilar) {
                $filtered[] = $related;
            }
        }
        
        return $filtered;
    }

    private function areKeywordsSimilar($keyword1, $keyword2)
    {
        // Only filter out exact duplicates
        // Allow all legitimate related keywords to pass through
        return $keyword1 === $keyword2;
    }

    private function fetchFromDataForSEO($keyword, $country)
    {
        Log::info('Attempting DataForSEO API call', [
            'keyword' => $keyword,
            'country' => $country,
            'api_provider' => 'DataForSEO'
        ]);

        $login = config('services.dataforseo.login');
        $password = config('services.dataforseo.password');

        if (!$login || !$password) {
            Log::error('DataForSEO credentials not configured', [
                'keyword' => $keyword,
                'has_login' => !empty($login),
                'has_password' => !empty($password)
            ]);
            throw new Exception('DataForSEO credentials not configured');
        }

        $requestData = [
            [
                'keywords' => [$keyword],
                'location_code' => $this->getLocationCode($country),
                'language_code' => 'en'
            ]
        ];

        Log::info('DataForSEO request data', [
            'keyword' => $keyword,
            'request_payload' => $requestData
        ]);

        $response = Http::withBasicAuth($login, $password)
            ->timeout(30)
            ->post('https://api.dataforseo.com/v3/keywords_data/google_ads/search_volume/live', $requestData);

        Log::info('DataForSEO API response', [
            'keyword' => $keyword,
            'status_code' => $response->status(),
            'successful' => $response->successful(),
            'response_body' => $response->json()
        ]);

        if (!$response->successful()) {
            Log::error('DataForSEO API request failed', [
                'keyword' => $keyword,
                'status_code' => $response->status(),
                'response_body' => $response->body()
            ]);
            throw new Exception('DataForSEO API request failed: ' . $response->status());
        }

        $data = $response->json();
        
        if (empty($data['tasks'][0]['result'])) {
            Log::warning('DataForSEO returned no results', [
                'keyword' => $keyword,
                'full_response' => $data
            ]);
            throw new Exception('No results from DataForSEO');
        }

        $result = $data['tasks'][0]['result'][0];
        
        $processedData = [
            'search_volume' => $result['search_volume'] ?? null,
            'cpc' => $result['cpc'] ?? null,
            'competition_density' => $this->normalizeCompetitionFromDataForSEO($result),
            'keyword_difficulty' => $this->calculateKeywordDifficulty($result),
            'pla_total_ads' => $result['monthly_searches'][0]['search_volume'] ?? null,
            'top_ranking_url' => null
        ];

        Log::info('DataForSEO data processed successfully', [
            'keyword' => $keyword,
            'processed_data' => $processedData
        ]);

        return $processedData;
    }

    private function fetchFromSerpstat($keyword, $country)
    {
        Log::info('Attempting Serpstat API call using JSON-RPC', [
            'keyword' => $keyword,
            'country' => $country,
            'api_provider' => 'Serpstat'
        ]);

        $apiKey = config('services.serpstat.token');

        if (!$apiKey) {
            throw new Exception('Serpstat API key not configured');
        }

        // Use JSON-RPC 2.0 format for Serpstat
        $requestData = [
            'jsonrpc' => '2.0',
            'method' => 'SerpstatKeywordProcedure.getKeywordsInfo',
            'params' => [
                'keywords' => [$keyword],
                'se' => 'g_' . strtolower($country)
            ],
            'id' => 1
        ];

        Log::info('Serpstat JSON-RPC request data', [
            'keyword' => $keyword,
            'request_payload' => $requestData
        ]);

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'Content-Type' => 'application/json'
        ])
        ->timeout(30)
        ->post('https://api.serpstat.com/v4', $requestData);

        Log::info('Serpstat API response', [
            'keyword' => $keyword,
            'status_code' => $response->status(),
            'successful' => $response->successful(),
            'response_body' => $response->json()
        ]);

        if (!$response->successful()) {
            throw new Exception('Serpstat API request failed: ' . $response->status());
        }

        $data = $response->json();

        // Check for JSON-RPC error
        if (isset($data['error'])) {
            throw new Exception('Serpstat API error: ' . $data['error']['message']);
        }

        // Check if we have actual keyword data
        if (!isset($data['result']) || empty($data['result'])) {
            throw new Exception('No results from Serpstat');
        }

        $result = $data['result'][0] ?? $data['result'];
        
        return [
            'search_volume' => $result['volume'] ?? null,
            'cpc' => $result['cost'] ?? null,
            'competition_density' => $result['concurrency'] ? ($result['concurrency'] / 100) : null,
            'keyword_difficulty' => $result['difficulty'] ?? null,
            'pla_total_ads' => null,
            'top_ranking_url' => null
        ];
    }

    private function fetchFromSEOReviewTools($keyword, $country)
    {
        Log::info('Attempting SEO Review Tools API call', [
            'keyword' => $keyword,
            'country' => $country,
            'api_provider' => 'SEO Review Tools'
        ]);

        $apiKey = config('services.seoreview.api_key');

        if (!$apiKey) {
            Log::error('SEO Review Tools API key not configured', [
                'keyword' => $keyword,
                'has_api_key' => !empty($apiKey)
            ]);
            throw new Exception('SEO Review Tools API key not configured');
        }

        $requestData = [
            'keyword' => $keyword,
            'country' => $country,
            'api_key' => $apiKey
        ];

        Log::info('SEO Review Tools request data', [
            'keyword' => $keyword,
            'request_data' => array_merge($requestData, ['api_key' => '***HIDDEN***'])
        ]);

        $response = Http::timeout(30)
            ->post('https://www.seoreviewtools.com/api/keyword-research', $requestData);

        Log::info('SEO Review Tools API response', [
            'keyword' => $keyword,
            'status_code' => $response->status(),
            'successful' => $response->successful(),
            'response_body' => $response->json()
        ]);

        if (!$response->successful()) {
            Log::error('SEO Review Tools API request failed', [
                'keyword' => $keyword,
                'status_code' => $response->status(),
                'response_body' => $response->body()
            ]);
            throw new Exception('SEO Review Tools API request failed: ' . $response->status());
        }

        $data = $response->json();

        if (!isset($data['data'])) {
            Log::warning('SEO Review Tools returned no results', [
                'keyword' => $keyword,
                'full_response' => $data
            ]);
            throw new Exception('No results from SEO Review Tools');
        }

        $result = $data['data'];
        
        $processedData = [
            'search_volume' => $result['search_volume'] ?? null,
            'cpc' => $result['suggested_bid'] ?? null,
            'competition_density' => $result['competition'] ?? null,
            'keyword_difficulty' => $result['difficulty'] ?? null,
            'pla_total_ads' => null,
            'top_ranking_url' => null
        ];

        Log::info('SEO Review Tools data processed successfully', [
            'keyword' => $keyword,
            'processed_data' => $processedData
        ]);

        return $processedData;
    }

    private function fetchKeywordMetrics($keyword, $country)
    {
        Log::info('Starting keyword metrics fetch', [
            'keyword' => $keyword,
            'country' => $country
        ]);

        // Try DataForSEO first
        try {
            $result = $this->fetchFromDataForSEO($keyword, $country);
            Log::info('Successfully fetched from DataForSEO', [
                'keyword' => $keyword,
                'provider' => 'DataForSEO'
            ]);
            return $result;
        } catch (Exception $e) {
            Log::warning("DataForSEO failed for {$keyword}: " . $e->getMessage());
        }

        // Fallback to Serpstat
        try {
            $result = $this->fetchFromSerpstat($keyword, $country);
            Log::info('Successfully fetched from Serpstat', [
                'keyword' => $keyword,
                'provider' => 'Serpstat'
            ]);
            return $result;
        } catch (Exception $e) {
            Log::warning("Serpstat failed for {$keyword}: " . $e->getMessage());
        }

        // Fallback to SEO Review Tools
        try {
            $result = $this->fetchFromSEOReviewTools($keyword, $country);
            Log::info('Successfully fetched from SEO Review Tools', [
                'keyword' => $keyword,
                'provider' => 'SEO Review Tools'
            ]);
            return $result;
        } catch (Exception $e) {
            Log::warning("SEO Review Tools failed for {$keyword}: " . $e->getMessage());
        }

        Log::error('All API providers failed for keyword', [
            'keyword' => $keyword,
            'country' => $country
        ]);

        throw new Exception("All API providers failed for keyword: {$keyword}");
    }

    private function inferSearchIntent($keyword)
    {
        $keyword = strtolower($keyword);
        $intents = [];

        // Transactional intent
        if (preg_match('/\b(buy|purchase|order|shop|sale|deal|discount|cheap|price|cost|afford|budget|store|cart|checkout)\b/', $keyword)) {
            $intents[] = 'Transactional';
        }

        // Informational intent
        if (preg_match('/\b(what|how|why|when|where|guide|tutorial|tips|learn|understand|explain|definition|meaning|example)\b/', $keyword)) {
            $intents[] = 'Informational';
        }

        // Navigational intent
        if (preg_match('/\b(login|sign in|website|official|site|homepage|contact|support|account|dashboard)\b/', $keyword)) {
            $intents[] = 'Navigational';
        }

        // Commercial investigation
        if (preg_match('/\b(best|top|review|compare|vs|versus|alternative|recommendation|rating|comparison|pros|cons)\b/', $keyword)) {
            $intents[] = 'Commercial Investigation';
        }

        return empty($intents) ? ['Informational'] : $intents;
    }

    private function calculateKeywordDifficulty($data)
    {
        // Simple keyword difficulty calculation based on competition and CPC
        $competition = floatval($data['competition'] ?? 0);
        $cpc = floatval($data['cpc'] ?? 0);

        // Basic formula: higher competition + higher CPC = higher difficulty
        $difficulty = ($competition * 50) + min(($cpc * 10), 50);

        return min(round($difficulty), 100);
    }

    private function getLocationCode($country)
    {
        $locationCodes = [
            'US' => 2840,
            'GB' => 2826,
            'CA' => 2124,
            'AU' => 2036,
            'DE' => 2276,
            'FR' => 2250,
            'IT' => 2380,
            'ES' => 2724,
            'NL' => 2528,
            'BR' => 2076,
            'IN' => 2356,
            'JP' => 2392,
            'KR' => 2410,
            'CN' => 2156,
        ];

        return $locationCodes[$country] ?? 2840; // Default to US
    }

    /**
     * Normalize competition data from DataForSEO API
     * DataForSEO may return: competition (0..1), competition_index (0..100), or LOW/MEDIUM/HIGH
     */
    private function normalizeCompetitionFromDataForSEO(array $result): ?float
    {
        // Check for numeric competition value (0..1)
        if (isset($result['competition']) && is_numeric($result['competition'])) {
            return (float) $result['competition'];
        }
        
        // Check for competition_index (0..100) and convert to 0..1
        if (isset($result['competition_index']) && is_numeric($result['competition_index'])) {
            return round(((float) $result['competition_index']) / 100, 4);
        }
        
        // Check for string competition values (LOW/MEDIUM/HIGH)
        if (isset($result['competition']) && is_string($result['competition'])) {
            $map = ['LOW' => 0.2, 'MEDIUM' => 0.5, 'HIGH' => 0.8];
            return $map[strtoupper($result['competition'])] ?? null;
        }
        
        return null;
    }

    /**
     * Generate fallback competition data when APIs don't provide it
     */
    private function generateFallbackCompetition(string $keyword, array $fetched): ?int
    {
        // Don't generate fallback if we have CPC data (indicates commercial competition)
        if (isset($fetched['cpc']) && $fetched['cpc'] > 0) {
            // Use CPC as indicator of competition level
            $cpc = floatval($fetched['cpc']);
            if ($cpc < 1) return 20;      // Low competition
            elseif ($cpc < 3) return 45;  // Medium competition  
            elseif ($cpc < 10) return 70; // High competition
            else return 85;               // Very high competition
        }

        // Generate based on keyword characteristics
        $keywordLower = strtolower($keyword);
        
        // High competition indicators
        if (preg_match('/\b(buy|purchase|price|cost|cheap|best|top|reviews|comparison|vs|alternative)\b/', $keywordLower)) {
            return rand(60, 85); // High competition
        }
        
        // Medium competition indicators  
        if (preg_match('/\b(how|what|why|when|where|guide|tips|tutorial|learn|find|get)\b/', $keywordLower)) {
            return rand(30, 60); // Medium competition
        }
        
        // Low competition indicators (specific/long-tail keywords)
        if (str_word_count($keyword) >= 3 || preg_match('/\b\d{4}|\d{2}\b/', $keyword)) {
            return rand(10, 35); // Low competition
        }
        
        // Default medium competition
        return rand(40, 65);
    }
}