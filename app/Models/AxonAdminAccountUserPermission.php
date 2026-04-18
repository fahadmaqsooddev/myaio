<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AxonAdminAccountUserPermission extends Model
{
    use HasFactory;

    protected $table = 'axonAdmin_account_user_permissions';

    protected $fillable = [
        'id',
        'account_id',
        'permission_id',
    ];

    protected $casts = [
        'id' => 'integer',
        'account_id' => 'integer',
        'permission_id' => 'integer',
    ];

}
