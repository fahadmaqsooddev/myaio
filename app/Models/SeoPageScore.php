<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SeoPageScore extends Model
{
    protected $fillable = [
        'seo_score_id',
        'project_id',
        'url',
        'type',
        'priority',
        'weight',
        'score',
        'technical_score',
        'content_errors',
        'content_warnings',
        'crawler_issues',
        'crawler_critical',
        'crawler_major',
        'crawler_minor',
        'keyword_used',
        'api_response_technical',
        'api_response_content',
        'deploy_status',
        'indexing',
        'rapid_url_project_id',
        'rapid_url_date'
    ];

    protected $casts = [
        'weight' => 'decimal:2',
        'score' => 'decimal:2',
        'technical_score' => 'decimal:2',
        'api_response_technical' => 'json',
        'api_response_content' => 'json',
    ];

    public function seoScore(): BelongsTo
    {
        return $this->belongsTo(SeoScore::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function issues(): HasMany
    {
        return $this->hasMany(SeoIssue::class);
    }
}
