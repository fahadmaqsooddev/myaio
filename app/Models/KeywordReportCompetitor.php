<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KeywordReportCompetitor extends Model
{
    use HasFactory;

    protected $table = 'keyword_report_competitors';
    
    public $timestamps = false;

    protected $fillable = [
        'report_run_id',
        'cid',
        'place_id',
        'business_name',
        'avg_rank',
        'num_reviews',
        'review_rating',
        'primary_category',
        'profile_url',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'report_run_id' => 'integer',
        'avg_rank' => 'decimal:2',
        'num_reviews' => 'integer',
        'review_rating' => 'decimal:1',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    public function reportRun()
    {
        return $this->belongsTo(KeywordReportRun::class, 'report_run_id');
    }
}