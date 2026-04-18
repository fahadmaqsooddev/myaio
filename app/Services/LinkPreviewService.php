<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class LinkPreviewService
{
    private Client $http;
    private string $login;
    private string $password;

    public function __construct()
    {
        $this->login    = config('services.dataforseo.login');
        $this->password = config('services.dataforseo.password');

        if (!$this->login || !$this->password) {
            throw new \RuntimeException('Missing DataForSEO credentials.');
        }

        $this->http = new Client([
            'base_uri' => rtrim(config('services.dataforseo.base_url'), '/') . '/', // ✅ fixed
            'timeout'  => config('services.dataforseo.timeout', 30),
            'connect_timeout' => config('services.dataforseo.connect_timeout', 15),
            'read_timeout'    => config('services.dataforseo.read_timeout', 120),
            'auth'     => [$this->login, $this->password],
            'headers'  => ['Content-Type' => 'application/json'],
        ]);
    }



    public function fetch(string $url, array $options = []): array
    {
        if (!$this->login || !$this->password) {
            throw new \RuntimeException('Missing DataForSEO credentials (DATAFORSEO_LOGIN / DATAFORSEO_PASSWORD).');
        }

        $payload = [[
            'url'                      => $url,
            'enable_browser_rendering' => $options['enable_browser_rendering'] ?? true,
            'disable_cookie_popup'     => $options['disable_cookie_popup']    ?? true,
            'accept_language'          => $options['accept_language']         ?? 'en',
            'custom_user_agent'        => $options['user_agent']              ?? 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36',
            'return_despite_timeout'   => true,
        ]];

        $res  = $this->http->post('v3/on_page/instant_pages', ['body' => json_encode($payload)]);
        $json = json_decode($res->getBody()->getContents(), true);

        $item = Arr::get($json, 'tasks.0.result.0.items.0', []);
        $meta = Arr::get($item, 'meta', []);
        $tags = Arr::get($meta, 'social_media_tags', Arr::get($item, 'social_media_tags', []));

        $title = Arr::get($meta, 'title') ?: Arr::get($tags, 'og:title') ?: '';
        $description = Arr::get($meta, 'description') ?: Arr::get($tags, 'og:description') ?: '';
        $image = Arr::get($tags, 'og:image')
            ?: Arr::get($tags, 'twitter:image')
            ?: Arr::get($meta, 'favicon')
            ?: '';

        $image = $this->absolutizeUrl($image, $url);

        return [
            'title'       => $title,
            'description' => $description,
            'image'       => $image,
            'debug'       => [
                'status_code' => Arr::get($item, 'status_code'),
                'fetch_time'  => Arr::get($item, 'fetch_time'),
            ],
            'raw'=> $json,
        ];
    }

    private function absolutizeUrl(?string $maybeUrl, string $base): ?string
    {
        if (!$maybeUrl) return $maybeUrl;
        if (Str::startsWith($maybeUrl, ['http://', 'https://', 'data:'])) return $maybeUrl;

        if (Str::startsWith($maybeUrl, '//')) {
            $scheme = parse_url($base, PHP_URL_SCHEME) ?: 'https';
            return $scheme . ':' . $maybeUrl;
        }

        $parts  = parse_url($base);
        $scheme = $parts['scheme'] ?? 'https';
        $host   = $parts['host'] ?? '';
        $root   = $scheme . '://' . $host;

        if (Str::startsWith($maybeUrl, '/')) return $root . $maybeUrl;

        $path = rtrim(dirname($parts['path'] ?? '/'), '/');
        return $root . $path . '/' . ltrim($maybeUrl, '/');
    }
}
