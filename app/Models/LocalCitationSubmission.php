<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LocalCitationSubmission extends Model
{
    use HasFactory;

    protected $table = 'local_citation_submissions';

    protected $fillable = [
        'order_id',
        'aggregator_name',
        'live_url',
        'status',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $attributes = [
        'status' => 'pending',
    ];

    /**
     * Get the order that owns the submission.
     */
    public function order()
    {
        return $this->belongsTo(LocalCitationOrder::class, 'order_id', 'order_id');
    }

    /**
     * Check if submission is live.
     */
    public function isLive()
    {
        return $this->status === 'live';
    }

    /**
     * Check if submission is in progress.
     */
    public function isInProgress()
    {
        return $this->status === 'in_progress';
    }

    /**
     * Check if submission is pending.
     */
    public function isPending()
    {
        return $this->status === 'pending';
    }

    /**
     * Scope to get live submissions.
     */
    public function scopeLive($query)
    {
        return $query->where('status', 'live');
    }

    /**
     * Scope to get pending submissions.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope to get in-progress submissions.
     */
    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    /**
     * Get the status label (for display).
     */
    public function getStatusLabelAttribute()
    {
        return ucfirst(str_replace('_', ' ', $this->status));
    }

    /**
     * Check if the submission has a live URL.
     */
    public function hasLiveUrl()
    {
        return ! empty($this->live_url);
    }

    public function isExpired(): bool
    {
        return $this->status === 'expired';
    }

    public function scopeExpired($query)
    {
        return $query->where('status', 'expired');
    }

}
