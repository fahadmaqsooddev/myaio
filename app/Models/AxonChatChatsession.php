<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AxonChatChatsession extends Model
{
    use HasFactory;

    protected $table = 'axon_chat_chatsession';

    protected $fillable = [
        'user_id',
        'created_at',
        'updated_at',
        'agent_id',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'agent_id' => 'integer',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
    ];

}
