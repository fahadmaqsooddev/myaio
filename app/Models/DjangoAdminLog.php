<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DjangoAdminLog extends Model
{
    use HasFactory;

    protected $table = 'django_admin_log';

    protected $fillable = [
        'id',
        'action_time',
        'object_id',
        'object_repr',
        'action_flag',
        'change_message',
        'content_type_id',
        'user_id',
    ];

    protected $casts = [
        'id' => 'integer',
        'action_flag' => 'integer',
        'content_type_id' => 'integer',
        'user_id' => 'integer',
    ];

    protected $dates = [
        'action_time',
    ];

}
