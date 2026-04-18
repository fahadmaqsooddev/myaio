<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompetitorScore extends Model
{
    protected $table = 'competitor_scores';
    protected $fillable = [
        'page_audit_id',
        'keyword',
        'competitor_name',
        'competitor_url',
        'content_score',
        'word_count',
        'readability',
    ];

    public $timestamps = true;
}
