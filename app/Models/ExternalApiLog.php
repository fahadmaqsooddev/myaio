<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ExternalApiLog extends Model
{
    use HasFactory;

    protected $table = 'external_api_log';

    protected $fillable = [
        'id',
        'endpoint',
        'requested_at',
        'request_payload',
        'response_payload',
        'created_at',
        'account_id',
    ];

    protected $casts = [
        'id' => 'integer',
        'request_payload' => 'array',
        'response_payload' => 'array',
        'account_id' => 'integer',
    ];

    protected $dates = [
        'requested_at',
        'created_at',
    ];

}
