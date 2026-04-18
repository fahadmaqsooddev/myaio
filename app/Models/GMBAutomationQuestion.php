<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GMBAutomationQuestion extends Model
{
    protected $table = 'gmb_automation_questions';

    protected $fillable = [
        'user_id',
        'google_business_profile_id',
        'gbp_account_id',
        'gbp_location_id',
        'gmb_question_id',
        'gmb_question_name',
        'question_text',
        'target_keywords',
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

    public function answers(): HasMany
    {
        return $this->hasMany(GMBAutomationAnswer::class, 'question_id');
    }
}