<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AxonAdminUser extends Model
{
    use HasFactory;

    protected $table = 'axonAdmin_user';

    protected $fillable = [
        'id',
        'username',
        'full_name',
        'birth_date',
        'email',
        'email_otp',
        'password',
        'phone',
        'phone_otp',
        'device_id',
        'pin',
        'pin_status',
        'email_verified',
        'phone_verified',
        'image_url',
    ];

    protected $casts = [
        'id' => 'integer',
        'email_otp' => 'integer',
        'phone_otp' => 'integer',
        'pin_status' => 'integer',
        'email_verified' => 'integer',
        'phone_verified' => 'integer',
    ];

}
