<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Profile extends Model
{
    use HasFactory;

    protected $table = 'profile';

    protected $fillable = [
        'id',
        'user_id',
        'business_name',
        'business_address',
        'street_address',
        'city',
        'zip_code',
        'state',
        'country',
        'remote_operation',
        'business_industry',
        'business_email',
        'business_phone',
        'web',
        'public_business_name',
        'doing_business_name',
        'business_search',
        'legal_business_name',
        'entity_type',
        'business_address_url',
        'employee_identification_number',
        'brightlocal_base_location_id',
        'updated_at',
        'created_at',
    ];

    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
        'remote_operation' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function googleBusinessProfile()
{
    return $this->hasMany(GoogleBusinessProfile::class, 'profile_id');
}
}
