<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoogleBusinessProfile extends Model
{
    protected $table = 'google_business_profiles';
    
    protected $fillable = [
        'profile_id',
        'location_id',
        'account_id',
        'place_id',
        'name',
        'formatted_address',
        'formatted_phone_number',
        'website',
        'latitude',
        'longitude',
        'google_maps_url',
        'is_service_area',
        'gmb_category'
    ];
    
    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'is_service_area' => 'boolean'
    ];
    
    // Relationship with Profile
    public function profile()
    {
        return $this->belongsTo(Profile::class, 'profile_id');
    }
}