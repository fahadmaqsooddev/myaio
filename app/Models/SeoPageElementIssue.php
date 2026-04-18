<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoPageElementIssue extends Model
{
    protected $table = 'seo_page_element_issues';

    protected $fillable = [
        'element_type',
        'project_id',
        'seo_score_id',
        'subtype',
        'page_url',
        'text',
        'original_text',
        'deployed_text',
        'ai_text',
        'fix_generated_at',
        'heading_length',
        'title_length',
        'meta_description_length',
        'fix_text',
        'status_fix',
    ];
}
