<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageVideo extends Model
{
    protected $table = 'page_videos';

    protected $fillable = [
        'audit_id',
        'src',
        'title',
        'issue',
    ];
}
