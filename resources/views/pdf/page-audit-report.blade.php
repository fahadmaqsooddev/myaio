<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>SEO Report – {{ $audit->title }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size:12px; color:#111; }
        h1,h2 { color:#1E3A8A; margin-bottom:4px; }
        .section { margin-bottom:25px; }
        table { width:100%; border-collapse:collapse; margin-top:8px; }
        th,td { border:1px solid #ccc; padding:5px; font-size:11px; }
        th { background:#f3f4f6; }
        .good  { background:#D1FAE5; color:#065F46; }
        .warn  { background:#FEF9C3; color:#92400E; }
        .poor  { background:#FEE2E2; color:#991B1B; }
    </style>
</head>
<body>

<h1>{{ $audit->title }}</h1>
<p><strong>Meta Description:</strong> {{ $audit->description ?? 'No description found.' }}</p>

{{-- ===== CONTENT METRICS ===== --}}
<div class="section">
    <h2>Content Metrics</h2>
    <p>Content Score: {{ $content_metrics->content_score }}</p>
    <p>Average Content Score: {{ $avgContentScore }}</p>
    <p>Word Count: {{ $pageWordCount }} (avg {{ $avgWordCount }})</p>
    <p>Readability: {{ $readability }} (avg {{ $avgReadability }})</p>
</div>

{{-- ===== SUMMARY METRICS ===== --}}
<div class="section">
    <h2>Summary Metrics</h2>
    <ul>
        <li>Technical score: {{ $audit->tech_score }}</li>
        <li>Domain Rating : {{ $audit->domain_rating }}</li>
        <li>Page Referring Domain : {{ $audit->page_ref_domains }}</li>
        <li>Desktop PSI: {{ $desktop ? round($desktop*100) : 'N/A' }}</li>
        <li>Mobile PSI: {{ $mobile ? round($mobile*100) : 'N/A' }}</li>
    </ul>
</div>

{{-- ===== PAGE STRUCTURE ===== --}}
@if($structure)
<div class="section">
    <h2>Page Structure</h2>
    <table>
        <tr><th>Element</th><th>Value</th><th>Status</th></tr>
        <tr class="{{ $structure->keyword_in_title >= 1 ? 'good' : 'poor' }}">
            <td>Keywords in Title</td>
            <td>{{ $structure->keyword_in_title }}</td>
            <td>{{ $structure->keyword_in_title >= 1 ? 'Good' : 'Needs Improvement' }}</td>
        </tr>
        <tr class="{{ $structure->keyword_in_h1 >= 1 ? 'good' : 'poor' }}">
            <td>Keywords in H1</td>
            <td>{{ $structure->keyword_in_h1 }}</td>
            <td>{{ $structure->keyword_in_h1 >= 1 ? 'Good' : 'Missing Keyword' }}</td>
        </tr>
        <!-- ✅ New Row: Keywords in Headings (H2–H6) -->
        <tr class="{{ $structure->keyword_in_headings >= 3 ? 'good' : 'warn' }}">
            <td>Keywords in Headings (H2–H6)</td>
            <td>{{ $structure->keyword_in_headings }}</td>
            <td>{{ $structure->keyword_in_headings >= 3 ? 'Good' : 'Could Use More Keywords' }}</td>
        </tr>
        <!-- ✅ End New Row -->
        <tr class="{{ $structure->keyword_in_body >= 130 ? 'good' : 'warn' }}">
            <td>Keywords in Body</td>
            <td>{{ $structure->keyword_in_body }}</td>
            <td>{{ $structure->keyword_in_body >= 130 ? 'Good' : 'Could be Higher' }}</td>
        </tr>
        <tr class="{{ $structure->strong_b_tags >= 20 ? 'good' : 'warn' }}">
            <td>Strong / Bold Tags</td>
            <td>{{ $structure->strong_b_tags }}</td>
            <td>{{ $structure->strong_b_tags >= 20 ? 'Good' : 'Low' }}</td>
        </tr>
        <tr class="
            @if($structure->keyword_density < 4.5) poor
            @elseif($structure->keyword_density > 8.4) warn
            @else good @endif">
            <td>Keyword Density (%)</td>
            <td>{{ number_format($structure->keyword_density, 2) }}</td>
            <td>
                @if($structure->keyword_density < 4.5)
                    Too Low
                @elseif($structure->keyword_density > 8.4)
                    Too High
                @else
                    Perfect Range
                @endif
            </td>
        </tr>
    </table>
</div>
@endif


{{-- ===== META TAGS ===== --}}
@if($meta)
<div class="section">
    <h2>Meta Tags</h2>
    <table>
        <tr><th>Tag</th><th>Value</th></tr>
        <tr><td>Title</td><td>{{ $meta->title ?? 'N/A' }}</td></tr>
        <tr><td>Description</td><td>{{ $meta->meta_description ?? 'N/A' }}</td></tr>
        <tr><td>Canonical</td><td>{{ $meta->canonical_tag ?? 'N/A' }}</td></tr>
        <tr><td>Robots Meta</td><td>{{ $meta->robots_meta_tag_status ?? 'N/A' }}</td></tr>
        <tr><td>Sitemap</td><td>{{ $meta->sitemap_status ?? 'N/A' }}</td></tr>
    </table>
</div>
@endif

{{-- ===== MEDIA SUMMARY ===== --}}
<div class="section">
    <h2>Rich Media Tags</h2>
    <table>
        <tr>
            <th>Type</th>
            <th>Count</th>
        </tr>
        <tr>
            <td>Images</td>
            <td>{{ $images->count() ?? 0 }}</td>
        </tr>
        <tr>
            <td>Videos</td>
            <td>{{ $videos->count() ?? 0 }}</td>
        </tr>
        <tr>
            <td>Iframes</td>
            <td>{{ $iframes->count() ?? 0 }}</td>
        </tr>
          <tr>
            <td>External Links</td>
            <td>{{ $external->count() ?? 0 }}</td>
        </tr>
        <tr>
            <td>Internal Links</td>
            <td>{{ $internal->count() ?? 0 }}</td>
        </tr>
        <tr>
            <td>Schemas</td>
            <td>{{ $schemas->count() ?? 0 }}</td>
        </tr>
         <tr>
            <td>Social</td>
            <td>{{ $social->count() ?? 0 }}</td>
        </tr>
        <tr>
            <td>JavaScript Files</td>
            <td>{{ $javascript->count() ?? 0 }}</td>
        </tr>
    </table>
</div>


{{-- ===== COMPETITOR TABLE ===== --}}
<div class="section">
    <h2>Competitor Performance</h2>
    @if($competitorData->isEmpty())
        <p><em>No competitor data found.</em></p>
    @else
    <table>
        <thead>
        <tr>
            <th>Pos</th>
            <th>Title</th>
            <th>URL</th>
            <th>Content Score</th><th>Word Count</th><th>Readability</th><th>Domain Rating</th>
        </tr>
        </thead>
        <tbody>
        @foreach($competitorData as $key=>$row)
            <tr>
                <td>{{ $row->position }}</td>
                <td>{{ $row->competitor_name }}</td>
                <td><a href="{{ $row->competitor_url }}">{{ $row->competitor_url }}</a></td>
                <td>{{ $row->content_score }}</td>
                <td>{{ $row->word_count }}</td>
                <td>{{ $row->readability }}</td>
                <td>{{ $row->domain_rating }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    @endif
</div>

{{-- ===== PEOPLE ALSO ASK ===== --}}
<div class="section">
    <h2>People Also Ask</h2>
    @forelse($questions as $q)
        <p>- {{ $q->question }} (SV: {{ number_format($q->search_volume) }}, CPC: ${{ number_format($q->cpc,2) }})</p>
    @empty
        <p><em>No “People Also Ask” questions found.</em></p>
    @endforelse
</div>

{{-- ===== INLINKS ===== --}}
<div class="section">
    <h2>Recommended Inlinks</h2>
    @if($inlinks->isEmpty())
        <p>No inlink recommendations found.</p>
    @else
        <table>
            <tr><th>#</th><th>Inlinking Page</th><th>Is Linking</th></tr>
            @foreach($inlinks as $i=>$link)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td><a href="{{ $link->inlinking_page }}">{{ $link->inlinking_page }}</a></td>
                    <td>{{ $link->is_linking ? 'Yes' : 'No' }}</td>
                </tr>
            @endforeach
        </table>
    @endif
</div>

{{-- ===== OUTLINKS ===== --}}
<div class="section">
    <h2>Recommended Outlinks</h2>
    @if($outlinks->isEmpty())
        <p>No outlink recommendations found.</p>
    @else
        <table>
            <tr><th>#</th><th>Outlinking Page</th><th>Is Linking</th></tr>
            @foreach($outlinks as $i=>$link)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td><a href="{{ $link->outlinking_page }}">{{ $link->outlinking_page }}</a></td>
                    <td>{{ $link->is_linking ? 'Yes' : 'No' }}</td>
                </tr>
            @endforeach
        </table>
    @endif
</div>

<p style="font-size:10px; margin-top:40px;">Report generated on {{ now()->format('M d, Y') }}</p>

</body>
</html>
