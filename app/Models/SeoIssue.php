<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SeoIssue extends Model
{
    protected $fillable = [
        'seo_page_score_id',
        'project_id',
        'page_url',
        'type',
        'sub_type',
        'issue_type',
        'severity',
        'description',
        'source',
        'fixed',
        'fixed_at',
    ];

    protected $casts = [
        'fixed' => 'boolean',
        'fixed_at' => 'datetime',
    ];

    public function pageScore(): BelongsTo
    {
        return $this->belongsTo(SeoPageScore::class, 'seo_page_score_id');
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
