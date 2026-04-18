<?php
namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class SerpstatService
{
    protected $client;
    protected $apiToken;
    protected $apiUrl = 'https://api.serpstat.com/v4/';

    public function __construct()
    {
        $this->client   = new Client();
        $this->apiToken = config('services.serpstat.token');
    }

    /**
     * Get full domain metrics (cached)
     */
    public function getFullDomainMetrics($domain)
    {
        $cleanDomain = $this->cleanDomain($domain);

        return Cache::remember("serpstat_full_{$cleanDomain}", 86400, function () use ($cleanDomain) {
            return $this->fetchMetrics($cleanDomain);
        });
    }

    /**
     * Get simplified metrics (3 fields only)
     */
    public function getSimplifiedMetrics($domain)
    {
        $fullData = $this->getFullDomainMetrics($domain);

        if (! $fullData || isset($fullData['error'])) {
            return [
                'domain_rank'       => 0,
                'referring_domains' => 0,
                'total_backlinks'   => 0,
            ];
        }

        return [
            'domain_rank'       => $fullData['data']['sersptat_domain_rank'] ?? 0,
            'referring_domains' => $fullData['data']['referring_domains'] ?? 0,
            'total_backlinks'   => $fullData['data']['backlinks'] ?? 0,
        ];
    }

    private function fetchMetrics($domain)
    {
        $requestId = (string) Str::uuid();

        try {
            $response = $this->client->request('POST', $this->apiUrl, [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Token'        => $this->apiToken,
                ],
                'json'    => [
                    'id'     => $requestId,
                    'method' => 'SerpstatBacklinksProcedure.getSummaryV2',
                    'params' => [
                        'query'      => $domain,
                        'searchType' => 'domain',
                    ],
                ],
                'timeout' => 30,
            ]);

            $responseData = json_decode($response->getBody(), true);

            if (isset($responseData['error'])) {
                return ['error' => $responseData['error']['message'] ?? 'API Error'];
            }

            // Return full data structure
            return $responseData['result'] ?? [];

        } catch (\Exception $e) {
            return ['error' => 'Failed to fetch metrics'];
        }
    }

    private function cleanDomain($domain)
    {
        // Remove sc-domain: prefix if present
        $domain = str_replace('sc-domain:', '', $domain);
        // Remove protocol
        $domain = preg_replace('/^https?:\/\//', '', $domain);
        // Remove www
        $domain = preg_replace('/^www\./', '', $domain);
        // Remove trailing slash
        return rtrim($domain, '/');
    }

    public function clearCache($domain)
    {
        $cleanDomain = $this->cleanDomain($domain);
        Cache::forget("serpstat_full_{$cleanDomain}");
    }
}
