<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Notification extends Model
{
    use HasFactory;

    protected $table = 'notification';

    protected $fillable = [
        'id',
        'user_id',
        'title',
        'details',
        'created_at',
        'updated_at',
        'notification_type',
        'module_id',
    ];

    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
        'module_id' => 'integer',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
    ];

}
