<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SerpstatCompetitorsCache extends Model
{
    protected $table = 'serpstat_competitors_cache';

    protected $fillable = [
        'user_id','kind','domain','se_code','page','size','payload',
    ];

    protected $casts = [
        'payload' => 'array',
    ];
}
