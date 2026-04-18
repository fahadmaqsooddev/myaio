<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContentGeniusArticle extends Model
{
    use SoftDeletes;
    
    protected $table = 'content_genius_articles';

    protected $fillable = [
        'folder_id',          // added
        'cs_score',
        'title',
        'folder',             // optional legacy field?
        'status',
        'wp_sync',
        'keywords',
        'word_count',
        'created_on',
        'assignee_name',
        'assignee_email',
        'due_on',
        'deleted_at',
        'user_id'
    ];

    protected $casts = [
        'wp_sync' => 'boolean',
        'keywords' => 'array',
        'created_on' => 'datetime',
        'due_on' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Relationship: Article belongs to a Folder
     */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function folder()
    {
        return $this->belongsTo(Folder::class);
    }
    public function keyWordAndArticle (){
          return $this->hasMany(KeywordAndArticleContent::class, 'content_genius_id', 'id');
    }
    public function analysisScore()
    {
        return $this->hasOne(ArticleAnalysisScore::class, 'content_genius_id', 'id');
    }
    public function meta()
    {
        return $this->hasOne(ContentGeniusMeta::class, 'content_genius_id', 'id');
    }
}
