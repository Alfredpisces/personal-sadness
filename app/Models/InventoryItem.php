<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InventoryItem extends Model
{
    protected $fillable = [
        'name',
        'category',
        'price',
        'cost',
        'current_stock',
        'par_level',
        'reorder_point',
        'reorder_quantity',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'cost' => 'decimal:2',
        'current_stock' => 'integer',
        'par_level' => 'integer',
        'reorder_point' => 'integer',
        'reorder_quantity' => 'integer',
    ];

    protected $appends = ['stock_status', 'stock_percentage'];

    /**
     * Get stock logs for this item
     */
    public function stockLogs(): HasMany
    {
        return $this->hasMany(StockLog::class);
    }

    /**
     * Get stock status
     */
    public function getStockStatusAttribute(): string
    {
        if ($this->current_stock <= $this->reorder_point) {
            return 'critical';
        } elseif ($this->current_stock < $this->par_level * 0.5) {
            return 'low';
        } elseif ($this->current_stock > $this->par_level * 1.2) {
            return 'overstock';
        }
        return 'optimal';
    }

    /**
     * Get stock percentage
     */
    public function getStockPercentageAttribute(): float
    {
        if ($this->par_level == 0) {
            return 0;
        }
        return ($this->current_stock / $this->par_level) * 100;
    }

    /**
     * Check if needs reorder
     */
    public function needsReorder(): bool
    {
        return $this->current_stock <= $this->reorder_point;
    }

    /**
     * Check if overstocked
     */
    public function isOverstocked(): bool
    {
        return $this->current_stock > $this->par_level * 1.2;
    }
}
