<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AxonAdminChathistory extends Model
{
    use HasFactory;

    protected $table = 'axonAdmin_chathistory';

    protected $fillable = [
        'id',
        'user_request',
        'chatgpt_response',
        'created_at',
    ];

    protected $casts = [
        'id' => 'integer',
    ];

    protected $dates = [
        'created_at',
    ];

}
