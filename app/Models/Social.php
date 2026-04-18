<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Social extends Model
{
    use HasFactory;

    protected $table = 'social';

    protected $fillable = [
        'id',
        'user_id',
        'facebook',
        'instagram',
        'twitter',
        'linkedin',
        'google_business_profile',
        'tiktok',
        'youtube',
    ];

    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
    ];

}
