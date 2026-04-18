<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteAuditPageExplorer extends Model
{
    protected $table = "site_audit_page_explorer";
    protected $fillable = [
        'project_id',
        'seo_score_id',
        'page_url',
        'depth',
        'type',
        'importance',
        'page_health',
        'https',
        'status_code',
        'title',
        'meta_description',
        'h1',
        'page_category',
        'indexable',
        'in_sitemap',
        'inXmlSitemap',
        'linked',
        'incomingLinks',
        'hreflang',
    ];
}
