<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KeywordData extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'keyword',
        'country',
        'search_volume',
        'cpc',
        'competition_score',
        'competition_level',
        'difficulty_score',
        'search_intent',
        'monthly_searches',
        'serp_features',
        'related_keywords',
        'api_source',
        'api_response',
        'last_updated'
    ];

    protected $casts = [
        'search_volume' => 'integer',
        'cpc' => 'decimal:2',
        'competition_score' => 'integer',
        'difficulty_score' => 'integer',
        'search_intent' => 'array',
        'monthly_searches' => 'array',
        'serp_features' => 'array',
        'related_keywords' => 'array',
        'api_response' => 'array',
        'last_updated' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Get the user that owns the keyword data
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the keyword lists that contain this keyword
     */
    public function keywordLists()
    {
        return $this->belongsToMany(KeywordList::class, 'keyword_list_items')
                    ->withPivot('position');
    }

    /**
     * Get formatted search volume
     */
    public function getFormattedSearchVolumeAttribute()
    {
        if ($this->search_volume >= 1000000) {
            return round($this->search_volume / 1000000, 1) . 'M';
        } elseif ($this->search_volume >= 1000) {
            return round($this->search_volume / 1000, 1) . 'K';
        }
        return $this->search_volume;
    }

    /**
     * Get competition color based on score
     */
    public function getCompetitionColorAttribute()
    {
        if ($this->competition_score >= 80) {
            return 'red';
        } elseif ($this->competition_score >= 60) {
            return 'orange';
        } elseif ($this->competition_score >= 40) {
            return 'yellow';
        }
        return 'green';
    }

    /**
     * Get search intent badges
     */
    public function getSearchIntentBadgesAttribute()
    {
        $intents = $this->search_intent ?? [];
        $badges = [];
        
        foreach ($intents as $intent) {
            $badges[] = [
                'label' => strtoupper(substr($intent, 0, 1)),
                'full' => $intent,
                'color' => $this->getIntentColor($intent)
            ];
        }
        
        return $badges;
    }

    /**
     * Get color for search intent
     */
    private function getIntentColor($intent)
    {
        $colors = [
            'informational' => 'blue',
            'commercial' => 'green',
            'transactional' => 'purple',
            'navigational' => 'orange'
        ];
        
        return $colors[strtolower($intent)] ?? 'gray';
    }

    /**
     * Check if data is fresh (updated within last 7 days)
     */
    public function isFresh()
    {
        return $this->last_updated && $this->last_updated->diffInDays(now()) <= 7;
    }

    /**
     * Scope to get fresh data only
     */
    public function scopeFresh($query)
    {
        return $query->where('last_updated', '>=', now()->subDays(7));
    }

    /**
     * Scope to filter by country
     */
    public function scopeForCountry($query, $country)
    {
        return $query->where('country', $country);
    }
}
