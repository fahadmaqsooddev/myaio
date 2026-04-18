<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PagesReport extends Model
{
    protected $table = 'pages_reports';

    protected $fillable = [
        'user_id','domain','location_code','language_name','params_hash',
        'request_json','response_json','generation_ms','fetched_at','valid_until','version'
    ];

    protected $casts = [
        'request_json' => 'array',
        'response_json'=> 'array',
        'fetched_at'   => 'datetime',
        'valid_until'  => 'datetime',
   ];
}