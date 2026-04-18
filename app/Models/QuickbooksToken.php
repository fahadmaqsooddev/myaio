<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class QuickbooksToken extends Model
{
    use HasFactory;

    protected $table = 'quickbooks_tokens';

    protected $fillable = [
        'user_id',
        'access_token',
        'refresh_token',
        'realm_id',
        'is_active',
        'expires_at'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'expires_at' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
