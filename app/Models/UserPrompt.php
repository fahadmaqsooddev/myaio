<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserPrompt extends Model
{
    use HasFactory;

    protected $table = 'user_prompts';

    protected $fillable = [
        'id',
        'title',
        'system_role',
        'system_content',
        'user_role',
        'user_content',
        'created_at',
    ];

    protected $casts = [
        'id' => 'integer',
    ];

    protected $dates = [
        'created_at',
    ];

}
