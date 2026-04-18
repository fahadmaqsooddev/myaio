<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GMBAutomationAnswer extends Model
{
    protected $table = 'gmb_automation_answers';

    protected $fillable = [
        'user_id',
        'google_business_profile_id',
        'question_id',
        'gbp_account_id',
        'gbp_location_id',
        'gmb_answer_id',
        'gmb_answer_name',
        'answer_text',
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

    public function question(): BelongsTo
    {
        return $this->belongsTo(GMBAutomationQuestion::class, 'question_id');
    }
}