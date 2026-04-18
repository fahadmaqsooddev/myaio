<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageImage extends Model
{
    protected $table = 'page_images';

    protected $fillable = [
        'audit_id',
        'src',
        'alt_text',
        'width',
        'height',
        'issue'
    ];

    /**
     * Each image belongs to an audit
     */
    public function audit()
    {
        return $this->belongsTo(PageAudit::class, 'audit_id');
    }
}
