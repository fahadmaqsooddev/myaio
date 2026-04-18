<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KmlStatus extends Model
{
    protected $table = 'kml_status';

    protected $fillable = [
        's3_uri',
        'uploaded_to_mymaps',
        'business_info',
    ];

    protected $casts = [
        'uploaded_to_mymaps' => 'boolean',
    ];
}
