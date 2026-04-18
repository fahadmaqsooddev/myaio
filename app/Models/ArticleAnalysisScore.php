<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArticleAnalysisScore extends Model
{
    protected $table = 'article_analysis_scores';

    protected $fillable = [
        'content_genius_id',
        'factuality_score',
        'word_count',
        'sentence_count',
        'heading1_count',
        'heading2_count',
        'paragraph_count',
        'list_count',
        'table_count',
        'top_competitors',
    ];

    protected $casts = [
        'top_competitors' => 'array',
    ];

    public function contentGeniusArticle()
    {
        return $this->belongsTo(ContentGeniusArticle::class, 'content_genius_id');
    }
}
