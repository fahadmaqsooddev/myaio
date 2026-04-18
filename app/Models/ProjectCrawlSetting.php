<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectCrawlSetting extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'project_id',
        'pages_to_crawl',
        'crawl_frequency',
        'js_rendering',
        'user_agent',
        'crawl_criteria',
        'crawl_speed',
        'url_exclusions',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'pages_to_crawl' => 'integer',
        'js_rendering' => 'boolean',
        'crawl_criteria' => 'boolean',
        'crawl_speed' => 'integer',
        'url_exclusions' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Available standard crawl frequencies.
     */
    const CRAWL_FREQUENCIES = [
        'daily',
        'weekly', 
        'monthly',
        'never'
    ];

    /**
     * Available user agents.
     */
    const USER_AGENTS = [
        'searchatlas',
        'google_chrome_desktop',
        'google_mobile_desktop',
        'bing_bot_desktop',
        'bing_mobile_desktop',
    ];

    /**
     * Get the project that owns the crawl setting.
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Check if crawl frequency is valid.
     * Can be standard frequency or numeric value for custom days.
     */
    public static function isValidCrawlFrequency($frequency): bool
    {
        // Check if it's a standard frequency
        if (in_array($frequency, self::CRAWL_FREQUENCIES)) {
            return true;
        }

        // Check if it's a numeric value for custom days (1-365)
        if (is_numeric($frequency) && $frequency >= 1 && $frequency <= 365) {
            return true;
        }

        return false;
    }

    /**
     * Check if user agent is valid.
     */
    public static function isValidUserAgent($userAgent): bool
    {
        return in_array($userAgent, self::USER_AGENTS);
    }

    /**
     * Get crawl frequency in days.
     */
    public function getCrawlFrequencyDaysAttribute(): ?int
    {
        return match($this->crawl_frequency) {
            'daily' => 1,
            'weekly' => 7,
            'monthly' => 30,
            'never' => null,
            default => is_numeric($this->crawl_frequency) ? (int)$this->crawl_frequency : null
        };
    }
}