<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageAudit extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'page_audits';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'keyword',
        'url',
        'domain',
        'location',
        'country_code',
        'flag_url',
        'content_score',
        'tech_score',
        'performance_score',
        'seo_score',
        'accessibility_score',
        'best_practices_score',
        'mobile_scores',
        'desktop_scores',
        'metrics',
        'title',
        'description',
        'image',
        'domain_rating',
        'page_ref_domains',
        'status',
        'error_message',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'mobile_scores' => 'json',
        'desktop_scores' => 'json',
        'metrics' => 'json',
        'content_score' => 'integer',
        'tech_score' => 'integer',
        'performance_score' => 'integer',
        'seo_score' => 'integer',
        'accessibility_score' => 'integer',
        'best_practices_score' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    /**
     * Get the user that owns the audit.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Scope a query to only include completed audits.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }
    
    /**
     * Scope a query to only include failed audits.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }
}
