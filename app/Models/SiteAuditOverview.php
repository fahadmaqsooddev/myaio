<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteAuditOverview extends Model
{
    protected $table = 'site_audit_overview';

    protected $fillable = [
        'project_id',
        'site_health',
        'total_pages',
        'total_issues',
        'crawl_date',
    ];
}
