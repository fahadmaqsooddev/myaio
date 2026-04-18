<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KeywordReportGridPoint extends Model
{
    use HasFactory;

    protected $table = 'keyword_report_grid_points';
    
    public $timestamps = false;

    protected $fillable = [
        'report_run_id',
        'point_id',
        'latitude',
        'longitude',
        'rank',
    ];

    protected $casts = [
        'report_run_id' => 'integer',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'rank' => 'integer',
    ];

    public function reportRun()
    {
        return $this->belongsTo(KeywordReportRun::class, 'report_run_id');
    }

    public function pointCompetitors()
    {
        return $this->hasMany(KeywordReportPointCompetitor::class, 'grid_point_id');
    }
}