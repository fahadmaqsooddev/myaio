<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserApiQuota extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'api_provider',
        'quota_limit',
        'quota_used',
        'quota_reset_date'
    ];

    protected $casts = [
        'quota_limit' => 'integer',
        'quota_used' => 'integer',
        'quota_reset_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Get the user that owns the quota
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get remaining quota
     */
    public function getRemainingQuotaAttribute()
    {
        return max(0, $this->quota_limit - $this->quota_used);
    }

    /**
     * Get quota usage percentage
     */
    public function getUsagePercentageAttribute()
    {
        if ($this->quota_limit == 0) {
            return 0;
        }
        return round(($this->quota_used / $this->quota_limit) * 100, 2);
    }

    /**
     * Check if quota is exceeded
     */
    public function isExceeded()
    {
        return $this->quota_used >= $this->quota_limit;
    }

    /**
     * Check if quota needs reset
     */
    public function needsReset()
    {
        return $this->quota_reset_date && $this->quota_reset_date->isPast();
    }

    /**
     * Reset quota if needed
     */
    public function resetIfNeeded()
    {
        if ($this->needsReset()) {
            $this->quota_used = 0;
            $this->quota_reset_date = now()->addMonth();
            $this->save();
        }
    }

    /**
     * Increment usage
     */
    public function incrementUsage($amount = 1)
    {
        $this->resetIfNeeded();
        $this->increment('quota_used', $amount);
    }

    /**
     * Scope to filter by API provider
     */
    public function scopeForProvider($query, $provider)
    {
        return $query->where('api_provider', $provider);
    }
}
