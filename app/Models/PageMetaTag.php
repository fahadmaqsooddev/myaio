<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageMetaTag extends Model
{
    protected $table = 'page_meta_tags';

    protected $fillable = [
        'audit_id',
        'title',
        'title_status',
        'meta_description',
        'meta_description_status',
        'canonical_tag',
        'canonical_tag_status',
        'robots_meta_tag',
        'robots_meta_tag_status',
        'robots_txt_url',
        'robots_txt_status',
        'sitemap_url',
        'sitemap_status',
    ];

    public function audit()
    {
        return $this->belongsTo(PageAudit::class, 'audit_id');
    }
}
