<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AuthPermission extends Model
{
    use HasFactory;

    protected $table = 'auth_permission';

    protected $fillable = [
        'id',
        'name',
        'content_type_id',
        'codename',
    ];

    protected $casts = [
        'id' => 'integer',
        'content_type_id' => 'integer',
    ];

    // Relationships
    public function contentType()
    {
        return $this->belongsTo(DjangoContentType::class, 'content_type_id');
    }

    public function groups()
    {
        return $this->belongsToMany(AuthGroup::class, 'auth_group_permissions', 'permission_id', 'group_id');
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_permissions', 'permission_id', 'role_id');
    }

    public function adminAccounts()
    {
        return $this->belongsToMany(AxonAdminAccount::class, 'axonAdmin_account_user_permissions', 'permission_id', 'account_id');
    }
}
