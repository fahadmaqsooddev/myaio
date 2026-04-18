<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DjangoSession extends Model
{
    use HasFactory;

    protected $table = 'django_session';

    protected $fillable = [
        'session_key',
        'session_data',
        'expire_date',
    ];

    protected $dates = [
        'expire_date',
    ];

}
