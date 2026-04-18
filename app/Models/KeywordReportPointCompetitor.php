<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KeywordReportPointCompetitor extends Model
{
    use HasFactory;

    protected $table = 'keyword_report_point_competitors';
    
    public $timestamps = false;

    protected $fillable = [
        'grid_point_id',
        'rank_position',
        'business_name',
        'cid',
        'latitude',
        'longitude',
        'proximity',
        'num_reviews',
        'review_rating',
        'website',
        'profile_url',
        'is_customer_business',
    ];

    protected $casts = [
        'grid_point_id' => 'integer',
        'rank_position' => 'integer',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'proximity' => 'decimal:2',
        'num_reviews' => 'integer',
        'review_rating' => 'decimal:1',
        'is_customer_business' => 'boolean',
    ];

    public function gridPoint()
    {
        return $this->belongsTo(KeywordReportGridPoint::class, 'grid_point_id');
    }
}