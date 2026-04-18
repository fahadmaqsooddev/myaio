<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteMetric extends Model
{
    protected $table = 'site_metrics';

    protected $fillable = [
        'user_id',
        'domain',
        'spam_score',
        'domain_metrics_summary',
        'backlinks_trend',
        'backlinks',
        'referring_domains',
        'referring_ips',
        'anchors',
        'indexed_pages',
        'source',
        'spam_score_fetched_at',
        'domain_metrics_summary_fetched_at',
        'backlinks_trend_fetched_at',
        'backlinks_fetched_at',
        'referring_domains_fetched_at',
        'referring_ips_fetched_at',
        'anchors_fetched_at',
        'indexed_pages_fetched_at',
    ];

    protected $casts = [
        'domain_metrics_summary'               => 'array',
        'backlinks_trend'                      => 'array',
        'backlinks'                            => 'array',
        'referring_domains'                    => 'array',
        'referring_ips'                        => 'array',
        'anchors'                              => 'array',
        'indexed_pages'                        => 'array',

        'spam_score_fetched_at'                => 'datetime',
        'domain_metrics_summary_fetched_at'    => 'datetime',
        'backlinks_trend_fetched_at'           => 'datetime',
        'backlinks_fetched_at'                 => 'datetime',
        'referring_domains_fetched_at'         => 'datetime',
        'referring_ips_fetched_at'             => 'datetime',
        'anchors_fetched_at'                   => 'datetime',
        'indexed_pages_fetched_at'             => 'datetime',

        'created_at'                           => 'datetime',
        'updated_at'                           => 'datetime',
    ];

    /**
     * Relationship: SiteMetric belongs to a User.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
