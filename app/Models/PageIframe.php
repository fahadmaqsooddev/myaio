<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageIframe extends Model
{
    protected $table = 'page_iframes';

    protected $fillable = [
        'audit_id',
        'src',
        'title',
        'issue',
    ];

    public function audit()
    {
        return $this->belongsTo(PageAudit::class, 'audit_id');
    }
}
