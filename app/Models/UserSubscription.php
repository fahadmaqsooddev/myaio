<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserSubscription extends Model
{
    use HasFactory;

    protected $table = 'user_subscriptions';

    protected $fillable = [
        'id',
        'user_id',
        'plan_id',
        'is_annual',
        'trial_used',
        'start_trial_date',
        'end_trial_date',
        'start_date',
        'end_date',
        'remaining_images',
        'remaining_videos',
        'remaining_seo_reports',
        'remaining_ppc_reports',
        'remaining_todo',
        'trial_remaining_images',
        'trial_remaining_videos',
        'trial_remaining_seo_reports',
        'trial_remaining_ppc_reports',
        'trial_remaining_todo',
        'status',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
        'plan_id' => 'integer',
        'is_annual' => 'integer',
        'trial_used' => 'integer',
        'remaining_images' => 'integer',
        'remaining_videos' => 'integer',
        'remaining_seo_reports' => 'integer',
        'remaining_ppc_reports' => 'integer',
        'remaining_todo' => 'integer',
        'trial_remaining_images' => 'integer',
        'trial_remaining_videos' => 'integer',
        'trial_remaining_seo_reports' => 'integer',
        'trial_remaining_ppc_reports' => 'integer',
        'trial_remaining_todo' => 'integer',
    ];

    protected $dates = [
        'start_trial_date',
        'end_trial_date',
        'start_date',
        'end_date',
        'created_at',
        'updated_at',
    ];

}
