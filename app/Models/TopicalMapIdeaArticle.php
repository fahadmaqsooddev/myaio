<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopicalMapIdeaArticle extends Model
{
    protected $fillable = [
        'user_id',
        'topical_map_id',
        'category',
        'keyword',
        'keyword_data',
        'title',
        'article_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function topicalMap()
    {
        return $this->belongsTo(TopicalMap::class);
    }

    public function article()
    {
        return $this->belongsTo(ContentGeniusArticle::class, 'article_id');
    }
}
