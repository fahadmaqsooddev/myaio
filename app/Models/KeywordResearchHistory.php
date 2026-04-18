<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KeywordResearchHistory extends Model
{
    use HasFactory;

    protected $table = 'keyword_research_history';

    protected $fillable = [
        'user_id',
        'query',
        'country',
        'keyword_count',
        'search_type'
    ];

    protected $casts = [
        'keyword_count' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Get the user that owns the search history
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get keywords as array from query
     */
    public function getKeywordsArrayAttribute()
    {
        return array_map('trim', explode(',', $this->query));
    }

    /**
     * Scope to get recent searches
     */
    public function scopeRecent($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    /**
     * Scope to filter by search type
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('search_type', $type);
    }
}
