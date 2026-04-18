<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AxonAdminAccount extends Model
{
    use HasFactory;

    protected $table = 'axonAdmin_account';

    protected $fillable = [
        'username',
        'email',
        'password',
        'first_name',
        'last_name',
        'is_active',
        'is_staff',
        'is_superuser',
        'last_login',
        'date_joined'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_staff' => 'boolean',
        'is_superuser' => 'boolean',
        'last_login' => 'datetime',
        'date_joined' => 'datetime'
    ];

    // Relationships
    public function groups()
    {
        return $this->belongsToMany(AuthGroup::class, 'axonAdmin_account_groups', 'account_id', 'group_id');
    }

    public function permissions()
    {
        return $this->belongsToMany(AuthPermission::class, 'axonAdmin_account_user_permissions', 'account_id', 'permission_id');
    }

    public function chatSessions()
    {
        return $this->hasMany(AxonChatChatsession::class, 'agent_id');
    }

    public function adminLogs()
    {
        return $this->hasMany(DjangoAdminLog::class, 'user_id');
    }

    public function externalApiLogs()
    {
        return $this->hasMany(ExternalApiLog::class, 'account_id');
    }
}
