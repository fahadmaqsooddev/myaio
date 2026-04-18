<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AxonAdminRole extends Model
{
    use HasFactory;

    protected $table = 'axonAdmin_role';

    protected $fillable = [
        'id',
        'name',
        'description',
        'is_active'
    ];

    protected $casts = [
        'id' => 'integer',
        'is_active' => 'boolean'
    ];

    // Relationships
    public function groupedPermissions()
    {
        return $this->belongsToMany(AxonAdminGroupedpermission::class, 'axonAdmin_role_grouped_permissions', 'role_id', 'groupedpermission_id');
    }

    public function userRoles()
    {
        return $this->hasMany(AxonAdminUserrole::class, 'role_id');
    }
}
