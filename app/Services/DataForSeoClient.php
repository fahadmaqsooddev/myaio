<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class DataForSeoClient
{
    private $http;

    public function __construct()
    {
        $cfg = config('services.dataforseo', []);
        $base = rtrim($cfg['base'] ?? 'https://api.dataforseo.com', '/');
        $login = $cfg['login'] ?? env('DATAFORSEO_USERNAME');
        $password = $cfg['password'] ?? null;
        $timeout = (int) ($cfg['timeout'] ?? 120);
        $ctout = (int) ($cfg['connect_timeout'] ?? 15);
        $rtout = (int) ($cfg['read_timeout'] ?? $timeout);

        if (!$base || !$login || !$password) {
            throw new \RuntimeException('DataForSEO configuration/credentials are missing.');
        }

        $this->http = Http::baseUrl($base)
            ->withBasicAuth($login, $password)
            ->acceptJson()
            ->asJson()
            ->timeout($timeout)
            ->connectTimeout($ctout)
            ->withOptions(['read_timeout' => $rtout])
            ->retry(
                3,
                1500,
                function ($exception, $request, $response = null) {
                    if ($exception instanceof ConnectionException) return true;
                    if ($response instanceof Response) {
                        return $response->status() === 429 || $response->serverError();
                    }
                    return false;
                }
            );
    }

    /* ---------------- Generic Methods ---------------- */

    /** Post an ARRAY of tasks (required by DFS v3). */
    public function postTasks(string $endpoint, array $tasks): array
    {
        // DFS requires the top-level JSON to be an array: [ {task}, {task}, ... ]
        $tasks = array_values($tasks);
        $res = $this->http->post($endpoint, $tasks)->throw();
        return $res->json();
    }

    public function postRaw(string $endpoint, string|array $payload): Response
    {
        if (is_string($payload)) {
            // Caller provided JSON (string) already; send as raw body
            $res = $this->http
                ->withHeaders(['Content-Type' => 'application/json'])
                ->send('POST', $endpoint, ['body' => $payload])
                ->throw();
            return $res;
        }

        // Caller provided an array; DFS v3 requires top-level array of tasks
        $payload = array_values($payload);
        $res = $this->http
            ->post($endpoint, $payload)
            ->throw();
        return $res;
    }

    /* ---------------- On-Page SEO Methods ---------------- */

    /**
     * Create crawl task
     */
    public function taskPost(string $target, int $maxPages = 500): array
    {
        $payload = [[
            'target' => $target,
            'max_crawl_pages' => $maxPages,
            'enable_javascript' => true,
            'load_resources' => true,
        ]];

        $r = $this->http->post('/v3/on_page/task_post', $payload);
        if (!$r->successful()) throw new RequestException($r);
        
        return $r->json();
    }

    /**
     * Get task (POST with retry)
     */
    public function taskGet(string $taskId, int $retries = 5, int $sleepMs = 400): array
    {
        $taskId = trim($taskId);
        if (empty($taskId)) {
            return [
                'status_code' => 40400,
                'status_message' => 'Invalid task ID.',
                'tasks' => null,
            ];
        }

        for ($i = 0; $i < $retries; $i++) {
            try {
                $r = $this->http->post('/v3/on_page/task_get', [['id' => $taskId]]);
                if ($r->successful()) {
                    $json = $r->json();
                    // Verify response structure
                    if (!empty($json['tasks']) && !empty($json['tasks'][0])) {
                        return $json;
                    }
                }

                // If DFS hasn't registered the task yet, they return 40400
                $json = $r->json();
                if (($json['status_code'] ?? null) === 40400) {
                    if ($i < $retries - 1) {  // Only sleep if we're going to retry
                        usleep($sleepMs * 1000);
                        continue;
                    }
                }
            } catch (RequestException $e) {
                if ($i === $retries - 1) {
                    throw $e;  // Rethrow on final attempt
                }
                usleep($sleepMs * 1000);
                continue;
            }
        }

        // Return clean 404-like payload if task not found after all retries
        return [
            'status_code' => 40400,
            'status_message' => 'Task not found at DataForSEO (check the task_id).',
            'tasks' => null,
        ];
    }

    /**
     * Get task summary (has progress)
     */
    public function summary(string $taskId): array
    {
        $r = $this->http->get('/v3/on_page/summary', ['task_id' => $taskId]);
        if (!$r->successful()) throw new RequestException($r);
        
        return $r->json();
    }

    /**
     * Get pages dataset
     */
    public function pages(string $taskId, int $limit = 1000, int $offset = 0): array
    {
        $r = $this->http->get('/v3/on_page/pages', [
            'task_id' => $taskId,
            'limit' => $limit,
            'offset' => $offset,
        ]);
        if (!$r->successful()) throw new RequestException($r);
        
        return $r->json();
    }

    /**
     * Get links dataset
     */
    public function links(string $taskId, array $filters = [], int $limit = 1000, int $offset = 0): array
    {
        $body = [[
            'id' => $taskId,
            'filters' => $filters ?: null,
            'limit' => $limit,
            'offset' => $offset,
        ]];

        $r = $this->http->post('/v3/on_page/links', $body);
        if (!$r->successful()) throw new RequestException($r);
        
        return $r->json();
    }

    /**
     * Get resources dataset
     */
    public function resources(string $taskId, int $limit = 1000, int $offset = 0): array
    {
        $r = $this->http->get('/v3/on_page/resources', [
            'task_id' => $taskId,
            'limit' => $limit,
            'offset' => $offset,
        ]);
        if (!$r->successful()) throw new RequestException($r);
        
        return $r->json();
    }

    /**
     * Get ready tasks
     */
    public function tasksReady(): array
    {
        $r = $this->http->get('/v3/on_page/tasks_ready');
        if (!$r->successful()) throw new RequestException($r);
        
        return $r->json();
    }

    /**
     * Get instant page analysis
     */
    public function instantPage(string $url, bool $enableJavascript = true): array
    {
        $payload = [[
            'url' => $url,
            'enable_javascript' => $enableJavascript,
            'enable_browser_rendering' => true,
            'load_resources' => true,
        ]];

        $r = $this->http->post('/v3/on_page/instant_pages', $payload);
        if (!$r->successful()) throw new RequestException($r);
        
        return $r->json();
    }
}