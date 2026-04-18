<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class knowledgeGraphKeywords extends Model
{
    protected $table = 'knowledge_graph_keywords';

    protected $fillable = [
        'project_id',
        'type',
        'seo_page_score_id',
        'service_ids',
        'keywords',
    ];

    public function page()
    {
        return $this->belongsTo(SeoPageScore::class, 'seo_page_score_id');
    }
}
