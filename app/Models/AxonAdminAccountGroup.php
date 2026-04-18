<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AxonAdminAccountGroup extends Model
{
    use HasFactory;

    protected $table = 'axonAdmin_account_groups';

    protected $fillable = [
        'id',
        'account_id',
        'group_id',
    ];

    protected $casts = [
        'id' => 'integer',
        'account_id' => 'integer',
        'group_id' => 'integer',
    ];

}
