<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LocalCitationOrder extends Model
{
    use HasFactory;

    protected $table = 'local_citation_orders';

    protected $fillable = [
        'order_id',
        'client_id',
        'business_data',
        'status',
        'last_synced_at',
    ];

    protected $casts = [
        'business_data'  => 'array',
        'last_synced_at' => 'datetime',
        'created_at'     => 'datetime',
        'updated_at'     => 'datetime',
    ];

    protected $attributes = [
        'status' => 'pending',
    ];

    /**
     * Get the user that owns the citation order.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    /**
     * Get all submissions for this order.
     */
    public function submissions()
    {
        return $this->hasMany(LocalCitationSubmission::class, 'order_id', 'order_id');
    }

    /**
     * Check if order is completed.
     */
    public function isCompleted()
    {
        if ($this->status === 'completed') {
            return true;
        }

        $total = $this->submissions()->count();

        $finalStatuses = $this->submissions()
            ->whereIn('status', ['live', 'expired'])
            ->count();

        return $total === 7 && $finalStatuses === 7;
    }

    /**
     * Check if order needs sync.
     */
    public function needsSync()
    {
        return ! $this->last_synced_at ||
        $this->last_synced_at->lt(now()->subMinutes(1));
    }

    /**
     * Calculate completion percentage.
     */
    public function getCompletionPercentageAttribute()
    {
        $total = $this->submissions()->count();
        if ($total === 0) {
            return 0;
        }

        $live = $this->submissions()->where('status', 'live')->count();
        return round(($live / $total) * 100, 2);
    }

    /**
     * Get counts for dashboard display.
     */
    public function getStatsAttribute()
    {
        $submissions = $this->submissions;
        $total       = $submissions->count();
        $live        = $submissions->where('status', 'live')->count();

        return [
            'total_aggregators'       => $total,
            'live_aggregators'        => $live,
            'pending_aggregators'     => $submissions->where('status', 'pending')->count(),
            'in_progress_aggregators' => $submissions->where('status', 'in_progress')->count(),
            'completion_percentage'   => $total > 0 ? round(($live / $total) * 100, 2) : 0,
        ];
    }

    /**
     * Generate next order ID.
     */
    public static function generateOrderId()
    {
        $lastOrder  = self::orderBy('id', 'desc')->first();
        $nextNumber = $lastOrder ? ((int) str_replace('CIT-', '', $lastOrder->order_id) + 1) : 1;
        return 'CIT-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Scope a query to only include active orders.
     */
    public function scopeActive($query)
    {
        return $query->whereIn('status', ['pending', 'in_progress']);
    }

    /**
     * Scope a query to only include completed orders.
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope a query to only include orders that need sync.
     */
    public function scopeNeedsSync($query)
    {
        return $query->where(function ($q) {
                $q->whereNull('last_synced_at')
                    ->orWhere('last_synced_at', '<', now()->subHours(12));
            });
    }
}
