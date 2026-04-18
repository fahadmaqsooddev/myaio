<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Folder extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'topical_map_id',

        'folder_name',
        'domain',
        'website_purpose',
        'niche',
        'default_audience',
        'search_intent',
        'business_intent',
        'company_background',

        'language',
        'voice',
        'point_of_view',
        'act_as_who',
        'reading_level',
        'content_length',
        'writing_style',
        'faq_section',
        'generate_meta_data',
        'disable_final_thoughts',
        'include_toc',
        'bold_focus_terms',

        'terms_to_exclude',

        'generate_hero_image',
        'generate_h2_images',
        'image_aspect_ratio',
        'image_prompt',

        'internal_links',
        'external_links',

        'company_info',

        'wp_website_id',
        'wp_post_status',
        'wp_post_type',
        'wp_category',
        'wp_auto_upload',
    ];


    protected $casts = [
        'search_intent' => 'array',
        'terms_to_exclude' => 'array',
        'internal_links' => 'array',
        'external_links' => 'array',
        'company_info' => 'array',
        'wp_category' => 'array',
        'generate_meta_data' => 'boolean',
        'disable_final_thoughts' => 'boolean',
        'include_toc' => 'boolean',
        'bold_focus_terms' => 'boolean',
        'generate_hero_image' => 'boolean',
        'generate_h2_images' => 'boolean',
        'wp_auto_upload' => 'boolean',
    ];

    public function topicalMaps()
    {
        return $this->hasMany(TopicalMap::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function articles()
{
    return $this->hasMany(ContentGeniusArticle::class);
}
}