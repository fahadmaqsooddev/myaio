<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompetitorPerformance extends Model
{
    protected $table = 'competitor_performances';

    protected $fillable = [
        'page_audit_id',
        'keyword',
        'competitor_name',
        'competitor_url',
        'position',
        'da',
        'domain_rating',
        'ref_domains',
        'spam_score',
        'load_time',
        'content_score',
        'words_mis_in_title',
        'word_count',
        'readability',
        'domain_traffic',
    ];

    /**
     * Relationship: belongs to PageAudit
     */
    // public function pageAudit()
    // {
    //     return $this->belongsTo(PageAudit::class);
    // }
}
