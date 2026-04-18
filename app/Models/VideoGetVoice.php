<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class VideoGetVoice extends Model
{
    use HasFactory;

    protected $table = 'video_get_voice';

    protected $fillable = [
        'id',
        'language_code',
        'quality',
        'gender',
        'audio_sample',
        'created_at',
        'country',
        'name',
    ];

    protected $casts = [
        'id' => 'integer',
    ];

    protected $dates = [
        'created_at',
    ];

}
