<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoPageElementIssueArchive extends Model
{
   protected $table = 'seo_page_element_issue_archives';

    protected $fillable = [
        'original_id',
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
        'img_url',
        'fix_text',
        'status_fix',
        'archived_at',
    ];
}
