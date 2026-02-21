<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        // Validate request
        $request->validate([
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        return DB::transaction(function () use ($request) {
            // 1. Create the Order
            $order = Order::create([
                'order_number' => 'CE-' . strtoupper(uniqid()),
                'customer_name' => $request->customer_name,
                'total_amount' => 0,
                'status' => 'pending',
            ]);

            $total = 0;

            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);
                
                // 2. Check if stock is available
                if ($product->stock_quantity < $item['quantity']) {
                    throw new \Exception("Insufficient stock for {$product->name}");
                }

                // 3. Create Order Item
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                ]);

                // 4. Deduct Inventory
                $product->decrement('stock_quantity', $item['quantity']);

                $total += ($product->price * $item['quantity']);
            }

            // 5. Update Total Amount
            $order->update(['total_amount' => $total]);

            return response()->json(['message' => 'Order processed successfully', 'order' => $order]);
        });
    }
}