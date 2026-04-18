<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompetitorPageStructure extends Model
{
    use HasFactory;

    protected $table = 'competitor_page_structures';

    protected $fillable = [
        'audit_id',
        'keyword',
        'competitor_name',
        'url',
        'keyword_in_body',
        'keyword_in_body_advice',
        'keyword_density',
        'keyword_density_advice',
        'keyword_in_h1',
        'keyword_in_h1_advice',
        'keyword_in_headings',
        'keyword_in_headings_advice',
        'keyword_in_title',
        'keyword_in_title_advice',
        'strong_b_tags',
        'strong_b_tags_advice',
    ];
}
