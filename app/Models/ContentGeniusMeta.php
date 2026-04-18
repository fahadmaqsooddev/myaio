<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentGeniusMeta extends Model
{
    protected $table = 'content_genius_meta';

    protected $fillable = [
        'content_genius_id',
        'title',         // meta title
        'description',   // meta description
    ];

    public function article()
    {
        return $this->belongsTo(ContentGeniusArticle::class, 'content_genius_id');
    }
}
