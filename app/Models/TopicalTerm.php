<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopicalTerm extends Model
{
    protected $table = 'topical_terms';

    protected $fillable = [
        'page_audit_id',
        'term',
        'usage_count',
        'recommended_usage',
        'msv',
    ];

    /**
     * Each topical term belongs to a page audit
     */
    // public function pageAudit()
    // {
    //     return $this->belongsTo(PageAudit::class);
    // }
}
