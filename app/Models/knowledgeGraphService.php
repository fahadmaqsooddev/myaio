<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class knowledgeGraphService extends Model
{
    protected $table = 'knowledge_graph_services';

    protected $fillable = [
        'project_id',
        'service',
    ];
}
