<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Token extends Model
{
    use HasFactory;

    protected $table = 'token';
    
    // Set primary key to user_id since there's no id column
    protected $primaryKey = 'user_id';
    
    // Disable timestamps since we use created_date
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'access_toke',
        'refresh_toke',
        'status',
        'created_date',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'status' => 'integer',
    ];

    protected $dates = [
        'created_date',
    ];

}
