<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SerpstatKeywordsCache extends Model
{
    protected $table = 'serpstat_keywords_cache';

    protected $fillable = [
        'user_id','domain','se_code','page','size','sort','order','filters_hash','payload',
    ];

    protected $casts = [
        'payload' => 'array',
    ];
}