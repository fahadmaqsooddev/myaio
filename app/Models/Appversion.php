<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Appversion extends Model
{
    use HasFactory;

    protected $table = 'appversion';

    protected $fillable = [
        'id',
        'apple_version',
        'android_version',
    ];

    protected $casts = [
        'id' => 'integer',
    ];

}
