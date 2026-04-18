<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class QueueJob extends Model
{
    use HasFactory;

    protected $table = 'queue_jobs';

    protected $fillable = [
        'id',
        'status',
        'seoptimer_id',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'id' => 'integer',
        'seoptimer_id' => 'integer',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
    ];

}
