<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TopicalTermsService
{
    protected $apiKey;
    protected $contentApiUrl;

    public function __construct()
    {
        $this->apiKey = env('SEOREVIEWTOOL_API_KEY');
        $this->contentApiUrl = env('KEYWORDS_SUGGESTIONS_API_URL');
    }

    /**
     * Fetch topical terms from SEO Review Tools API
     *
     * @param string $keyword
     * @param string|null $location
     * @return array
     * @throws \Exception
     */
    public function fetchTopicalTerms(string $keyword, ?string $location = 'United States'): array
    {
        if (!$this->apiKey || !$this->contentApiUrl) {
            throw new \Exception('API configuration missing');
        }

        // Normalize/guard location: some APIs reject unsupported values like "Worldwide"
        $normalizedLocation = $location ? trim((string) $location) : '';
        if ($normalizedLocation === '' || strcasecmp($normalizedLocation, 'worldwide') === 0) {
            $normalizedLocation = '';
        }

        $params = [
            'keyword' => $keyword,
            'hl'      => 'English',
            'key'     => $this->apiKey,
        ];

        if ($normalizedLocation !== '') {
            // Only include location if it's a concrete region/country
            $params['location'] = $normalizedLocation;
        }

        $response = Http::get($this->contentApiUrl, $params);

        if (!$response->successful()) {
            Log::error('SEO Review Tools API Error', [
                'status' => $response->status(),
                'body'   => $response->body()
            ]);

            throw new \Exception('Failed to fetch data from API: ' . $response->body());
        }

        return $response->json();
    }
}
