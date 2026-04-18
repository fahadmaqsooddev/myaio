<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecommendedInlink extends Model
{
    protected $table = 'recommended_inlinks';

    protected $fillable = [
        'page_audit_id',
        'inlinking_page',
        'is_linking',
    ];

    public $timestamps = true;
}
