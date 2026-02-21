<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'category', 'price', 'stock_quantity', 'reorder_level', 'is_available'];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}