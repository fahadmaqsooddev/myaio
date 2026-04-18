<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageJavascript extends Model
{
    protected $table = 'page_javascript';
    protected $fillable = ['audit_id', 'file_url', 'issue'];
}
