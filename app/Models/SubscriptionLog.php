<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SubscriptionLog extends Model
{
    use HasFactory;

    protected $table = 'subscription_logs';

    protected $fillable = [
        'id',
        'user_id',
        'subscription_id',
        'action',
        'status',
        'message',
        'created_at',
    ];

    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
        'subscription_id' => 'integer',
    ];

    protected $dates = [
        'created_at',
    ];

}
