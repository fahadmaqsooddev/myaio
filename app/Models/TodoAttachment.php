<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TodoAttachment extends Model
{
    use HasFactory;

    protected $table = 'todo_attachments';

    protected $fillable = [
        'id',
        'task_id',
        'file_type',
        'file_url',
    ];

    protected $casts = [
        'id' => 'integer',
        'task_id' => 'integer',
    ];

}
