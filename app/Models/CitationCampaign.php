<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CitationCampaign extends Model
{
    use HasFactory;

    protected $table = 'citation_campaigns';

    protected $fillable = [
        'profile_id',
        'brightlocal_campaign_id',
        'brightlocal_location_id',
        'business_name',
        'publishers',
        'status',
        'email_alerts',
        'search_completed_at',
        'confirmed_at',
    ];

    protected $casts = [
        'publishers' => 'array',
        'email_alerts' => 'array',
        'search_completed_at' => 'datetime',
        'confirmed_at' => 'datetime',
    ];

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }
}