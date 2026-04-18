<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AxonAdminVideogetvoice extends Model
{
    use HasFactory;

    protected $table = 'axonAdmin_videogetvoice';

    protected $fillable = [
        'id',
        'name',
        'language_code',
        'quality',
        'gender',
        'country',
        'audio_sample',
        'created_at',
    ];

    protected $casts = [
        'id' => 'integer',
    ];

    protected $dates = [
        'created_at',
    ];

}
