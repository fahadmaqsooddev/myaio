<?php

namespace App\Services;

use App\Models\HumanEffortAnalysis;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class HumanEffortService
{
    protected $openaiService;

    public function __construct(OpenAiService $openaiService)
    {
        $this->openaiService = $openaiService;
    }

    public function getHumanEffortAnalysis($userId, $contentQualityAnalysisId, $url, $keyword)
    {
        // 1) Cached?
        $existing = HumanEffortAnalysis::forUser($userId)
            ->where('content_quality_analysis_id', $contentQualityAnalysisId)
            ->first();

        if ($existing) {
            Log::info('Returning cached human effort analysis', [
                'user_id' => $userId,
                'analysis_id' => $contentQualityAnalysisId
            ]);
            return $this->formatResponse($existing);
        }

        // 2) New analysis
        Log::info('Performing new human effort analysis', [
            'user_id' => $userId,
            'url'     => $url,
            'keyword' => $keyword
        ]);

        $htmlContent = $this->fetchArticleHTML($url);
        if (!$htmlContent) {
            throw new \Exception('Failed to fetch article content from URL');
        }

        $analysisResult = $this->analyzeContentStructure($htmlContent, $url, $keyword);

        // 3) Persist
        $humanEffortAnalysis = HumanEffortAnalysis::create([
            'user_id'                   => $userId,
            'content_quality_analysis_id' => $contentQualityAnalysisId,
            'url'                       => $url,
            'keyword'                   => $keyword,

            'lists_count'               => $analysisResult['lists']['count'],
            'lists_data'                => $analysisResult['lists']['data'],

            'tables_count'              => $analysisResult['tables']['count'],
            'tables_data'               => $analysisResult['tables']['data'],

            'images_count'              => $analysisResult['images']['count'],
            'images_data'               => $analysisResult['images']['data'],

            'videos_count'              => $analysisResult['videos']['count'],
            'videos_data'               => $analysisResult['videos']['data'],

            'unique_schemas_count'      => $analysisResult['unique_schemas']['count'],
            'unique_schemas_data'       => $analysisResult['unique_schemas']['data'],

            'raw_analysis_result'       => $analysisResult,
        ]);

        return $this->formatResponse($humanEffortAnalysis);
    }

    protected function fetchArticleHTML($url)
    {
        try {
            $response = Http::withHeaders([
                'User-Agent'      => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125 Safari/537.36',
                'Accept'          => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                'Accept-Language' => 'en-US,en;q=0.9',
            ])
                ->timeout(45)
                ->retry(2, 700)
                ->get($url);

            if (!$response->successful()) {
                return null;
            }

            return $response->body();
        } catch (\Exception $e) {
            Log::error('Error fetching article HTML for human effort analysis', [
                'url'   => $url,
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }

    protected function analyzeContentStructure($html, $url, $keyword)
    {
        $domAnalysis = $this->parseHTMLStructure($html, $url);

        // Placeholder for future weighting
        $aiAnalysis = $this->analyzeWithOpenAI($html, $keyword);
        unset($aiAnalysis);

        return [
            'lists' => [
                'count' => $domAnalysis['lists']['count'],
                'data'  => $domAnalysis['lists']['data'],
            ],
            'tables' => [
                'count' => $domAnalysis['tables']['count'],
                'data'  => $domAnalysis['tables']['data'],
            ],
            'images' => [
                'count' => $domAnalysis['images']['count'],
                'data'  => $domAnalysis['images']['data'],
            ],
            'videos' => [
                'count' => $domAnalysis['videos']['count'],
                'data'  => $domAnalysis['videos']['data'],
            ],
            'unique_schemas' => [
                'count' => $domAnalysis['schemas']['count'],
                'data'  => $domAnalysis['schemas']['data'],
            ],
        ];
    }

    protected function parseHTMLStructure($html, $url)
    {
        libxml_use_internal_errors(true);
        $dom = new \DOMDocument();
        @$dom->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));
        $xpath = new \DOMXPath($dom);

        $result = [
            'lists'   => ['count' => 0, 'data' => []],
            'tables'  => ['count' => 0, 'data' => []],
            'images'  => ['count' => 0, 'data' => []],
            'videos'  => ['count' => 0, 'data' => []],
            'schemas' => ['count' => 0, 'data' => []],
        ];

        // Lists
        $lists = $xpath->query('//ul | //ol');
        $result['lists']['count'] = $lists->length;
        foreach ($lists as $index => $list) {
            if ($index >= 50) break;
            $items = $xpath->query('.//li', $list);
            $listItems = [];
            foreach ($items as $itemIndex => $item) {
                if ($itemIndex >= 10) break;
                $listItems[] = trim($item->textContent);
            }
            $result['lists']['data'][] = [
                'type'        => $list->nodeName,
                'items_count' => $items->length,
                'items'       => $listItems,
            ];
        }

        // Tables
        $tables = $xpath->query('//table');
        $result['tables']['count'] = $tables->length;
        foreach ($tables as $index => $table) {
            if ($index >= 20) break;
            $rows        = $xpath->query('.//tr', $table);
            $captionNode = $xpath->query('.//caption', $table)->item(0);
            $caption     = $captionNode ? trim($captionNode->textContent) : '';
            $result['tables']['data'][] = [
                'rows'       => $rows->length,
                'has_header' => $xpath->query('.//th', $table)->length > 0,
                'caption'    => $caption,
            ];
        }

        // Images
        $images = $xpath->query('//img');
        $result['images']['count'] = $images->length;
        foreach ($images as $index => $img) {
            if ($index >= 100) break;
            $src = $img->getAttribute('src');
            $alt = $img->getAttribute('alt');
            if ($src && !filter_var($src, FILTER_VALIDATE_URL)) {
                $src = $this->makeAbsoluteUrl($src, $url);
            }
            $result['images']['data'][] = [
                'src'     => $src,
                'alt'     => $alt,
                'has_alt' => $alt !== '',
            ];
        }

        // Videos
        $videos = $xpath->query('//video | //iframe[contains(@src, "youtube") or contains(@src, "vimeo") or contains(@src, "dailymotion")]');
        $result['videos']['count'] = $videos->length;
        foreach ($videos as $index => $video) {
            if ($index >= 50) break;
            if ($video->nodeName === 'video') {
                $result['videos']['data'][] = [
                    'type'         => 'video',
                    'src'          => $video->getAttribute('src'),
                    'has_controls' => $video->hasAttribute('controls'),
                ];
            } else {
                $src = $video->getAttribute('src');
                $result['videos']['data'][] = [
                    'type'     => 'iframe',
                    'src'      => $src,
                    'platform' => $this->detectVideoPlatform($src),
                ];
            }
        }

        // Schema.org JSON-LD (robust)
        $schemas   = $xpath->query('//script[@type="application/ld+json"]');
        $schemaData = [];

        foreach ($schemas as $index => $schema) {
            $jsonText = trim($schema->textContent);
            $jsonData = json_decode($jsonText, true);
            if (!$jsonData) {
                // try unescaped
                $jsonTextAlt = html_entity_decode($jsonText, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                $jsonData    = json_decode($jsonTextAlt, true);
            }
            if (!$jsonData) continue;

            // JSON-LD can be an object, an array of objects, or an object with @graph
            $nodes = [];
            if (isset($jsonData['@graph']) && is_array($jsonData['@graph'])) {
                $nodes = $jsonData['@graph'];
            } elseif (is_array($jsonData) && array_keys($jsonData) === range(0, count($jsonData) - 1)) {
                $nodes = $jsonData; // array of nodes
            } else {
                $nodes = [$jsonData];
            }

            foreach ($nodes as $nIdx => $node) {
                if (!is_array($node)) continue;

                $summary = $this->extractSchemaSummary($node, $jsonData);

                $schemaData[] = [
                    'raw_json'       => $node,
                    'type'           => $summary['type'],
                    'context'        => $summary['context'],
                    'properties'     => $summary['properties'],
                    'description'    => $this->getSchemaDescription($node),
                    'schema_index'   => ($index + 1) . ($nIdx ? "-$nIdx" : ""),
                    'formatted_text' => $this->formatSchemaForDisplay($node),
                ];
            }
        }

        $result['schemas']['count'] = count($schemaData);
        $result['schemas']['data']  = $schemaData;

        libxml_clear_errors();
        return $result;
    }

    /**
     * Build a concise summary for a JSON-LD node.
     */
    protected function extractSchemaSummary(array $node, array $outerDoc = []): array
    {
        // @type could be string or array
        $type = $node['@type'] ?? null;
        if (is_array($type)) {
            $typeOut = array_values(array_unique(array_map('strval', $type)));
        } elseif (is_string($type)) {
            $typeOut = $type;
        } else {
            $typeOut = 'Unknown';
        }

        // @context may be on node or only on outer doc
        $context = $node['@context'] ?? ($outerDoc['@context'] ?? '');
        $contextOut = is_string($context) ? $context : json_encode($context);

        // Collect top-level property keys (exclude reserved)
        $reserved = ['@context', '@type', '@id', '@graph'];
        $props = [];
        foreach ($node as $k => $v) {
            if (in_array($k, $reserved, true)) continue;
            $props[] = $k;
        }
        sort($props);

        return [
            'type'       => $typeOut,
            'context'    => $contextOut,
            'properties' => $props,
        ];
    }

    protected function formatSchemaForDisplay($jsonData, $level = 0)
    {
        $formatted = [];
        $indent = str_repeat('  ', $level);

        if (is_array($jsonData)) {
            foreach ($jsonData as $key => $value) {
                if (is_array($value)) {
                    $formatted[] = $indent . (is_numeric($key) ? $key : $key);
                    $formatted = array_merge($formatted, $this->formatSchemaForDisplay($value, $level + 1));
                } else {
                    $formatted[] = $indent . (is_numeric($key) ? $key : $key);
                    $formatted[] = $indent . (is_scalar($value) ? $value : json_encode($value));
                }
            }
        }

        return $formatted;
    }

    protected function makeAbsoluteUrl($relativeUrl, $baseUrl)
    {
        if ($relativeUrl === '' || $relativeUrl === null) {
            return '';
        }

        $base = parse_url($baseUrl);
        if (!$base) {
            return $relativeUrl;
        }

        $scheme = $base['scheme'] ?? 'https';
        $host   = $base['host'] ?? '';

        if (strpos($relativeUrl, '//') === 0) {
            return $scheme . ':' . $relativeUrl;
        }

        if (strpos($relativeUrl, '/') === 0) {
            return $scheme . '://' . $host . $relativeUrl;
        }

        return $scheme . '://' . $host . '/' . ltrim($relativeUrl, '/');
    }

    protected function detectVideoPlatform($src)
    {
        if (strpos($src, 'youtube') !== false) return 'YouTube';
        if (strpos($src, 'vimeo') !== false) return 'Vimeo';
        if (strpos($src, 'dailymotion') !== false) return 'Dailymotion';
        return 'Other';
    }

    protected function analyzeWithOpenAI($html, $keyword)
    {
        // Placeholder for future AI-assisted weighting
        return [
            'content_quality_score'  => 75,
            'human_touch_indicators' => [],
        ];
    }

    protected function formatResponse($humanEffortAnalysis)
    {
        return [
            'lists' => [
                'count' => (int) $humanEffortAnalysis->lists_count,
                'data'  => $humanEffortAnalysis->lists_data ?? [],
            ],
            'tables' => [
                'count' => (int) $humanEffortAnalysis->tables_count,
                'data'  => $humanEffortAnalysis->tables_data ?? [],
            ],
            'images' => [
                'count' => (int) $humanEffortAnalysis->images_count,
                'data'  => $humanEffortAnalysis->images_data ?? [],
            ],
            'videos' => [
                'count' => (int) $humanEffortAnalysis->videos_count,
                'data'  => $humanEffortAnalysis->videos_data ?? [],
            ],
            'unique_schemas' => [
                'count' => (int) $humanEffortAnalysis->unique_schemas_count,
                'data'  => $humanEffortAnalysis->unique_schemas_data ?? [],
            ],
            'score' => $this->calculateHumanEffortScore($humanEffortAnalysis),
        ];
    }

    protected function calculateHumanEffortScore($analysis)
    {
        // Only calculate score if we have real data
        if ($analysis->lists_count === 0 && 
            $analysis->tables_count === 0 && 
            $analysis->images_count === 0 && 
            $analysis->videos_count === 0 && 
            $analysis->unique_schemas_count === 0) {
            return null; // No fallback data
        }
        
        $score = 0; // Start from 0, not 50

        $score += min(((int) $analysis->lists_count) * 2, 20);     // Lists
        $score += min(((int) $analysis->tables_count) * 3, 15);    // Tables
        $score += min(((int) $analysis->images_count) * 0.5, 15);  // Images
        $score += min(((int) $analysis->videos_count) * 4, 15);    // Videos
        $score += min(((int) $analysis->unique_schemas_count) * 5, 20); // Schemas

        return max(0, min(100, (int) round($score)));
    }

    protected function getSchemaDescription($schemaData)
    {
        $description = [];

        if (isset($schemaData['name'])) {
            $description[] = 'Name: ' . (is_string($schemaData['name']) ? $schemaData['name'] : 'Complex');
        }

        if (isset($schemaData['headline'])) {
            $description[] = 'Headline: ' . (is_string($schemaData['headline']) ? $schemaData['headline'] : 'Complex');
        }

        if (isset($schemaData['url'])) {
            $description[] = 'URL: ' . (is_string($schemaData['url']) ? $schemaData['url'] : 'Complex');
        }

        if (isset($schemaData['datePublished'])) {
            $description[] = 'Published: ' . (is_string($schemaData['datePublished']) ? $schemaData['datePublished'] : 'Complex');
        }

        if (isset($schemaData['author'])) {
            if (is_array($schemaData['author']) && isset($schemaData['author']['name'])) {
                $description[] = 'Author: ' . $schemaData['author']['name'];
            } elseif (is_string($schemaData['author'])) {
                $description[] = 'Author: ' . $schemaData['author'];
            }
        }

        return implode(' | ', array_slice($description, 0, 3));
    }
}
