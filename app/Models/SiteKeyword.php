<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteKeyword extends Model
{
    protected $table='site_keywords';
    protected $fillable = [
        'site_id', 'keyword', 'position', 'url',
        'device', 'location', 'country_code'
    ];
}
