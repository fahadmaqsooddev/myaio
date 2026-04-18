<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecommendedOutlink extends Model
{
    protected $table = 'recommended_outlinks';

    protected $fillable = [
        'page_audit_id',
        'topic',
        'outlinking_page',
        'is_linking',
    ];

    public $timestamps = true;
}
