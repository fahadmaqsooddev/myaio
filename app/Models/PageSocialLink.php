<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageSocialLink extends Model
{
    protected $table = 'page_social_links';
    protected $fillable = ['audit_id', 'platform', 'url'];
}
