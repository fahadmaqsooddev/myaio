<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ContactSupprt extends Model
{
    use HasFactory;

    protected $table = 'contact_supprt';

    protected $fillable = [
        'id',
        'cs_phone',
        'cs_email',
    ];

    protected $casts = [
        'id' => 'integer',
    ];

}
