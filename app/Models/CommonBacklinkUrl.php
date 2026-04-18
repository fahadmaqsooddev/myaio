<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommonBacklinkUrl extends Model
{
    use HasFactory;

    protected $table = 'common_backlink_urls';

    protected $fillable = [
        'backlink_url',
        'page_authority',
        'competitor_domain',
        'domain_id',
    ];

    /**
     * A backlink belongs to a domain
     */
    public function domain()
    {
        return $this->belongsTo(CommonBacklinkDomain::class, 'domain_id');
    }
}
