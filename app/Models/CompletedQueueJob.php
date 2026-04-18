<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CompletedQueueJob extends Model
{
    use HasFactory;

    protected $table = 'completed_queue_jobs';

    protected $fillable = [
        'id',
        'request_data',
        'report_data',
        'completed_at',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'id' => 'integer',
        'request_data' => 'array',
        'report_data' => 'array',
    ];

    protected $dates = [
        'completed_at',
        'created_at',
        'updated_at',
    ];

}
