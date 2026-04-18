<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubdomainTraffic extends Model
{
    protected $table = 'subdomain_traffic';

    protected $fillable = [
        'user_id','domain','subdomain','channel','location_code','language_name','month_start',
        'pages','keywords','traffic','traffic_share_pct',
    ];
}