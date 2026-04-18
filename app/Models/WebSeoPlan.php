<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebseoPlan extends Model
{
    protected $table = 'webseo_plans';

    protected $fillable = [
        'name',
        'currency',
        'is_offer',
        'price_monthly',
        'price_quarterly',
        'price_yearly',
        'plan_detail',
    ];

    protected $casts = [
        'is_offer'        => 'boolean',
        'price_monthly'   => 'decimal:2',
        'price_quarterly' => 'decimal:2',
        'price_yearly'    => 'decimal:2',
        'plan_detail'     => 'array', // MySQL JSON column auto-casted to array
    ];

    /**
     * Helper to return all prices in one array.
     */
    public function getPricesAttribute(): array
    {
        return [
            'month'   => (string) $this->price_monthly,
            'quarter' => (string) $this->price_quarterly,
            'year'    => (string) $this->price_yearly,
        ];
    }

    /**
     * Optional: scope for active offers
     */
    public function scopeOffers($query)
    {
        return $query->where('is_offer', true);
    }
}
