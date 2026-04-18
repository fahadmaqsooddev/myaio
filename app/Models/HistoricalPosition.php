<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoricalPosition extends Model
{
    use HasFactory;

    protected $table = 'historical_positions';

    // Mass-assignable fields
    protected $fillable = [
        'site_id',
        'keyword_id',
        'date',
        'pos_1',
        'pos_2_3',
        'pos_4_10',
        'pos_11_20',
        'pos_21_50',
        'pos_51_100',
    ];

    // Relationships
    // public function site()
    // {
    //     return $this->belongsTo(Site::class, 'site_id');
    // }

    // public function keyword()
    // {
    //     return $this->belongsTo(SiteKeyword::class, 'keyword_id');
    // }
}
