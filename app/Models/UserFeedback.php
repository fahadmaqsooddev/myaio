<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserFeedback extends Model
{
    use HasFactory;

    protected $table = 'user_feedback';

    protected $fillable = [
        'id',
        'user_id',
        'title',
        'details',
        'created_at',
        'fb_no',
        'image_url',
    ];

    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
        'fb_no' => 'integer',
    ];

    protected $dates = [
        'created_at',
    ];

}
