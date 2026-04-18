<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KeywordRankHistory extends Model
{
    protected $table = 'keyword_rank_history';

    protected $fillable = [
        'site_id',
        'keyword_id',
        'date',
        'rank_group',
        'rank_absolute',
        'url',
        'domain',
        'device',
        'location',
        'country_code',
    ];

    public function site()
    {
        return $this->belongsTo(KrtSite::class, 'site_id');
    }

    public function keyword()
    {
        return $this->belongsTo(SiteKeyword::class, 'keyword_id');
    }
}
