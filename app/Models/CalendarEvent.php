<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CalendarEvent extends Model
{
    use HasFactory;

    protected $table = 'calendar_events';

    protected $fillable = [
        'id',
        'user_id',
        'title',
        'notes',
        'event_date',
        'created_at',
        'is_deleted',
        'start_time',
        'end_time',
        'color',
        'timezone',
        'status',
        'DEFAULT',
    ];

    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
    ];

    protected $dates = [
        'event_date',
        'created_at',
        'is_deleted',
        'start_time',
        'end_time',
    ];

}
