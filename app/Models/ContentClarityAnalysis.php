<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContentClarityAnalysis extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'content_quality_analysis_id',
        'url',
        'keyword',
        'unnecessary_words_count',
        'unnecessary_words_matches',
        'pronoun_count',
        'pronoun_by_person',
        'word_salience_count',
        'salient_terms',
        'raw_analysis_result'
    ];

    protected $casts = [
        'unnecessary_words_matches' => 'array',
        'pronoun_by_person' => 'array',
        'salient_terms' => 'array',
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
