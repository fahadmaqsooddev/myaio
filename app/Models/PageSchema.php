<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageSchema extends Model
{
    protected $table = 'page_schema';

    protected $fillable = [
        'audit_id',
        'type',
        'status',
    ];
}
