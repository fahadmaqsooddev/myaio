<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AIContentHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'template_name',
        'content',
        'word_count',
        'model_used',
        'form_data'
    ];

    protected $casts = [
        'form_data' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected $table = 'ai_content_history';

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get history for a specific template
     */
    public function scopeForTemplate($query, $templateName)
    {
        return $query->where('template_name', $templateName);
    }

    /**
     * Get recent history
     */
    public function scopeRecent($query, $limit = 50)
    {
        return $query->orderBy('created_at', 'desc')->limit($limit);
    }
}
