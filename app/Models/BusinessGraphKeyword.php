<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusinessGraphKeyword extends Model
{
    protected $fillable = [
        'project_id',
        'keyword',
        'type',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    const TYPE_LOCAL   = 'local_keywords';
    const TYPE_WEBSITE = 'website_keywords';

    const TYPES = [
        self::TYPE_LOCAL,
        self::TYPE_WEBSITE,
    ];
}
