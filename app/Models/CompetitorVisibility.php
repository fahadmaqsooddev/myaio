<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompetitorVisibility extends Model
{
    protected $table = 'competitors_by_visibility';

    protected $fillable = [
        'site_id',
        'keyword',
        'domain',
        'avg_position',
        'keywords_count',
        'visibility',
        'change_percentage',
        'snapshot_date',
    ];

    public function site()
    {
        return $this->belongsTo(KrtSite::class, 'site_id');
    }
}
