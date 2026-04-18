<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessPost extends Model
{
    protected $table = 'business_posts';

    protected $fillable = [
        'project_id',
        'business',
        'quantity',
        'type',
        'postSchedule',
        'postDate',
        'useSameSettings',
        'mediaOption',
        'mediaPrompt',
        'contentOption',
        'contentPrompt',
        'ignoreBackgroundInfo',
    ];
}
