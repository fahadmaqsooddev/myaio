<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TodoTask extends Model
{
    use HasFactory;

    protected $table = 'todo_tasks';

    protected $fillable = [
        'id',
        'user_id',
        'title',
        'notes',
        'reminder_datetime',
        'timezone',
        'is_completed',
        'is_deleted',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
        'is_completed' => 'integer',
    ];

    protected $dates = [
        'reminder_datetime',
        'is_deleted',
        'created_at',
        'updated_at',
    ];

}
