<?php

namespace App\Services;

use GuzzleHttp\Client;

class NmiService
{
    public function __construct(
        private ?string $endpoint = null,
        private ?string $securityKey = null,
    ) {
        $this->endpoint   = $this->endpoint   ?: config('services.nmi.endpoint', env('NMI_ENDPOINT', 'https://secure.nmi.com/api/transact.php'));
        $this->securityKey= $this->securityKey?: config('services.nmi.security_key', env('NMI_SECURITY_KEY'));
    }

    public function saleByVault(string $customerVaultId, string $amount): array
    {
        $client = new Client([
            'timeout' => 30,
            'headers' => [
                'Accept'       => 'application/x-www-form-urlencoded',
                'Content-Type' => 'application/x-www-form-urlencoded',
            ],
        ]);

        $res = $client->post($this->endpoint, [
            'form_params' => [
                'security_key'      => $this->securityKey,
                'type'              => 'sale',
                'amount'            => $amount,          // numeric string, no currency symbol
                'customer_vault_id' => $customerVaultId,
            ]
        ]);

        return $this->parseQuery((string)$res->getBody());
    }

    private function parseQuery(string $body): array
    {
        $out = [];
        foreach (explode('&', $body) as $pair) {
            if ($pair === '') continue;
            [$k, $v] = array_pad(explode('=', $pair, 2), 2, null);
            $out[urldecode($k)] = $v !== null ? urldecode($v) : null;
        }
        return $out;
    }
}
