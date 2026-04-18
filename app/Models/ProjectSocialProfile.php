<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectSocialProfile extends Model  // CHANGED: Class name from WebsiteSocialProfile to ProjectSocialProfile
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'project_id',  // CHANGED: From website_id to project_id
        'platform',
        'url',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Available social platforms.
     */
    const PLATFORMS = [
        'gbp' => 'GBP URL',
        'twitter' => 'Twitter URL',
        'facebook' => 'Facebook URL',
        'youtube' => 'Youtube Channel URL',
        'instagram' => 'Instagram URL',
        'linkedin' => 'Linkedin URL',
        'pinterest' => 'Pinterest URL',
        'crunchbase' => 'Crunchbase URL',
        'trustpilot' => 'Trustpilot URL',
        'googleplay' => 'Googleplay URL',
        'applestore' => 'Applestore URL',
        'yelp' => 'Yelp URL',
        'yellowpages' => 'Yellowpages URL',
        'wikipedia' => 'Wikipedia URL',
        'foursquare' => 'Foursquare URL',
        'bbb' => 'BBB URL',
        'tripadvisor' => 'Tripadvisor URL',
        'tiktok' => 'Tiktok URL',
        'dnb' => 'Dnb URL',
        'indeed' => 'Indeed URL',
        'g2' => 'G2 URL',
        'capterra' => 'Capterra URL',
    ];

    /**
     * Get the project that owns the social profile.  // CHANGED: Comment from website to project
     */
    public function project(): BelongsTo  // CHANGED: Method name from website() to project()
    {
        return $this->belongsTo(Project::class);  // CHANGED: From Website::class to Project::class
    }
}