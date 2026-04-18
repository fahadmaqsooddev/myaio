<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BrightLocalKeywordTracking extends Model
{
    use HasFactory;

    protected $table = 'bright_local_keyword_tracking';

    protected $fillable = [
        'profile_id',
        'original_location_id',
        'keyword',
        'brightlocal_location_id',
        'brightlocal_report_id',
        'brightlocal_keyword_id',
        'grid_size',
        'grid_point_spacing',
        'schedule_type',
        'day_of_week',
        'day_of_month',
        'run_time',
        'credits_per_run',
        'is_active',
    ];

    protected $casts = [
        'is_active'               => 'boolean',
        'original_location_id'    => 'integer',
        'brightlocal_location_id' => 'integer',
        'brightlocal_report_id'   => 'integer',
        'brightlocal_keyword_id'  => 'integer',
        'credits_per_run'         => 'integer',
        'day_of_month'            => 'integer',
    ];

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }
}
