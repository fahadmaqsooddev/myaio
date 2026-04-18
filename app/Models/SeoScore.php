<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SeoScore extends Model
{

    const STATUS_PENDING = 'pending';
    const STATUS_PROCESSING = 'processing';
    const STATUS_COMPLETED = 'completed';
    const STATUS_COMPLETED_WITH_ERRORS = 'completed_with_errors';
    const STATUS_PARTIAL_ANALYSIS = 'partial_analysis';
    const STATUS_FAILED = 'failed';
    const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'project_id',
        'site_score',
        'site_health',
        'total_pages_found',
        'pages_successfully_analyzed',
        'pages_failed',
        'healthy_pages',
        'pages_with_issues',
        'fixed_issues',
        'time_saved_minutes',
        'score_confidence',
        'status',
        'technical_average',
        'errors_total',
        'warnings_total',
        'crawler_issues_total',
        'crawler_critical_total',
        'crawler_major_total',
        'crawler_minor_total',
        'credits_used',
        'optimization_score',
        'status_for_job'
    ];

    protected $casts = [
        'site_score' => 'decimal:2',
        'score_confidence' => 'decimal:2',
        'technical_average' => 'decimal:2',
    ];

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isProcessing(): bool
    {
        return $this->status === self::STATUS_PROCESSING;
    }

    public function isCompleted(): bool
    {
        return in_array($this->status, [
            self::STATUS_COMPLETED,
            self::STATUS_COMPLETED_WITH_ERRORS,
            self::STATUS_PARTIAL_ANALYSIS
        ]);
    }

    public function isFailed(): bool
    {
        return $this->status === self::STATUS_FAILED;
    }

    public function isCancelled(): bool
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    public function scopeProcessing($query)
    {
        return $query->where('status', self::STATUS_PROCESSING);
    }

    public function scopeCompleted($query)
    {
        return $query->whereIn('status', [
            self::STATUS_COMPLETED,
            self::STATUS_COMPLETED_WITH_ERRORS,
            self::STATUS_PARTIAL_ANALYSIS
        ]);
    }

    public function scopeFailed($query)
    {
        return $query->where('status', self::STATUS_FAILED);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function pageScores(): HasMany
    {
        return $this->hasMany(SeoPageScore::class);
    }
}
