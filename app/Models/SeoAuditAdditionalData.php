<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoAuditAdditionalData extends Model
{
    protected $table = 'seo_audit_aditional_data';

    protected $fillable = [
        'og_title',
        'project_id',
        'seo_score_id',
        'og_description',
        'og_url',
        'url',
        'twitter_card',
        'twitter_title',
        'twitter_description',
        'twitter_image',
        'twitter_site',
        'deployed_og_title',
        'deployed_og_description',
        'deployed_og_url',
        'deployed_twitter_card',
        'deployed_twitter_title',
        'deployed_twitter_description',
        'deployed_twitter_image',
        'deployed_twitter_site',
        'deployed_canonical_link',
        'deployed_at',
        'original_og_title',
        'original_og_description',
        'original_og_url',
        'original_twitter_card',
        'original_twitter_title',
        'original_twitter_description',
        'original_twitter_image',
        'original_twitter_site',
        'original_canonical_link',
        'canonical_link',
        'type',
        'fix_generated_at'
    ];
}
