<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class PageSpeedMetricsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 300; // 5 minutes
    public $tries = 2;

    protected $url;
    protected $isMobile;
    protected $userId;
    protected $jobId;

    public function __construct(string $url, bool $isMobile, int $userId)
    {
        $this->url = $url;
        $this->isMobile = $isMobile;
        $this->userId = $userId;
        $this->jobId = uniqid('pagespeed_', true);
    }

    public function handle()
    {
        ini_set('memory_limit', '1024M');
        $cacheKey = $this->getCacheKey();
        
        try {
            // Update status to processing
            Cache::put($cacheKey, [
                'status' => 'processing',
                'message' => 'Analyzing PageSpeed metrics...',
                'progress' => 25
            ], now()->addMinutes(30));

            $baseUrl = env('DATAFORSEO_PAGESPEED_URL');
            $login = env('DATAFORSEO_LOGIN');
            $password = env('DATAFORSEO_PASSWORD');

            $payload = [[
                "url" => $this->url,
                "for_mobile" => $this->isMobile
            ]];

            // Update progress
            Cache::put($cacheKey, [
                'status' => 'processing',
                'message' => 'Sending request to PageSpeed API...',
                'progress' => 50
            ], now()->addMinutes(30));

            $response = Http::timeout(240)->withBasicAuth($login, $password)
                ->post($baseUrl, $payload);

            if ($response->successful()) {
                $data = $response->json();
                
                // Extract scores and performance data
                $scores = $data['tasks'][0]['result'][0]['audits'] ?? [];
                $performance = $data['tasks'][0]['result'][0]['categories']['performance']['score'] ?? 0;
                
                // Store successful result
                $result = [
                    'status' => 'completed',
                    'url' => $this->url,
                    'device_type' => $this->isMobile ? 'mobile' : 'desktop',
                    'data' => $data,
                    'scores' => $scores,
                    'performance_score' => $performance,
                    'completed_at' => now()->toISOString(),
                    'progress' => 100
                ];

                Cache::put($cacheKey, $result, now()->addHours(24)); // Cache for 24 hours
                
                Log::info("PageSpeed metrics completed for {$this->url} (" . ($this->isMobile ? 'mobile' : 'desktop') . ")");
            } else {
                throw new \Exception('PageSpeed API request failed: ' . $response->body());
            }

        } catch (\Exception $e) {
            Log::error("PageSpeed metrics failed for {$this->url}: " . $e->getMessage());
            
            // Store error result
            Cache::put($cacheKey, [
                'status' => 'failed',
                'message' => 'Failed to analyze PageSpeed metrics: ' . $e->getMessage(),
                'error' => $e->getMessage(),
                'progress' => 0
            ], now()->addMinutes(30));
            
            throw $e;
        }
    }

    public function failed(\Throwable $exception)
    {
        $cacheKey = $this->getCacheKey();
        
        Cache::put($cacheKey, [
            'status' => 'failed',
            'message' => 'Job failed after maximum retries: ' . $exception->getMessage(),
            'error' => $exception->getMessage(),
            'progress' => 0
        ], now()->addMinutes(30));
        
        Log::error("PageSpeed metrics job failed for {$this->url}: " . $exception->getMessage());
    }

    private function getCacheKey(): string
    {
        $deviceType = $this->isMobile ? 'mobile' : 'desktop';
        return "pagespeed_{$deviceType}_{$this->userId}_" . md5($this->url);
    }
}
