<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KeywordList extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'country',
        'keywords_text',
        'keywords_count'
    ];

    protected $casts = [
        'keywords_count' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Get the user that owns the keyword list
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the keyword data items for this list
     */
    public function keywordItems()
    {
        return $this->belongsToMany(KeywordData::class, 'keyword_list_items')
                    ->withPivot('position')
                    ->orderBy('keyword_list_items.position');
    }

    /**
     * Get the keyword list items
     */
    public function listItems()
    {
        return $this->hasMany(KeywordListItem::class);
    }

    /**
     * Get keywords as array from keywords_text
     */
    public function getKeywordsArrayAttribute()
    {
        if (empty($this->keywords_text)) {
            return [];
        }
        
        return array_map('trim', explode(',', $this->keywords_text));
    }

    /**
     * Set keywords from array
     */
    public function setKeywordsFromArray(array $keywords)
    {
        $this->keywords_text = implode(', ', array_filter($keywords));
        $this->keywords_count = count(array_filter($keywords));
    }
}
