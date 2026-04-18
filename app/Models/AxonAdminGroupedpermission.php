<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AxonAdminGroupedpermission extends Model
{
    use HasFactory;

    protected $table = 'axonAdmin_groupedpermission';

    protected $fillable = [
        'id',
        'codename',
        'name',
        'group_path',
        'parent_id',
        'is_active'
    ];

    protected $casts = [
        'id' => 'integer',
        'parent_id' => 'integer',
        'is_active' => 'boolean'
    ];

    // Relationships
    public function parent()
    {
        return $this->belongsTo(AxonAdminGroupedpermission::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(AxonAdminGroupedpermission::class, 'parent_id');
    }

    public function roles()
    {
        return $this->belongsToMany(AxonAdminRole::class, 'axonAdmin_role_grouped_permissions', 'groupedpermission_id', 'role_id');
    }
}
