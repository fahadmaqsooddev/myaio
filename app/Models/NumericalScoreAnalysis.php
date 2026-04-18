<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NumericalScoreAnalysis extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'content_quality_analysis_id',
        'url',
        'keyword',
        'total_words',
        'numbers_found',
        'numerical_density',
        'numerical_score',
        'numbers_data',
        'raw_analysis_result'
    ];

    protected $casts = [
        'numerical_density' => 'decimal:2',
        'numbers_data' => 'array',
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
