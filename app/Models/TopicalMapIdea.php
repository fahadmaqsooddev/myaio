<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopicalMapIdea extends Model
{
    protected $fillable = [
        'user_id',
        'topical_map_id',
        'category',
        'keyword',
        'title',
    ];
}
