<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContentFreshnessAnalysis extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'content_quality_analysis_id',
        'url',
        'keyword',
        'your_publication_date',
        'your_freshness_status',
        'your_age_in_days',
        'average_serp_age_days',
        'serp_urls',
        'raw_analysis_result'
    ];

    protected $casts = [
        'your_publication_date' => 'date',
        'serp_urls' => 'array',
        'raw_analysis_result' => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function contentQualityAnalysis()
    {
        return $this->belongsTo(ContentQualityAnalysis::class);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
}
