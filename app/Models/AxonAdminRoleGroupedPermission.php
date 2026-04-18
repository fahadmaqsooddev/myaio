<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AxonAdminRoleGroupedPermission extends Model
{
    use HasFactory;

    protected $table = 'axonAdmin_role_grouped_permissions';

    protected $fillable = [
        'id',
        'role_id',
        'groupedpermission_id',
    ];

    protected $casts = [
        'id' => 'integer',
        'role_id' => 'integer',
        'groupedpermission_id' => 'integer',
    ];

}
