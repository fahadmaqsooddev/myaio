<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KrtSiteKeyword extends Model
{
    use HasFactory;

    protected $table = 'krt_site_keywords';

    protected $fillable = [
        'site_id',
        'keyword',
        'position',
        'url',
        'device',
        'location',
        'country_code',
        'search_volume',
        'cpc',
        'tracked',
    ];

    /**
     * A keyword belongs to a site
     */
    public function site()
    {
        return $this->belongsTo(KrtSite::class, 'site_id');
    }

    public function trackings()
    {
        return $this->hasMany(KeywordTracking::class, 'keyword_site_id');
    }

    // get the latest tracking for this keyword
    public function latestTracking()
    {
        return $this->hasOne(KeywordTracking::class, 'keyword_site_id')
                    ->latest('date');
    }
}
