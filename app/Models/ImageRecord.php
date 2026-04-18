<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ImageRecord extends Model
{
    use HasFactory;

    protected $table = 'image_record';

    protected $fillable = [
        'id',
        'image_name',
        'image_url',
        'created_at',
        'user_id',
        'prompt',
    ];

    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
    ];

    protected $dates = [
        'created_at',
    ];

}
