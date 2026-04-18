<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KeywordListItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'keyword_list_id',
        'keyword_magic_id',
        'keyword_data_id',
        'position'
    ];

    protected $casts = [
        'position' => 'integer',
        'created_at' => 'datetime'
    ];

    public $timestamps = false;

    /**
     * Get the keyword list
     */
    public function keywordList()
    {
        return $this->belongsTo(KeywordList::class);
    }

    /**
     * Get the keyword data
     */
    public function keywordData()
    {
        return $this->belongsTo(KeywordData::class);
    }

    /**
     * Scope to filter by keyword list ID
     */
    public function scopeForKeywordList($query, $keywordListId)
    {
        return $query->where('keyword_list_id', $keywordListId)
                    ->whereNull('keyword_magic_id');
    }

    /**
     * Scope to filter by keyword magic ID
     */
    public function scopeForKeywordMagic($query, $keywordMagicId)
    {
        return $query->where('keyword_magic_id', $keywordMagicId)
                    ->whereNull('keyword_list_id');
    }
}
