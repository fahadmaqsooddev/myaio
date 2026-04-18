<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoricalTraffic extends Model
{
    protected $table = 'historical_traffic';

    protected $fillable = [
        'site_id',
        'keyword_id',
        'year',
        'month',
        'search_volume',
        'estimated_daily',
        'competition',
        'cpc',
        'currency',
    ];
}
