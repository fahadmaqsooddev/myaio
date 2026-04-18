<?php

namespace App\Http\Controllers\Api\SiteMatrix;

use App\Http\Controllers\Controller;
use App\Services\DataForSeoClient;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class KeywordsReportController extends Controller
{
    /** ---- Helpers ------------------------------------------------------- */

    private function buildFilterExpr(?int $minVol, ?int $maxRank, array $brandTerms, string $brandMode)
    {
        $expr = [];
        $append = function ($part) use (&$expr) { if ($expr) $expr[] = 'and'; $expr[] = $part; };

        if ($minVol !== null)  $append(["keyword_data.keyword_info.search_volume", ">", (int)$minVol]);
        if ($maxRank !== null) $append(["ranked_serp_element.serp_item.rank_group", "<=", (int)$maxRank]);

        if ($brandTerms && $brandMode !== 'any') {
            $or = null;
            foreach ($brandTerms as $t) {
                $t = trim($t); if ($t === '') continue;
                $cond = ["keyword_data.keyword", "ilike", "%{$t}%"];
                $or = $or === null ? $cond : [$or, "or", $cond];
            }
            if ($or !== null) $append($brandMode === 'branded' ? $or : ["not", $or]);
        }
        return $expr ?: null;
    }

    /** very light heuristic classifier -> N/I/C/T */
    private function classifyIntent(string $kw, string $brandStem): array
    {
        $s = strtolower($kw);

        // Navigational if contains brand or login/etc.
        $navTokens = ['login','log in','signin','sign in','dashboard','pricing','support','contact'];
        $isNav = str_contains($s, $brandStem) || collect($navTokens)->some(fn($t) => str_contains($s,$t));
        if ($isNav) return ['code' => 'N', 'label' => 'Navigational'];

        // Transactional words
        $txTokens = ['buy','price','pricing','quote','download','hire','get','near me'];
        if (collect($txTokens)->some(fn($t)=>str_contains($s,$t)))
            return ['code'=>'T','label'=>'Transactional'];

        // Commercial investigation
        $ciTokens = ['best','top','vs','versus','compare','alternatives','reviews','software','tools','companies'];
        if (collect($ciTokens)->some(fn($t)=>str_contains($s,$t)))
            return ['code'=>'C','label'=>'Commercial'];

        // Informational cues
        $infTokens = ['how','what','why','guide','tips','ideas','examples','meaning','definition'];
        if (collect($infTokens)->some(fn($t)=>str_contains($s,$t)))
            return ['code'=>'I','label'=>'Informational'];

        return ['code' => 'I', 'label' => 'Informational'];
    }

    private function serpUrl(string $kw, int $locationCode, string $languageName): string
    {
        // Minimal mapper: 2840 (US) -> gl=us; English -> hl=en
        $gl = $locationCode === 2840 ? 'us' : 'us';
        $hl = strtolower(substr($languageName,0,2)) === 'en' ? 'en' : 'en';
        return 'https://www.google.com/search?q=' . urlencode($kw) . "&num=100&pws=0&gl={$gl}&hl={$hl}";
    }

    private function extractPrevRank(array $it)
    {
        // Try a few likely places; return null if not present
        return Arr::get($it, 'ranked_serp_element.serp_item.previous_rank_group')
            ?? Arr::get($it, 'ranked_serp_element.previous_rank_group')
            ?? Arr::get($it, 'ranked_serp_element.serp_item.previous_rank_absolute')
            ?? Arr::get($it, 'previous_rank_group');
    }

    /** Enrich KD for up to $max keywords using keywords_data.keyword_difficulty */
    private function enrichKeywordDifficulty(DataForSeoClient $dfs, array $keywords, int $locationCode, string $languageName, int $max = 100): array
    {
        $keywords = array_values(array_unique(array_slice($keywords, 0, $max)));
        if (!$keywords) return [];

        // one task per keyword (simplest & most compatible)
        $tasks = [];
        foreach ($keywords as $kw) {
            $tasks[] = [
                'keyword'       => $kw,
                'location_code' => $locationCode,
                'language_name' => $languageName,
            ];
        }

        $res = $dfs->postRaw('/v3/keywords_data/google/keyword_difficulty/live', json_encode($tasks))->json();
        $map = [];
        foreach (Arr::get($res,'tasks',[]) as $t) {
            $r = Arr::get($t,'result.0',[]);
            $kw = Arr::get($r,'keyword');
            $kd = Arr::get($r,'keyword_difficulty');
            if ($kw !== null) $map[$kw] = $kd;
        }
        return $map;
    }

    /** ---- Endpoint ------------------------------------------------------ */
    public function keywords(Request $req, DataForSeoClient $dfs)
    {
        $data = $req->validate([
            'domain'         => 'required|string',
            'location_code'  => 'integer',
            'language_name'  => 'string',
            'limit'          => 'integer|min:1|max:1000',
            'offset'         => 'integer|min:0',
            'only_organic'   => 'boolean',
            'min_volume'     => 'integer|min:0',
            'max_rank'       => 'integer|min:1|max:100',
            'brand_terms'    => 'array',
            'brand_terms.*'  => 'string',
            'branded_mode'   => 'in:any,branded,non_branded',
            // extras
            'order_by'       => 'string|in:rank_asc,rank_desc,volume_desc,volume_asc,cpc_desc,cpc_asc',
            'include_kd'     => 'boolean',
            'kd_max'         => 'integer|min:1|max:200',
        ]);

        // normalize target & brand stem
        $target = strtolower(trim($data['domain']));
        $target = preg_replace('~^https?://~i', '', $target);
        $target = rtrim($target, '/');
        $brandStem = explode('.', $target)[0]; // e.g., "podium" from podium.com

        $locationCode = $data['location_code'] ?? 2840;
        $languageName = $data['language_name'] ?? 'English';
        $limit        = $data['limit'] ?? 100;
        $offset       = $data['offset'] ?? 0;
        $onlyOrganic  = $data['only_organic'] ?? true;
        $minVol       = $data['min_volume'] ?? null;
        $maxRank      = $data['max_rank'] ?? null;
        $brandTerms   = array_filter($data['brand_terms'] ?? []);
        if (!$brandTerms) $brandTerms = [$brandStem];
        $brandMode    = $data['branded_mode'] ?? 'any';
        $includeKd    = $data['include_kd'] ?? true;
        $kdMax        = $data['kd_max'] ?? 100;

        // order_by mapping
        $orderMap = [
            'rank_asc'    => 'ranked_serp_element.serp_item.rank_group,asc',
            'rank_desc'   => 'ranked_serp_element.serp_item.rank_group,desc',
            'volume_desc' => 'keyword_data.keyword_info.search_volume,desc',
            'volume_asc'  => 'keyword_data.keyword_info.search_volume,asc',
            'cpc_desc'    => 'keyword_data.keyword_info.cpc,desc',
            'cpc_asc'     => 'keyword_data.keyword_info.cpc,asc',
        ];
        $orderBy = isset($data['order_by']) ? [$orderMap[$data['order_by']]] : null;

        // filters
        $filtersExpr = $this->buildFilterExpr($minVol, $maxRank, $brandTerms, $brandMode);

        // ranked_keywords request
        $task = [
            'target'        => $target,
            'location_code' => $locationCode,
            'language_name' => $languageName,
            'item_types'    => $onlyOrganic ? ['organic'] : ['organic','paid'],
            'limit'         => $limit,
            'offset'        => $offset,
        ];
        if ($orderBy)    $task['order_by'] = $orderBy;
        if ($filtersExpr) $task['filters'] = $filtersExpr;

        $payload = [ $task ];
        $resp = $dfs->postRaw('/v3/dataforseo_labs/google/ranked_keywords/live', json_encode($payload));
        $json = $resp->json();

        $task0 = Arr::get($json,'tasks.0',[]);
        $res0  = Arr::get($task0,'result.0',[]);
        $items = Arr::get($res0,'items',[]);
        $total = (int)Arr::get($res0,'total_count',0);

        if (!$items) {
            return response()->json([
                'domain'=>$target,'location_code'=>$locationCode,'language_name'=>$languageName,
                'limit'=>$limit,'offset'=>$offset,'count'=>0,'total_count'=>$total,'keywords'=>[],
                'upstream'=>[
                    'status_code'=>Arr::get($json,'status_code'),
                    'status_message'=>Arr::get($json,'status_message'),
                    'task_code'=>Arr::get($task0,'status_code'),
                    'task_message'=>Arr::get($task0,'status_message'),
                ],
                'debug_payload'=>$payload,
            ]);
        }

        // Optional KD enrichment
        $kdMap = [];
        if ($includeKd) {
            $kwList = array_values(array_unique(array_map(fn($it)=>Arr::get($it,'keyword_data.keyword'), $items)));
            try { $kdMap = $this->enrichKeywordDifficulty($dfs, $kwList, $locationCode, $languageName, $kdMax); }
            catch (\Throwable $e) { $kdMap = []; } // best-effort
        }

        // Shape rows
        $rows = [];
        foreach ($items as $it) {
            $kw     = Arr::get($it,'keyword_data.keyword');
            $vol    = Arr::get($it,'keyword_data.keyword_info.search_volume');
            $cpc    = Arr::get($it,'keyword_data.keyword_info.cpc');
            $comp   = Arr::get($it,'keyword_data.keyword_info.competition');
            $rank   = Arr::get($it,'ranked_serp_element.serp_item.rank_group');
            $prev   = $this->extractPrevRank($it);
            $diff   = ($prev !== null && $rank !== null) ? ($rank - $prev) : null; // negative means improved

            $urlRel = Arr::get($it,'ranked_serp_element.serp_item.relative_url');
            $urlAbs = Arr::get($it,'ranked_serp_element.serp_item.url');
            $url    = $urlAbs ?: ($urlRel ? "https://{$target}{$urlRel}" : null);

            $etv    = Arr::get($it,'ranked_serp_element.etv') ?? Arr::get($it,'etv');

            // try to collect known serp feature flags if present
            $sfRaw  = Arr::get($it,'ranked_serp_element.serp_item.serp_features',[]);
            if (!is_array($sfRaw)) $sfRaw = [];
            $features = [];
            foreach ($sfRaw as $k=>$v) if ($v === true) $features[] = $k;

            $intent = $this->classifyIntent($kw, $brandStem);
            $kd     = $kdMap[$kw] ?? null;

            $rows[] = [
                'keyword'        => $kw,
                'intent_code'    => $intent['code'],
                'intent_label'   => $intent['label'],
                'prev'           => $prev,
                'curr'           => $rank,
                'diff'           => $diff,                 // negative = moved up; positive = dropped
                'traffic'        => $etv,                 // ETV (estimated monthly traffic)
                'search_volume'  => $vol,
                'cpc'            => $cpc,
                'competition'    => $comp,
                'kd'             => $kd,                  // Keyword Difficulty (0-100), when available
                'url'            => $url,
                'serp_features'  => $features,            // e.g., ["featured_snippet","sitelinks"]
                'serp_link'      => $this->serpUrl($kw, $locationCode, $languageName),
            ];
        }

        $count = count($rows);
        $hasMore = ($offset + $count) < $total;

        return response()->json([
            'domain'        => $target,
            'location_code' => $locationCode,
            'language_name' => $languageName,
            'limit'         => $limit,
            'offset'        => $offset,
            'count'         => $count,
            'total_count'   => $total,
            'has_more'      => $hasMore,
            'next_offset'   => $hasMore ? $offset + $count : null,
            'keywords'      => $rows,
        ]);
    }
}
