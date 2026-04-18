<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QueryRelevanceAnalysis extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'content_quality_analysis_id',
        'url',
        'keyword',
        'title_relevance_score',
        'headings_relevance_score',
        'overall_relevance_score',
        'page_title',
        'headings_data',
        'raw_analysis_result'
    ];

    protected $casts = [
        'headings_data' => 'array',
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
