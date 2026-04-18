<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommonBacklinkDomain extends Model
{
    use HasFactory;

    protected $table = 'common_backlink_domains';

    protected $fillable = [
        'audit_id',
        'domain',
        'domain_authority',
        'competitors_with_links',
    ];

    /**
     * A domain can have many backlink URLs
     */
    public function backlinks()
    {
        return $this->hasMany(CommonBacklinkUrl::class, 'domain_id');
    }
}
