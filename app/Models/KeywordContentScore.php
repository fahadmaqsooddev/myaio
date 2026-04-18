<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KeywordContentScore extends Model
{
    protected $fillable = [
        'audit_id',
        'keyword',
        'content_score',
        'average_referring_domains'
    ];
}
