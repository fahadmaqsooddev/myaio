<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GMBAutomationPost extends Model
{
    protected $table = 'gmb_automation_posts';

    protected $fillable = [
        'user_id',
        'google_business_profile_id',
        'gbp_account_id',
        'gbp_location_id',
        'gmb_post_id',
        'gmb_post_name',
        'intent',
        'post_content',
        'target_keywords',
        'image_url',
        'image_record_id',
        'status',
        'gmb_response',
        'posted_at',
    ];

    protected $casts = [
        'gmb_response' => 'array',
        'posted_at' => 'datetime',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function googleBusinessProfile(): BelongsTo
    {
        return $this->belongsTo(GoogleBusinessProfile::class);
    }
}