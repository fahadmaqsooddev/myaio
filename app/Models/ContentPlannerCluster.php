<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentPlannerCluster extends Model
{
    protected $fillable = [
        'user_id',
        'keyword',
        'url',
        'country_code',
        'domain',
        'topics_count',
        'clusters_json',
        'common_words_json',
        'searched_on',
        'public_hash'
    ];

    protected $casts = [
        'searched_on' => 'datetime',
    ];
}
