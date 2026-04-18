<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KeywordSearchHistory extends Model
{
    protected $table='keyword_search_history';
    protected $fillable = ['user_id', 'keyword', 'country_code','location','search_date'];

}
