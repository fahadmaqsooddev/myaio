<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KeywordReportRun extends Model
{
    use HasFactory;

    protected $table = 'keyword_report_runs';

    protected $fillable = [
        'keyword_tracking_id',
        'brightlocal_run_id',
        'status',
        'start_date',
        'end_date',
        'grid_url',
        'avg_rank',
        'num_points',
        'num_high_ranking_points',
        'num_med_ranking_points',
        'num_low_ranking_points',
        'api_last_checked',
    ];

    protected $casts = [
        'keyword_tracking_id' => 'integer',
        'brightlocal_run_id' => 'integer',
        'avg_rank' => 'decimal:2',
        'num_points' => 'integer',
        'num_high_ranking_points' => 'integer',
        'num_med_ranking_points' => 'integer',
        'num_low_ranking_points' => 'integer',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'api_last_checked' => 'datetime',
    ];

    public function keywordTracking()
    {
        return $this->belongsTo(BrightLocalKeywordTracking::class, 'keyword_tracking_id');
    }

    public function gridPoints()
    {
        return $this->hasMany(KeywordReportGridPoint::class, 'report_run_id');
    }

    public function competitors()
    {
        return $this->hasMany(KeywordReportCompetitor::class, 'report_run_id');
    }
}