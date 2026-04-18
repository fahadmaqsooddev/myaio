<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class RelatedKeywordCache extends Model
{
    use HasFactory;

    protected $table = 'related_keyword_caches';

    protected $fillable = [
        'user_id',
        'keyword',
        'country',
        'related_keywords',
        'api_source',
        'expires_at',
        'last_fetched_at'
    ];

    protected $casts = [
        'related_keywords' => 'array',
        'expires_at' => 'datetime',
        'last_fetched_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Get the user that owns the cache entry
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if the cache entry is expired
     */
    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    /**
     * Check if the cache entry is still valid (not expired)
     */
    public function isValid(): bool
    {
        return !$this->isExpired();
    }

    /**
     * Scope to get only valid (non-expired) cache entries
     */
    public function scopeValid($query)
    {
        return $query->where('expires_at', '>', now());
    }

    /**
     * Scope to get only expired cache entries
     */
    public function scopeExpired($query)
    {
        return $query->where('expires_at', '<=', now());
    }

    /**
     * Scope to get cache entries that need refresh (expired or will expire soon)
     */
    public function scopeNeedsRefresh($query, int $hoursBeforeExpiry = 24)
    {
        return $query->where('expires_at', '<=', now()->addHours($hoursBeforeExpiry));
    }

    /**
     * Find or create a cache entry for a keyword and country
     */
    public static function findOrCreateForKeyword(string $keyword, string $country, ?int $userId = null): self
    {
        return static::firstOrCreate(
            [
                'keyword' => $keyword,
                'country' => $country,
                'user_id' => $userId
            ],
            [
                'related_keywords' => [],
                'expires_at' => now()->addDays(7), // Default 7 days expiry
                'last_fetched_at' => now()
            ]
        );
    }

    /**
     * Update the cache with new related keywords
     */
    public function updateWithKeywords(array $relatedKeywords, string $apiSource = null): void
    {
        $this->update([
            'related_keywords' => $relatedKeywords,
            'api_source' => $apiSource,
            'expires_at' => now()->addDays(7),
            'last_fetched_at' => now()
        ]);
    }

    /**
     * Get the age of the cache in days
     */
    public function getAgeInDays(): int
    {
        return $this->last_fetched_at->diffInDays(now());
    }

    /**
     * Get the remaining validity period in days
     */
    public function getRemainingDays(): int
    {
        return max(0, $this->expires_at->diffInDays(now(), false));
    }
}
