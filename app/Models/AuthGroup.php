<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AuthGroup extends Model
{
    use HasFactory;

    protected $table = 'auth_group';

    protected $fillable = [
        'id',
        'name',
    ];

    protected $casts = [
        'id' => 'integer',
    ];

    // Relationships
    public function permissions()
    {
        return $this->belongsToMany(AuthPermission::class, 'auth_group_permissions', 'group_id', 'permission_id');
    }

    public function adminAccounts()
    {
        return $this->belongsToMany(AxonAdminAccount::class, 'axonAdmin_account_groups', 'group_id', 'account_id');
    }
}
