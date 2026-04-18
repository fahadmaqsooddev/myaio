<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Feature extends Model
{
    use HasFactory;

    protected $table = 'features';

    protected $fillable = [
        'id',
        'name',
        'description',
        'category',
        'NOT',
        'status'
    ];

    protected $casts = [
        'id' => 'integer',
        'status' => 'boolean'
    ];

    // Relationships
    public function plans()
    {
        return $this->belongsToMany(Plan::class, 'plan_features', 'feature_id', 'plan_id');
    }
}
