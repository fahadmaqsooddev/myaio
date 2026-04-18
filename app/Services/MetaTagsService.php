<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Helpers\HtmlParser;
use App\Helpers\PageStructureAnalyzer;
use App\Models\PageMetaTag;
use App\Models\PageImage;
use App\Models\PageExternalLink;
use App\Models\PageInternalLink;
use App\Models\PageJavascript;
use App\Models\PageSocialLink;
use App\Models\PageIframe;
use App\Models\PageVideo;
use App\Models\PageSchema;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Models\PageHeader;


class MetaTagsService
{
    /**
     * Fetch meta tags + images + links + js + social + iframes + videos + schema
     *  - First from DB if fresh (<= 7 days)
     *  - Else call API, refresh, and return
     */
    public function getOrFetchMetaTags(int $auditId, string $url, string $keywords): array
    {
        $result = [];

        // Fetch existing
        $existingMeta       = PageMetaTag::where('audit_id', $auditId)->first();
        $existingImages     = PageImage::where('audit_id', $auditId)->get();
        $existingExternal   = PageExternalLink::where('audit_id', $auditId)->get();
        $existingInternal   = PageInternalLink::where('audit_id', $auditId)->get();
        $existingJs         = PageJavascript::where('audit_id', $auditId)->get();
        $existingSocial     = PageSocialLink::where('audit_id', $auditId)->get();
        $existingIframes    = PageIframe::where('audit_id', $auditId)->get();
        $existingVideos     = PageVideo::where('audit_id', $auditId)->get();
        $existingSchemas    = PageSchema::where('audit_id', $auditId)->get();
        $existingHeaders    = PageHeader::where('audit_id', $auditId)->first(); // 🆕 Fetch headers

        // Freshness check (7 days)
        $isFresh = $existingMeta && Carbon::parse($existingMeta->updated_at)->greaterThanOrEqualTo(now()->subDays(7));

        if ($isFresh) {
            $result['meta']            = $existingMeta;
            $result['headers']         = $existingHeaders; // 🆕 Include headers
            $result['images']          = $existingImages;
            $result['external_links']  = $existingExternal;
            $result['internal_links']  = $existingInternal;
            $result['javascript']      = $existingJs;
            $result['socialLinks']     = $existingSocial;
            $result['iframes']         = $existingIframes;
            $result['videos']          = $existingVideos;
            $result['schemas']         = $existingSchemas;
            

            return $result; // ✅ serve cached
        }

        // ❌ If missing OR stale → fetch fresh
        $apiData = $this->analyzePage($url, $keywords);

        Log::info("API Data", [$apiData]);

        // ✅ MetaTag → update in place (not delete)
        $result['meta'] = $this->storeMetaTags($auditId, $url, $apiData);
        $result['headers'] = $this->storeHeaders($auditId, $apiData['raw'] ?? []);
        // ✅ Replace others fresh
        $result['images']         = $this->storeImages($auditId, $apiData['images'] ?? []);
        $result['external_links'] = $this->storeExternalLinks($auditId, $apiData['external_links'] ?? []);
        $result['internal_links'] = $this->storeInternalLinks($auditId, $apiData['internal_links'] ?? []);
        $result['javascript']     = $this->storeJavascript($auditId, $apiData['javascript'] ?? []);
        $result['socialLinks']    = $this->storeSocialLinks($auditId, $apiData['social'] ?? []);
        $result['iframes']        = $this->storeIframes($auditId, $apiData['iframes'] ?? []);
        $result['videos']         = $this->storeVideos($auditId, $apiData['videos'] ?? []);
        $result['schemas']        = $this->storeSchemas($auditId, $apiData['schemas'] ?? []);
        $result['page_structure'] = $apiData['page_structure'] ?? [];
        return $result;
    }

    public function analyzePage(string $url, string $keywords): array
    {
        $apiKey = env('SEOREVIEWTOOL_API_KEY');
        $apiUrl = "https://api.seoreviewtools.com/seo-content-analysis-4-1/";

        $keywordArray = array_map('trim', explode(',', $keywords));
        $mainKeyword  = $keywordArray[0] ?? '';
        $relatedKeywords = array_slice($keywordArray, 1);

        // External API call
        $apiParams = [
            'url'     => $url,
            'keyword' => $mainKeyword,
            'key'     => $apiKey,
        ];
        if (!empty($relatedKeywords)) {
            $apiParams['relatedkeywords'] = implode(',', $relatedKeywords);
        }

        $apiResponse = Http::get($apiUrl, $apiParams)->json();

        $htmlParser = new HtmlParser($url);
        $parsedData = $htmlParser->extractAll();
        $pageAnalyzer = new PageStructureAnalyzer($htmlParser->getDom(), $htmlParser->getXPath());
        $pageStructure = $pageAnalyzer->analyze($mainKeyword);

        $extra = $this->getRobotsAndSitemap($url);

        return array_merge([
            'main_keyword'     => $mainKeyword,
            'related_keywords' => $relatedKeywords,
            'title'            => $apiResponse['data']['Title tag']['Title tag'] ?? null,
            'meta_desc'        => $apiResponse['data']['Meta description']['Meta description'] ?? null,
            'raw'              => $apiResponse,
            'page_structure'   => $pageStructure,
        ], $parsedData, $pageStructure, $extra);
    }

    private function getRobotsAndSitemap(string $url): array
    {
        $parsedUrl = parse_url($url);
        $baseUrl   = $parsedUrl['scheme'] . '://' . $parsedUrl['host'];

        $robotsTxt = 'Not found';
        $sitemap = 'Not found';

        try {
            $robotsResponse = Http::timeout(10)->get($baseUrl . '/robots.txt');
            if ($robotsResponse->successful()) {
                $robotsTxt = $robotsResponse->body();
            }
        } catch (\Throwable $e) {
            Log::warning('Robots.txt fetch failed', ['url' => $url, 'error' => $e->getMessage()]);
        }

        try {
            $sitemapResponse = Http::timeout(10)->get($baseUrl . '/sitemap.xml');
            if ($sitemapResponse->successful()) {
                $sitemap = $sitemapResponse->body();
            }
        } catch (\Throwable $e) {
            Log::warning('Sitemap fetch failed', ['url' => $url, 'error' => $e->getMessage()]);
        }

        return [
            'robots_txt' => $robotsTxt,
            'sitemap' => $sitemap,
        ];
    }


    // ================== STORE METHODS ==================

    public function storeMetaTags($auditId, $url, $data): PageMetaTag
    {
        try {
            // 🧩 Extract canonical tag from multiple possible keys
            $canonicalTag = $data['canonical']
                ?? ($data['meta_tags']['canonical'] ?? null)
                ?? ($data['canonical_url'] ?? null)
                ?? ($data['raw']['data']['Canonical tag']['Canonical tag'] ?? null);

           
            $canonicalStatus = 'Missing';
            if (!empty($canonicalTag)) {
                $canonicalStatus = strcasecmp(rtrim($canonicalTag, '/'), rtrim($url, '/')) === 0
                    ? 'Self-Referential'
                    : 'Not Self-Referential';
            }

            // 🧠 Debug logging (remove in production)
            Log::info('Canonical Tag Analysis', [
                'audit_id' => $auditId,
                'page_url' => $url,
                'canonical_found' => $canonicalTag,
                'canonical_status' => $canonicalStatus,
            ]);

            // 🕷️ Robots Meta Tag Status
            $robotsMetaTag = $data['robots_meta'] ?? null;
            $robotsMetaTagStatus = 'Indexing';
            if (empty($robotsMetaTag)) {
                $robotsMetaTagStatus = 'Missing';
            } elseif (stripos($robotsMetaTag, 'noindex') !== false) {
                $robotsMetaTagStatus = 'Noindex';
            } elseif (stripos($robotsMetaTag, 'nofollow') !== false) {
                $robotsMetaTagStatus = 'Nofollow';
            }

            // 🤖 Robots.txt Status
            $robotsTxtContent = $data['robots_txt'] ?? null;
            $robotsTxtStatus = 'Missing';
            if (!empty($robotsTxtContent) && $robotsTxtContent !== 'Not found') {
                if (stripos($robotsTxtContent, 'User-agent') !== false) {
                    $robotsTxtStatus = 'Indexing';
                }
                if (preg_match('/Disallow:\s*\/\s*$/mi', $robotsTxtContent)) {
                    $robotsTxtStatus = 'Blocked';
                }
                if (stripos($robotsTxtContent, 'Allow') !== false) {
                    $robotsTxtStatus = 'Found';
                }
            }

            $sitemapContent = $data['sitemap'] ?? null;
            $sitemapStatus = 'Missing';
            if (!empty($sitemapContent) && $sitemapContent !== 'Not found') {
                libxml_use_internal_errors(true);
                $xml = simplexml_load_string($sitemapContent);
                if ($xml === false) {
                    $sitemapStatus = 'Corrupted';
                } else {
                    $sitemapStatus = $this->isPageInSitemap($url, $sitemapContent)
                        ? 'Contained'
                        : 'Not contained';
                }
            }

            $titleFound = $data['raw']['data']['Title tag']['Title found'] ?? '';
            $descFound  = $data['raw']['data']['Meta description']['Meta description found'] ?? '';

            $titleStatus = ($titleFound === 'Found') ? 'Present' : 'Missing';
            $metaDescStatus = ($descFound === 'Found') ? 'Present' : 'Missing';

            return PageMetaTag::updateOrCreate(
                ['audit_id' => $auditId],
                [
                    'title'                   => $data['title'] ?? null,
                    'title_status'            => $titleStatus,
                    'meta_description'        => $data['meta_desc'] ?? null,
                    'meta_description_status' => $metaDescStatus,
                    'canonical_tag'           => $canonicalTag,
                    'canonical_tag_status'    => $canonicalStatus,
                    'robots_meta_tag'         => $robotsMetaTag,
                    'robots_meta_tag_status'  => $robotsMetaTagStatus,
                    'robots_txt_url'          => $robotsTxtContent,
                    'robots_txt_status'       => $robotsTxtStatus,
                    'sitemap_url'             => $sitemapContent,
                    'sitemap_status'          => $sitemapStatus,
                    'updated_at'              => now(),
                ]
            );
        } catch (\Throwable $e) {
            Log::error('❌ Failed to store meta tags', [
                'audit_id' => $auditId,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }


    public function storeImages(int $auditId, array $images)
    {
        PageImage::where('audit_id', $auditId)->delete();

        return collect($images)->map(fn($img) =>
            PageImage::create([
                'audit_id' => $auditId,
                'src'      => $img['src'] ?? null,
                'alt_text' => $img['alt'] ?? null,
                'width'    => $img['width'] ?? null,
                'height'   => $img['height'] ?? null,
                'issue'    => empty($img['alt']) ? 'Missing ALT' : null,
            ])
        );
    }

    public function storeExternalLinks(int $auditId, array $externalLinks)
    {
        PageExternalLink::where('audit_id', $auditId)->delete();

        return collect($externalLinks)->map(fn($link) =>
            PageExternalLink::create([
                'audit_id'    => $auditId,
                'url'         => $link['url'] ?? null,
                'anchor_text' => $link['anchor'] ?? null,
                'found_in'    => $link['foundIn'] ?? null,
                'follow_type' => $link['fol'] ?? null,
                'status_code' => $link['stat'] ?? null,
                'issue'       => empty($link['anchor']) ? 'Missing anchor text' : null,
            ])
        );
    }

    public function storeInternalLinks(int $auditId, array $internalLinks)
    {
        PageInternalLink::where('audit_id', $auditId)->delete();

        return collect($internalLinks)->map(fn($link) =>
            PageInternalLink::create([
                'audit_id'    => $auditId,
                'url'         => $link['url'] ?? null,
                'anchor_text' => $link['anchor'] ?? null,
                'found_in'    => $link['foundIn'] ?? null,
                'follow_type' => $link['fol'] ?? null,
                'status_code' => $link['stat'] ?? null,
                'issue'       => empty($link['anchor']) ? 'Missing anchor text' : null,
            ])
        );
    }

    public function storeJavascript(int $auditId, array $scripts)
    {
        PageJavascript::where('audit_id', $auditId)->delete();

        return collect($scripts)->map(fn($script) =>
            PageJavascript::create([
                'audit_id' => $auditId,
                'file_url' => $script ?? null,
                'issue'    => empty($script) ? 'Missing JS src' : null,
            ])
        );
    }

    public function storeSocialLinks(int $auditId, array $social)
    {
        PageSocialLink::where('audit_id', $auditId)->delete();

        return collect($social['links'] ?? [])->map(fn($link) =>
            PageSocialLink::create([
                'audit_id' => $auditId,
                'platform' => $link['platform'] ?? null,
                'url'      => $link['url'] ?? null,
            ])
        );
    }

    public function storeIframes(int $auditId, array $iframes)
    {
        PageIframe::where('audit_id', $auditId)->delete();

        return collect($iframes)->map(fn($iframe) =>
            PageIframe::create([
                'audit_id' => $auditId,
                'src'      => $iframe ?? null,
                'title'    => null,
                'issue'    => null,
            ])
        );
    }

    public function storeVideos(int $auditId, array $videos)
    {
        PageVideo::where('audit_id', $auditId)->delete();

        return collect($videos)->map(fn($video) =>
            PageVideo::create([
                'audit_id' => $auditId,
                'src'      => $video['src'] ?? null,
                'title'    => $video['title'] ?? null,
                'issue'    => $video['issue'] ?? null,
            ])
        );
    }

    public function storeSchemas(int $auditId, array $schemas)
    {
        PageSchema::where('audit_id', $auditId)->delete();

        return collect($schemas)->map(fn($schema) =>
            PageSchema::create([
                'audit_id' => $auditId,
                'type'     => $schema['type'] ?? null,
                'status'   => $schema['status'] ?? 'Validated',
            ])
        );
    }

    private function isPageInSitemap(string $pageUrl, string $sitemapXml): bool
        {
        try {
            $xml = simplexml_load_string($sitemapXml);
            if (!$xml) {
                return false;
            }

            $pageUrl = rtrim($pageUrl, '/');
            foreach ($xml->url as $urlNode) {
                $loc = rtrim((string) $urlNode->loc, '/');
                if ($loc === $pageUrl) {
                    return true;
                }
            }

            // Handle sitemap index (nested sitemaps)
            if (isset($xml->sitemap)) {
                foreach ($xml->sitemap as $sitemapNode) {
                    $loc = (string) $sitemapNode->loc;
                    $content = @file_get_contents($loc);
                    if ($content && stripos($content, '<urlset') !== false) {
                        if ($this->isPageInSitemap($pageUrl, $content)) {
                            return true;
                        }
                    }
                }
            }

            return false;
        } catch (\Throwable $e) {
            Log::error("Failed to parse sitemap for containment check", [$e->getMessage()]);
            return false;
        }
    }

    public function storeHeaders(int $auditId, array $rawData)
    {
        try {
            // Extract header data from API response
            $headersData = $rawData['data']['Page Headings summary'] ?? null;

            if (!$headersData) {
                return PageHeader::updateOrCreate(
                    ['audit_id' => $auditId],
                    [
                        'status' => 'Missing',
                        'message' => 'No header data found in API response.'
                    ]
                );
            }

            // ✅ Extract messages directly from API
            $feedback = $headersData['Feedback details'] ?? [];
            $message = $feedback['Not found']['text']
                ?? $feedback['Focus keyword']['text']
                ?? 'No issues found.';

            // ✅ Determine header status dynamically
            $status = 'Good';

            if (
                stripos($message, 'add') !== false ||
                stripos($message, 'missing') !== false ||
                stripos($message, 'not using') !== false
            ) {
                $status = 'Missing';
            } elseif (stripos($message, 'multiple') !== false) {
                $status = 'Warning';
            }


            // ✅ Safely access optional header values (prevent undefined index warnings)
            return PageHeader::updateOrCreate(
                ['audit_id' => $auditId],
                [
                    'h1_count' => $headersData['H1'] ?? 0,
                    'h2_count' => $headersData['H2'] ?? 0,
                    'h3_count' => $headersData['H3'] ?? 0,
                    'h4_count' => $headersData['H4'] ?? 0,
                    'h5_count' => $headersData['H5'] ?? 0,
                    'h6_count' => $headersData['H6'] ?? 0,
                    'h1_content' => $headersData['H1 Content'] ?? null,
                    'h2_content' => $headersData['H2 Content'] ?? null,
                    'h3_content' => $headersData['H3 Content'] ?? null,
                    'h4_content' => $headersData['H4 Content'] ?? null,
                    'h5_content' => $headersData['H5 Content'] ?? null,
                    'h6_content' => $headersData['H6 Content'] ?? null,
                    'focus_keywords_found' => $headersData['Focus keywords found'] ?? 0,
                    'keyword' => $headersData['Keyword'] ?? null,
                    'status' => $status,
                    'message' => $message,
                    'updated_at' => now(),
                ]
            );
        } catch (\Throwable $e) {
            Log::error("Failed to store headers", ['error' => $e->getMessage()]);
            return null;
        }
    }




}
