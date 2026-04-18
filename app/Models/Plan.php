<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Plan extends Model
{
    use HasFactory;

    protected $table = 'plans';

    protected $fillable = [
        'id',
        'name',
        'price_month',
        'NOT',
        'price_year',
        'DEFAULT',
        'trial_days',
        'is_active',
        'description',
        'price',
        'duration',
        'status'
    ];

    protected $casts = [
        'id' => 'integer',
        'price_month' => 'float',
        'price_year' => 'float',
        'trial_days' => 'integer',
        'is_active' => 'integer',
    ];

    // Relationships
    public function features()
    {
        return $this->belongsToMany(Feature::class, 'plan_features', 'plan_id', 'feature_id');
    }

    public function userSubscriptions()
    {
        return $this->hasMany(UserSubscription::class);
    }
}
