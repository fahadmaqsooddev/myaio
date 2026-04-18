<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BrightLocalLocation extends Model
{
    use HasFactory;

    protected $table = 'brightlocal_locations';

    protected $fillable = [
        'google_business_profile_id',
        'brightlocal_location_id',
        'location_reference',
        'place_id',
        'business_name',
        'country',
        'address1',
        'city',
        'region',
        'region_code',
        'postcode',
        'telephone',
        'website_url',
        'business_category_id',
        'is_service_area_business',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'google_business_profile_id' => 'integer',
        'business_category_id' => 'integer',
        'is_service_area_business' => 'boolean',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    public function googleBusinessProfile()
    {
        return $this->belongsTo(GoogleBusinessProfile::class, 'google_business_profile_id');
    }
}