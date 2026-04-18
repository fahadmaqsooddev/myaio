<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduledJob extends Model
{
    protected $fillable = ['job_name', 'next_run'];
    protected $dates = ['next_run'];
}
