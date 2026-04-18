<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FactualityAnalysis extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'content_quality_analysis_id',
        'url',
        'keyword',
        'total_triples_count',
        'total_triples',
        'eav_triples_count',
        'eav_triples',
        'spo_triples_count',
        'spo_triples',
        'numerical_triples_count',
        'numerical_triples',
        'semantic_triples_count',
        'semantic_triples',
        'raw_analysis_result'
    ];

    protected $casts = [
        'total_triples' => 'array',
        'eav_triples' => 'array',
        'spo_triples' => 'array',
        'numerical_triples' => 'array',
        'semantic_triples' => 'array',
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
