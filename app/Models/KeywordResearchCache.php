<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KeywordResearchCache extends Model
{
    use HasFactory;

    protected $table = 'keyword_research_caches';

    protected $fillable = [
        'user_id',
        'keyword',
        'country',
        'payload',
        'api_source',
        'fetched_at',
        'expires_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'fetched_at' => 'datetime',
        'expires_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function isValid(): bool
    {
        return $this->expires_at && $this->expires_at->isFuture();
    }
}


