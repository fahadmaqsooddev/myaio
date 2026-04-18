<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KeywordTracking extends Model
{
    use HasFactory;

    protected $table = 'keyword_tracking';

    protected $fillable = [
        'site_id',
        'keyword_site_id',
        'url',
        'date',
        'search_intent',
        'starting_position',
        'current_position',
        'historical',
        'serp_features',
        'search_volume',
        'location',
        'estimated_traffic',
    ];

    public function keywordData()
    {
        return $this->belongsTo(KrtSiteKeyword::class, 'keyword_site_id');
    }
}
