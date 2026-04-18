<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageSpeedMetric extends Model
{
    protected $table = 'page_speed_metrics';
    protected $fillable = [
        'page_audit_id',
        'device_type',
        'cumulative_layout_shift',
        'first_input_delay',
        'largest_contentful_paint',
        'speed_index',
        'performance_score',
        'cls_value',
        'fid_value',
        'lcp_value',
        'sp_value',
    ];

    /**
     * Relationship: Each metric belongs to a page audit
     */
    public function pageAudit()
    {
        return $this->belongsTo(PageAudit::class, 'page_audit_id');
    }
}
