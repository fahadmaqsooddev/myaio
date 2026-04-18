<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoAuditAdditionalDataArchive extends Model
{
    protected $table = 'seo_audit_aditional_data_archives';

    protected $fillable = [
        'original_id',
        'project_id',
        'seo_score_id',
        'url',
        'og_title',
        'og_description',
        'og_url',
        'original_og_title',
        'original_og_description',
        'original_og_url',
        'twitter_card',
        'twitter_title',
        'twitter_description',
        'twitter_image',
        'twitter_site',
        'original_twitter_card',
        'original_twitter_title',
        'original_twitter_description',
        'original_twitter_image',
        'original_twitter_site',
        'canonical_link',
        'original_canonical_link',
        'type',
        'fix_generated_at',
        'ai_text_og_title',
        'ai_text_og_description',
        'ai_text_og_url',
        'ai_text_twitter_card',
        'ai_text_twitter_title',
        'ai_text_twitter_description',
        'ai_text_twitter_site',
        'archived_at',
    ];
}
