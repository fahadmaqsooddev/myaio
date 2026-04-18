<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class knowledgeGraph extends Model
{
    // Table is singular in your DDL, so override
    protected $table = 'knowledge_graph';

    protected $fillable = [
        'project_id',
        'ai_prompt',
    ];
}
