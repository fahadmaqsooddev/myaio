<?php

namespace App\Http\Controllers\Api\SiteMatrix;

use App\Http\Controllers\Controller;
use App\Services\DataForSeoClient;
use Illuminate\Http\Request;

class SiteExplorerController extends Controller
{
    public function explore(Request $request, DataForSeoClient $dfs)
    {
        $data = $request->validate([
            'domain'        => 'required|string',
            'pages'         => 'array',           // array of full URLs to “similar pages”
            'include'       => 'array',           // flags: whois, domain_backlinks
            'include.whois' => 'boolean',
            'include.domain_backlinks' => 'boolean',
        ]);

        $domain = $data['domain'];
        $pages  = $data['pages'] ?? [];

        // 1) WHOIS overview (optional)
        $whois = null;
        if (($data['include']['whois'] ?? false) === true) {
            // You can pass filters/limits inside task if you need
            $whois = $dfs->whoisOverview(['limit' => 1]);
        }

        // 2) On-page metrics for provided URLs (title, status, meta, headings…)
        $onPage = [];
        if (!empty($pages)) {
            $onPage = $dfs->onPageInstant($pages);
        }

        // 3) Backlink summary per URL (and optional domain-level)
        $perUrlBacklinks = [];
        if (!empty($pages)) {
            $perUrlBacklinks = $dfs->backlinksSummary($pages);
        }

        $domainBacklinks = null;
        if (($data['include']['domain_backlinks'] ?? false) === true) {
            $domainBacklinks = $dfs->backlinksSummary(["https://{$domain}/"]);
        }

        // Shape a concise response your UI can render
        return response()->json([
            'domain'  => $domain,
            'counts'  => [
                'pages_requested' => count($pages),
            ],
            'whois_overview' => $whois,              // optional
            'domain_backlinks_summary' => $domainBacklinks, // optional
            'pages' => $this->mergePerPage($pages, $onPage, $perUrlBacklinks),
        ]);
    }

    /** Merge on-page + backlinks by URL for easy consumption */
    protected function mergePerPage(array $urls, array $onPage, array $backlinks): array
    {
        // Build indexed maps by target/url found in DFS payloads
        $byUrl = [];
        foreach ($urls as $u) $byUrl[$u] = ['url' => $u];

        // try to locate DFS results safely
        $onPageResults = $onPage['tasks'][0]['result'] ?? [];
        foreach ($onPageResults as $r) {
            $u = $r['items'][0]['url'] ?? null;
            if ($u && isset($byUrl[$u])) {
                $byUrl[$u]['on_page'] = $r['items'][0] ?? $r;
            }
        }

        $bkTasks = $backlinks['tasks'] ?? [];
        foreach ($bkTasks as $t) {
            $result = $t['result'][0] ?? null;
            $target = $result['target'] ?? ($t['data']['api'] ?? null); // fallback
            $target = $result['target'] ?? $t['data']['target'] ?? null;
            if ($target && isset($byUrl[$target])) {
                $byUrl[$target]['backlinks_summary'] = $result;
            }
        }

        return array_values($byUrl);
    }
}
