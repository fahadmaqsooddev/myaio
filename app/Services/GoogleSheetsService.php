<?php
namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoogleSheetsService
{
    protected $spreadsheet1Id;
    protected $spreadsheet2Id;
    protected $sheet1TabName;
    protected $sheet2TabName;
    protected $serviceAccountEmail;
    protected $privateKey;

    public function __construct()
    {
        $this->loadConfiguration();
        $this->loadCredentials();
    }

    /**
     * Load configuration
     */
    private function loadConfiguration()
    {
        $this->spreadsheet1Id = config('services.sheets.spreadsheet_1_id');
        $this->spreadsheet2Id = config('services.sheets.spreadsheet_2_id');
        $this->sheet1TabName  = config('services.sheets.tabs.sheet_1');
        $this->sheet2TabName  = config('services.sheets.tabs.sheet_2');

        if (! $this->spreadsheet1Id || ! $this->spreadsheet2Id) {
            throw new Exception('Google Sheets IDs not configured');
        }
    }

    /**
     * Load service account credentials
     */
    private function loadCredentials()
    {
        $path = config('services.sheets.credentials_path');

        if (! file_exists($path)) {
            throw new Exception("Credentials file not found at: {$path}");
        }

        $credentials = json_decode(file_get_contents($path), true);

        if (! isset($credentials['private_key']) || ! isset($credentials['client_email'])) {
            throw new Exception('Invalid credentials file');
        }

        $this->privateKey          = $credentials['private_key'];
        $this->serviceAccountEmail = $credentials['client_email'];
    }

    /**
     * Get access token (cached for 55 minutes)
     */
    private function getAccessToken()
    {
        return Cache::remember('google_sheets_token', 3300, function () {
            $now = time();

            $jwt = $this->createJWT([
                'iss'   => $this->serviceAccountEmail,
                'scope' => 'https://www.googleapis.com/auth/spreadsheets',
                'aud'   => 'https://oauth2.googleapis.com/token',
                'iat'   => $now,
                'exp'   => $now + 3600,
            ]);

            $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion'  => $jwt,
            ]);

            if (! $response->successful()) {
                throw new Exception('Failed to get access token: ' . $response->body());
            }

            return $response->json()['access_token'];
        });
    }

    /**
     * Create JWT token
     */
    private function createJWT($payload)
    {
        $header = ['alg' => 'RS256', 'typ' => 'JWT'];

        $segments = [
            $this->base64UrlEncode(json_encode($header)),
            $this->base64UrlEncode(json_encode($payload)),
        ];

        $signingInput = implode('.', $segments);

        openssl_sign($signingInput, $signature, $this->privateKey, OPENSSL_ALGO_SHA256);

        $segments[] = $this->base64UrlEncode($signature);

        return implode('.', $segments);
    }

    /**
     * Base64 URL encode
     */
    private function base64UrlEncode($data)
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    /**
     * Append data to Sheet 1
     */
    public function appendToSheet1(array $rows)
    {
        try {
            $token = $this->getAccessToken();
            $range = "{$this->sheet1TabName}!A:M";

            $response = Http::withToken($token)
                ->post("https://sheets.googleapis.com/v4/spreadsheets/{$this->spreadsheet1Id}/values/{$range}:append?valueInputOption=RAW", [
                    'values' => $rows,
                ]);

            if (! $response->successful()) {
                throw new Exception('Sheet 1 append failed: ' . $response->body());
            }

            Log::info('Data appended to Sheet 1', [
                'rows'  => count($rows),
                'range' => $range,
            ]);

            return true;

        } catch (Exception $e) {
            Log::error('Sheet 1 append error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Append data to Sheet 2
     */
    public function appendToSheet2(array $rows)
    {
        try {
            $token = $this->getAccessToken();
            $range = "{$this->sheet2TabName}!A:H";

            $response = Http::withToken($token)
                ->post("https://sheets.googleapis.com/v4/spreadsheets/{$this->spreadsheet2Id}/values/{$range}:append?valueInputOption=RAW", [
                    'values' => $rows,
                ]);

            if (! $response->successful()) {
                throw new Exception('Sheet 2 append failed: ' . $response->body());
            }

            Log::info('Data appended to Sheet 2', [
                'rows'  => count($rows),
                'range' => $range,
            ]);

            return true;

        } catch (Exception $e) {
            Log::error('Sheet 2 append error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get submissions by order ID from Sheet 2
     */
    public function getSubmissionsByOrderId(string $orderId)
    {
        try {
            $token = $this->getAccessToken();

            $colRange = "{$this->sheet2TabName}!B:B";
            $colRes   = Http::withToken($token)
                ->get("https://sheets.googleapis.com/v4/spreadsheets/{$this->spreadsheet2Id}/values/{$colRange}");

            if (! $colRes->successful()) {
                throw new Exception('Failed to read Sheet 2 (column B): ' . $colRes->body());
            }

            $values = $colRes->json()['values'] ?? [];
            if (empty($values)) {
                return [];
            }

            $rowNumbers = [];
            foreach (array_slice($values, 1) as $idx => $row) {
                if (isset($row[0]) && $row[0] === $orderId) {
                    $rowNumbers[] = $idx + 2;
                }
            }

            if (empty($rowNumbers)) {
                return [];
            }

             // Limit to first 7 rows only (in sheet order)
            if (count($rowNumbers) > 7) {
                Log::warning('More than 7 citations found in sheet for order, fetching first 7 only', [
                    'order_id'    => $orderId,
                    'total_found' => count($rowNumbers),
                ]);
                $rowNumbers = array_slice($rowNumbers, 0, 7);
            }

            $dataFilters = array_map(function ($rowNumber) {
                return [
                    'a1Range' => "{$this->sheet2TabName}!A{$rowNumber}:H{$rowNumber}",
                ];
            }, $rowNumbers);

            $batchRes = Http::withToken($token)
                ->post("https://sheets.googleapis.com/v4/spreadsheets/{$this->spreadsheet2Id}/values:batchGetByDataFilter", [
                    'dataFilters'    => $dataFilters,
                    'majorDimension' => 'ROWS',
                ]);

            if (! $batchRes->successful()) {
                throw new Exception('Failed to batch read Sheet 2 rows: ' . $batchRes->body());
            }

            $submissions = [];
            $valueRanges = $batchRes->json()['valueRanges'] ?? [];
            foreach ($valueRanges as $valueRange) {
                $rows = $valueRange['valueRange']['values'] ?? [];
                foreach ($rows as $row) {
                    $submissions[] = [
                        'client_id'       => $row[0] ?? '',
                        'order_id'        => $row[1] ?? '',
                        'aggregator_name' => $row[2] ?? '',
                        'live_url'        => $row[3] ?? '',
                        'status'          => strtolower($row[4] ?? 'pending'),
                        'date'            => $row[5] ?? '',
                        'assigned_to'     => $row[6] ?? '',
                        'notes'           => $row[7] ?? '',
                    ];
                }
            }

            return $submissions;

        } catch (Exception $e) {
            Log::error('Get submissions (narrow read) error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get order status from Sheet 1
     */
    public function getOrderStatus(string $orderId)
    {
        try {
            $token = $this->getAccessToken();
            $range = "{$this->sheet1TabName}!A:N";

            $response = Http::withToken($token)
                ->get("https://sheets.googleapis.com/v4/spreadsheets/{$this->spreadsheet1Id}/values/{$range}");

            if (! $response->successful()) {
                throw new Exception('Failed to read Sheet 1: ' . $response->body());
            }

            $values = $response->json()['values'] ?? [];

            foreach (array_slice($values, 1) as $row) {
                if (isset($row[1]) && $row[1] === $orderId) {
                    return strtolower($row[13] ?? 'pending');
                }
            }

            return null;

        } catch (Exception $e) {
            Log::error('Get order status error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Test connection
     */
    public function testConnection()
    {
        try {
            $token = $this->getAccessToken();

            $test1 = Http::withToken($token)
                ->get("https://sheets.googleapis.com/v4/spreadsheets/{$this->spreadsheet1Id}/values/{$this->sheet1TabName}!A1");

            $test2 = Http::withToken($token)
                ->get("https://sheets.googleapis.com/v4/spreadsheets/{$this->spreadsheet2Id}/values/{$this->sheet2TabName}!A1");

            return [
                'success' => true,
                'message' => 'Connected to both sheets',
                'sheet_1' => $test1->successful(),
                'sheet_2' => $test2->successful(),
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }
}
