<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageExternalLink extends Model
{
    protected $table = 'page_external_links';

    protected $fillable = [
        'audit_id',
        'url',
        'anchor_text',
        'found_in',
        'follow_type',
        'status_code',
        'issue',
    ];
}
