<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'cashier_id',
        'barista_id',
        'status',
        'total_amount',
        'notes',
        'completed_at',
    ];

    protected $casts = [
        'completed_at' => 'datetime',
    ];

    /**
     * Get the cashier who created the order
     */
    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    /**
     * Get the barista assigned to the order
     */
    public function barista(): BelongsTo
    {
        return $this->belongsTo(User::class, 'barista_id');
    }

    /**
     * Get all items in the order
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Check if order is pending
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if order is preparing
     */
    public function isPreparing(): bool
    {
        return $this->status === 'preparing';
    }

    /**
     * Check if order is ready
     */
    public function isReady(): bool
    {
        return $this->status === 'ready';
    }

    /**
     * Check if order is completed
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Check if order is cancelled
     */
    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    /**
     * Mark order as preparing
     */
    public function markAsPreparing(): void
    {
        $this->update(['status' => 'preparing']);
    }

    /**
     * Mark order as ready
     */
    public function markAsReady(): void
    {
        $this->update(['status' => 'ready']);
    }

    /**
     * Mark order as completed
     */
    public function markAsCompleted(): void
    {
        $this->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);
    }

    /**
     * Cancel the order
     */
    public function cancel(): void
    {
        $this->update(['status' => 'cancelled']);
    }

    /**
     * Get status badge color
     */
    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'pending' => 'warning',
            'preparing' => 'info',
            'ready' => 'success',
            'completed' => 'secondary',
            'cancelled' => 'danger',
            default => 'light',
        };
    }

    /**
     * Get status icon
     */
    public function getStatusIconAttribute(): string
    {
        return match($this->status) {
            'pending' => 'hourglass-start',
            'preparing' => 'spinner',
            'ready' => 'check-circle',
            'completed' => 'checkmark-done',
            'cancelled' => 'close-circle',
            default => 'question',
        };
    }
}
