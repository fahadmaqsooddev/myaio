<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PrimaryBusiness extends Model
{
    use HasFactory;

    protected $table = 'primary_business';

    protected $fillable = [
        'id',
        'user_id',
        'cat_name',
        'bcl_id',
    ];

    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
        'bcl_id' => 'integer',
    ];

}
