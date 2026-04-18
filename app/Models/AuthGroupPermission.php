<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AuthGroupPermission extends Model
{
    use HasFactory;

    protected $table = 'auth_group_permissions';

    protected $fillable = [
        'id',
        'group_id',
        'permission_id',
    ];

    protected $casts = [
        'id' => 'integer',
        'group_id' => 'integer',
        'permission_id' => 'integer',
    ];

}
