<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WebseoUserSubscription extends Model
{
    protected $table = 'webseo_user_subscriptions';

    protected $fillable = [
        'user_id',
        'fullname',
        'business_name',
        'address',
        'street',
        'city',
        'state',
        'postal_code',
        'country',
        'plan_id',
        'interval',
        'current_period_start',
        'current_period_end',
        'cancel_at_period_end',
        'nmi_payment_token',
        'nmi_customer_vault_id',
        'pricing_amount',
        'currency',
    ];

    protected $casts = [
        'cancel_at_period_end' => 'boolean',
        'current_period_start' => 'datetime',
        'current_period_end'   => 'datetime',
    ];

    /**
     * A subscription belongs to a user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * A subscription belongs to a plan.
     */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(WebseoPlan::class, 'plan_id');
    }

    /**
     * Accessor for displaying the full billing address neatly.
     */
    public function getFullAddressAttribute(): string
    {
        return trim(sprintf(
            '%s, %s, %s, %s %s, %s',
            $this->address ?? '',
            $this->street ?? '',
            $this->city ?? '',
            $this->state ?? '',
            $this->postal_code ?? '',
            $this->country ?? ''
        ), ', ');
    }
}
