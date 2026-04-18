<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KeywordAndArticleContent extends Model
{
    protected $table = 'keyword_and_article_content';

    protected $fillable = [
        'content_genius_id',
        'related_suggested_keyword',
        'content',
        'content_type',
    ];

    protected $casts = [
        'related_suggested_keyword' => 'array',
    ];

    public function contentGeniusArticle()
    {
        return $this->belongsTo(ContentGeniusArticle::class, 'content_genius_id');
    }
}

