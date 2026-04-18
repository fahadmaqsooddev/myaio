<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteEvent extends Model
{
    protected $table = 'site_events';

    protected $fillable = [
        'user_id',
        'name',
        'event_date',
        'event_type',
        'affected_scope',
        'page_url',
    ];

    protected $casts = [
        'event_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
