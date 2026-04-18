<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
class SeoFeedback extends Model
{
    use HasFactory;
    protected $table = 'seo_feedback';
     protected $primaryKey = 'id';
    protected $fillable = [
        'user_id',
        'description',
        'screenshot_url',
    ];
    public $timestamps = true;

    // Optional: define date casting for datetime columns
    protected $casts = [
        'screenshot_url' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
