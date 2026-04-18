<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;  // MISSING: Import for BelongsTo
use Illuminate\Database\Eloquent\Relations\HasOne;     // MISSING: Import for HasOne
use Illuminate\Database\Eloquent\Relations\HasMany;    // MISSING: Import for HasMany
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
   protected $fillable = [
        'name', 'url', 'website_id', 'status', 'project_type', 'user_id', 'project_status'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the crawl setting for the project.
     */
    public function crawlSetting(): HasOne  // ADDED: Return type hint
    {
        return $this->hasOne(ProjectCrawlSetting::class);
    }

    /**
     * Get the business for the project.
     */
    public function business(): HasOne  // ADDED: Return type hint
    {
        return $this->hasOne(Business::class);
    }

    /**
     * Get the settings for the project.
     */
    public function settings(): HasOne  // ADDED: Return type hint
    {
        return $this->hasOne(ProjectSetting::class);
    }

    /**
     * Get the social profiles for the project.
     */
    public function socialProfiles(): HasMany  // ADDED: Return type hint
    {
        return $this->hasMany(ProjectSocialProfile::class);
    }

    /**
     * Get the authorship for the project.
     */
    public function authorship(): HasOne  // ADDED: Return type hint
    {
        return $this->hasOne(ProjectAuthorship::class);
    }

    public function seoScores()
{
    return $this->hasMany(SeoScore::class);
}
}
