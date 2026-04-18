<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SecondaryBusiness extends Model
{
    use HasFactory;

    protected $table = 'secondary_business';

    protected $fillable = [
        'id',
        'user_id',
        'cat_name1',
        'bcl_id',
        'cat_name2',
        'cat_name3',
        'cat_name4',
        'cat_name5',
    ];

    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
        'bcl_id' => 'integer',
    ];

}
