<?php

namespace App\Services;

use GuzzleHttp\Client;
use RuntimeException;

class SerpstatClient
{
    private Client $http;
    private string $endpoint;
    private string $token;

    public function __construct(?Client $http = null)
    {
        $this->endpoint = rtrim(config('services.serpstat.url', 'https://api.serpstat.com/v4'), '/');
        $this->token    = (string) config('services.serpstat.token');

        if (!$this->token) {
            throw new RuntimeException('Serpstat token missing (config/services.serpstat.token)');
        }

        $this->http = $http ?: new Client([
            'base_uri' => $this->endpoint . '/',
            'timeout'  => 30,
        ]);
    }

    /**
     * JSON-RPC call helper
     */
    private function rpc(string $method, array $params): array
    {
        $payload = [
            'jsonrpc' => '2.0',
            'id'      => (string) round(microtime(true) * 1000),
            'method'  => $method,
            'params'  => $params,
        ];

        $res = $this->http->post('', [
            'headers' => [
                // Serpstat v4 accepts the API key in the `token` header.
                'token'        => $this->token,
                'Content-Type' => 'application/json',
                'Accept'       => 'application/json',
            ],
            'json' => $payload,
        ]);

        $body = json_decode((string) $res->getBody(), true);

        if (isset($body['error'])) {
            $msg = $body['error']['message'] ?? 'Unknown Serpstat error';
            throw new RuntimeException("Serpstat error: {$msg}");
        }

        if (! isset($body['result'])) {
            throw new RuntimeException('Serpstat response has no result');
        }

        return $body;
    }

    /**
     * Organic domain keywords
     * Method: SerpstatDomainProcedure.getDomainKeywords
     */
    public function domainOrganicKeywords(
        string $domain,
        string $se,
        int $page = 1,
        int $size = 100,
        array $filters = [],
        ?array $sort = null,                // e.g. ['sv' => 'desc'] or ['position' => 'asc']
        array $keywords = [],
        array $minusKeywords = [],
        bool $withSubdomains = true,
        bool $withIntents = false
    ): array {
        $params = [
            'domain'         => $domain,
            'se'             => $se,
            'url'            => null,
            'keywords'       => $keywords,
            'minusKeywords'  => $minusKeywords,
            'filters'        => $filters,
            'sort'           => $sort ?: [],
            'page'           => $page,
            'size'           => $size,
            'withSubdomains' => $withSubdomains,
            'withIntents'    => $withIntents,
        ];

        return $this->rpc('SerpstatDomainProcedure.getDomainKeywords', $params);
    }

    /**
     * Paid (ads) domain keywords
     * Method: SerpstatDomainProcedure.getAdKeywords
     */
    public function domainPaidKeywords(
        string $domain,
        string $se,
        int $page = 1,
        int $size = 100,
        array $filters = [],
        ?array $sort = null,               // e.g. ['cpc' => 'desc']
        array $keywords = [],
        array $minusKeywords = []
    ): array {
        $params = [
            'domain'        => $domain,
            'se'            => $se,
            'url'           => null,
            'keywords'      => $keywords,
            'minusKeywords' => $minusKeywords,
            'filters'       => $filters,
            'sort'          => $sort ?: [],
            'page'          => $page,
            'size'          => $size,
        ];

        return $this->rpc('SerpstatDomainProcedure.getAdKeywords', $params);
    }

    /**
     * Optional: enrich with KD via SerpstatKeywordProcedure.getKeywordsInfo
     */
    public function keywordsInfo(array $keywords, string $se, bool $withIntents = false): array
    {
        $chunks = array_chunk(array_values(array_unique($keywords)), 100);
        $merged = [];
        foreach ($chunks as $batch) {
            $resp = $this->rpc('SerpstatKeywordProcedure.getKeywordsInfo', [
                'keywords'    => $batch,
                'se'          => $se,
                'sort'        => [],
                'filters'     => [],
                'withIntents' => $withIntents,
            ]);
            $hits = $resp['result']['hits'] ?? [];
            foreach ($hits as $row) {
                $key = $row['keyword'] ?? $row['key'] ?? null;
                if ($key) $merged[$key] = $row;
            }
        }
        return $merged;
    }

    
}
