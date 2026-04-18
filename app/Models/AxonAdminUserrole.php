<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AxonAdminUserrole extends Model
{
    use HasFactory;

    protected $table = 'axonAdmin_userrole';

    protected $fillable = [
        'id',
        'assigned_at',
        'role_id',
        'user_id',
    ];

    protected $casts = [
        'id' => 'integer',
        'role_id' => 'integer',
        'user_id' => 'integer',
    ];

    protected $dates = [
        'assigned_at',
    ];

}
