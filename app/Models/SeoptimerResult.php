<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SeoptimerResult extends Model
{
    use HasFactory;

    protected $table = 'seoptimer_results';

    protected $fillable = [
        'id',
        'created_at',
        'updated_at',
        'request_data',
        'report_data',
        'expiry_date',
        'url',
        'score',
        'status',
        'result_data'
    ];

    protected $casts = [
        'id' => 'integer',
        'request_data' => 'array',
        'report_data' => 'array',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'expiry_date',
    ];

    // Relationships
    public function queueJobs()
    {
        return $this->hasMany(QueueJob::class, 'seoptimer_id');
    }
}
