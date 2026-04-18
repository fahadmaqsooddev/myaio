<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HumanEffortAnalysis extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'content_quality_analysis_id',
        'url',
        'keyword',
        'lists_count',
        'lists_data',
        'tables_count',
        'tables_data',
        'images_count',
        'images_data',
        'videos_count',
        'videos_data',
        'unique_schemas_count',
        'unique_schemas_data',
        'raw_analysis_result'
    ];

    protected $casts = [
        'lists_data'          => 'array',
        'tables_data'         => 'array',
        'images_data'         => 'array',
        'videos_data'         => 'array',
        'unique_schemas_data' => 'array',
        'raw_analysis_result' => 'array',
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
