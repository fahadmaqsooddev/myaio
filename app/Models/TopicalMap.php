<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TopicalMap extends Model
{
    use HasFactory;

    protected $fillable = [
        'folder_id',
        'pillar_page_url',
        'target_keyword',
        'language',
        'cluster_count',
        'long_tail_count',
        'title_count',
        'user_id',
        'ai_settings'
    ];

    protected $casts = [
        'cluster_count' => 'integer',
        'long_tail_count' => 'integer',
        'title_count' => 'integer',
        'ai_settings' => 'array'
    ];

    public function folder()
    {
        return $this->belongsTo(Folder::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}