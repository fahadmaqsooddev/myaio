<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AxonAdminAiTip extends Model
{
    use HasFactory;

    protected $table = 'axonAdmin_ai_tips';

    protected $fillable = [
        'id',
        'title',
        'details',
        'created_at',
        'tip_no',
    ];

    protected $casts = [
        'id' => 'integer',
        'tip_no' => 'integer',
    ];

    protected $dates = [
        'created_at',
    ];

}
