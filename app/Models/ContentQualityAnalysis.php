<?php
// filepath: d:\laragon-8.2.3\www\myaio\app\Models\ContentQualityAnalysis.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContentQualityAnalysis extends Model
{
    use HasFactory;

    protected $table = 'content_quality_analyses';

    protected $fillable = [
        'user_id',
        'keyword',
        'url',
        'country_code',
        'language',
        'overall_score',
        'content_clarity',
        'factuality',
        'human_effort',
        'info_gain',
        'content_freshness',
        'user_intent',
        'entity_score',
        'context_flow',
        'numerical_score',
        'query_relevance',
        'readability',
        'seo_review_tools_response',
        'dataforseo_response',
        'openai_response',
        'analysis_status',
        'error_message',
        'analyzed_at',
        'share_token',
        'shared_at'
    ];

    protected $casts = [
        'overall_score' => 'decimal:2',
        'content_clarity' => 'decimal:2',
        'factuality' => 'decimal:2',
        'human_effort' => 'decimal:2',
        'info_gain' => 'decimal:2',
        'content_freshness' => 'decimal:2',
        'user_intent' => 'decimal:2',
        'entity_score' => 'decimal:2',
        'context_flow' => 'decimal:2',
        'numerical_score' => 'decimal:2',
        'query_relevance' => 'decimal:2',
        'readability' => 'decimal:2',
        'seo_review_tools_response' => 'json',
        'dataforseo_response' => 'json',
        'openai_response' => 'json',
        'analyzed_at' => 'datetime',
    ];

    protected $dates = [
        'analyzed_at',
        'shared_at',
        'created_at',
        'updated_at'
    ];

    /**
     * Get the user that owns the analysis
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope for completed analyses
     */
    public function scopeCompleted($query)
    {
        return $query->where('analysis_status', 'completed');
    }

    /**
     * Scope for user's analyses
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Generate and save a share token for this analysis
     */
    public function generateShareToken()
    {
        $this->share_token = bin2hex(random_bytes(32));
        $this->shared_at = now();
        $this->save();
        
        return $this->share_token;
    }

    /**
     * Find analysis by share token
     */
    public static function findByShareToken($token)
    {
        return static::where('share_token', $token)->first();
    }

    /**
     * Get the public share URL for this analysis
     */
    public function getShareUrl()
    {
        if (!$this->share_token) {
            $this->generateShareToken();
        }
        
        return url('/shared/content-quality/' . $this->share_token);
    }
}