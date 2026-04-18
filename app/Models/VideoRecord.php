<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class VideoRecord extends Model
{
    use HasFactory;

    protected $table = 'video_record';

    protected $fillable = [
        'id',
        'video_name',
        'video_url',
        'created_at',
        'user_id',
        'outline_video',
    ];

    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
    ];

    protected $dates = [
        'created_at',
    ];

}
