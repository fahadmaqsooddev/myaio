<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AxonAdminFeedback extends Model
{
    use HasFactory;

    protected $table = 'axonAdmin_feedback';

    protected $fillable = [
        'id',
        'title',
        'details',
        'created_at',
        'fb_no',
    ];

    protected $casts = [
        'id' => 'integer',
        'fb_no' => 'integer',
    ];

    protected $dates = [
        'created_at',
    ];

}
