<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KrtSite extends Model
{
    protected $table = 'krt_sites';
    protected $fillable = [
        'user_id',
        'website',
        'type',
        'google_business',
        'name',
        'description',
        'language',
        'location',
        'country_code',
        'refresh_interval',
    ];
}
