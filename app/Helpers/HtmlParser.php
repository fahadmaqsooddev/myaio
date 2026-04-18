<?php 

namespace App\Helpers;

use DOMDocument;
use DOMXPath;

class HtmlParser
{
    private $dom;
    private $xpath;
    private $url;

    public function __construct(string $url)
    {
        $this->url = $url;
        $this->dom = new DOMDocument();
        $html = @file_get_contents($url);
        if ($html) {
            libxml_use_internal_errors(true);
            $this->dom->loadHTML($html);
            $this->xpath = new DOMXPath($this->dom);
        }
    }

    public function getDom(): ?DOMDocument { return $this->dom; }
    public function getXPath(): ?DOMXPath { return $this->xpath; }

    public function extractAll(): array
    {
        return [
            'canonical'       => $this->getCanonical(),
            'robots_meta'     => $this->getRobotsMeta(),
            'headers'         => $this->getHeaders(),
            'images'          => $this->getImages(),
            'videos'          => $this->getVideos(),
            'iframes'         => $this->getIframes(),
            'internal_links'  => $this->getInternalLinks(),
            'external_links'  => $this->getExternalLinks(),
            'schema'          => $this->getSchema(),
            'social'          => $this->getSocial(),
            'javascript'      => $this->getJavaScript(),
        ];
    }

    private function getCanonical()
    {
        foreach ($this->dom->getElementsByTagName('link') as $link) {
            if (strtolower($link->getAttribute('rel')) === 'canonical') {
                return $link->getAttribute('href');
            }
        }
        return null;
    }

    private function getRobotsMeta()
    {
        foreach ($this->dom->getElementsByTagName('meta') as $meta) {
            if (strtolower($meta->getAttribute('name')) === 'robots') {
                return $meta->getAttribute('content');
            }
        }
        return null;
    }

    private function getHeaders()
    {
        $headers = [];
        foreach (['h1','h2','h3','h4','h5','h6'] as $tag) {
            foreach ($this->dom->getElementsByTagName($tag) as $h) {
                $headers[$tag][] = trim($h->nodeValue);
            }
        }
        return $headers;
    }

    private function getImages()
    {
        $images = [];
        foreach ($this->dom->getElementsByTagName('img') as $img) {
            $images[] = [
                'src' => $img->getAttribute('src'),
                'alt' => $img->getAttribute('alt'),
                'width'  => $img->getAttribute('width') ?: null,
                'height' => $img->getAttribute('height') ?: null,
            ];
        }
        return $images;
    }

    private function getVideos()
    {
        $videos = [];
        foreach ($this->dom->getElementsByTagName('video') as $video) {
            $videos[] = $video->getAttribute('src');
        }
        return $videos;
    }

    private function getIframes()
    {
        $iframes = [];
        foreach ($this->dom->getElementsByTagName('iframe') as $iframe) {
            $iframes[] = $iframe->getAttribute('src');
        }
        return $iframes;
    }

    private function getInternalLinks()
    {
        $internal = [];
        $parsedUrl = parse_url($this->url);
        $domain = $parsedUrl['host'] ?? '';

        foreach ($this->dom->getElementsByTagName('a') as $a) {
            $href = $a->getAttribute('href');
            if (!$href) continue;

            if (strpos($href, $domain) !== false || str_starts_with($href, "/")) {
                // Get anchor text
                $anchorText = trim($a->nodeValue) ?: 'No anchor text';

                // Get rel attribute for follow status
                $rel = $a->getAttribute('rel');
                $fol = (strpos(strtolower($rel), 'nofollow') !== false) ? 'NF' : 'DF';

                // Get parent element context
                $parentNode = $a->parentNode;
                $foundIn = $parentNode ? '<' . strtolower($parentNode->nodeName) . '>' : '<body>';

                // For now, assume 200 status (you'd need to make HTTP requests to get real status)
                $stat = '200';

                $internal[] = [
                    'url' => $href,
                    'anchor' => $anchorText,
                    'foundIn' => $foundIn,
                    'fol' => $fol,
                    'stat' => $stat
                ];
            }
        }
        return $internal;
    }

    private function getExternalLinks()
    {
        $external = [];
        $parsedUrl = parse_url($this->url);
        $domain = $parsedUrl['host'] ?? '';

        foreach ($this->dom->getElementsByTagName('a') as $a) {
            $href = $a->getAttribute('href');
            if (!$href) continue;

            // Check if it's an external link
            if (strpos($href, $domain) === false && !str_starts_with($href, "/") &&
                (str_starts_with($href, 'http://') || str_starts_with($href, 'https://') || str_starts_with($href, '//'))) {

                // Get anchor text
                $anchorText = trim($a->nodeValue) ?: 'No anchor text';

                // Get rel attribute for follow status
                $rel = $a->getAttribute('rel');
                $fol = (strpos(strtolower($rel), 'nofollow') !== false) ? 'NF' : 'DF';

                // Get parent element context
                $parentNode = $a->parentNode;
                $foundIn = $parentNode ? '<' . strtolower($parentNode->nodeName) . '>' : '<body>';

                // For now, assume 200 status (you'd need to make HTTP requests to get real status)
                $stat = '200';

                $external[] = [
                    'url' => $href,
                    'anchor' => $anchorText,
                    'foundIn' => $foundIn,
                    'fol' => $fol,
                    'stat' => $stat
                ];
            }
        }
        return $external;
    }

    private function getSchema()
    {
        $schemas = [];
        foreach ($this->dom->getElementsByTagName('script') as $script) {
            if (strtolower($script->getAttribute('type')) === 'application/ld+json') {
                $schemas[] = trim($script->nodeValue);
            }
        }
        return $schemas;
    }

    private function getSocial()
    {
        $socialLinks = [];
        $socialPlatforms = [
            'facebook.com' => 'facebook',
            'twitter.com' => 'twitter',
            'x.com' => 'twitter',
            'instagram.com' => 'instagram',
            'linkedin.com' => 'linkedin',
            'pinterest.com' => 'pinterest',
            'youtube.com' => 'youtube',
            'tiktok.com' => 'tiktok',
            'snapchat.com' => 'snapchat',
            'flipboard.com' => 'flipboard',
            'reddit.com' => 'reddit',
            'tumblr.com' => 'tumblr',
            'vimeo.com' => 'vimeo',
            'discord.com' => 'discord',
            'telegram.org' => 'telegram',
            'whatsapp.com' => 'whatsapp'
        ];

        // Extract social media links from anchor tags
        foreach ($this->dom->getElementsByTagName('a') as $link) {
            $href = $link->getAttribute('href');
            if (!$href) continue;

            foreach ($socialPlatforms as $domain => $platform) {
                if (strpos($href, $domain) !== false) {
                    $socialLinks[] = [
                        'platform' => $platform,
                        'url' => $href,
                        'text' => trim($link->nodeValue) ?: $platform
                    ];
                    break;
                }
            }
        }

        // Also extract from meta tags (Open Graph, Twitter Cards)
        $metaTags = [];
        foreach ($this->dom->getElementsByTagName('meta') as $meta) {
            $prop = strtolower($meta->getAttribute('property'));
            $name = strtolower($meta->getAttribute('name'));
            if (strpos($prop, 'og:') === 0 || strpos($name, 'twitter:') === 0) {
                $metaTags[] = [
                    'tag' => $prop ?: $name,
                    'content' => $meta->getAttribute('content')
                ];
            }
        }

        return [
            'links' => $socialLinks,
            'meta_tags' => $metaTags,
            'count' => count($socialLinks)
        ];
    }

    private function getJavaScript()
    {
        $scripts = [];
        foreach ($this->dom->getElementsByTagName('script') as $script) {
            $src = $script->getAttribute('src');
            if ($src) {
                $scripts[] = $src;
            } elseif ($script->nodeValue) {
                $scripts[] = 'inline script';
            }
        }
        return $scripts;
    }
}
