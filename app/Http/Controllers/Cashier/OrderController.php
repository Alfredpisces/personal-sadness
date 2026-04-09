<?php

namespace App\Http\Controllers\Cashier;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class OrderController extends Controller
{
    /**
     * Show cashier orders
     */
    public function index()
    {
        $orders = Order::with(['cashier', 'barista', 'items'])
            ->where('cashier_id', auth()->id())
            ->orderByDesc('created_at')
            ->paginate(10);

        $stats = [
            'pending' => Order::where('cashier_id', auth()->id())->where('status', 'pending')->count(),
            'preparing' => Order::where('cashier_id', auth()->id())->where('status', 'preparing')->count(),
            'ready' => Order::where('cashier_id', auth()->id())->where('status', 'ready')->count(),
            'completed' => Order::where('cashier_id', auth()->id())->where('status', 'completed')->count(),
        ];

        return view('cashier.orders.index', compact('orders', 'stats'));
    }

    /**
     * Create new order
     */
    public function create()
    {
        return view('cashier.orders.create');
    }

    /**
     * Store order
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_name' => 'required|string|max:255',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.special_notes' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        try {
            // Calculate total
            $totalAmount = 0;
            foreach ($validated['items'] as $item) {
                $totalAmount += $item['quantity'] * $item['price'];
            }

            // Create order
            $order = Order::create([
                'cashier_id' => auth()->id(),
                'status' => 'pending',
                'total_amount' => $totalAmount,
                'notes' => $validated['notes'] ?? null,
            ]);

            // Add items
            foreach ($validated['items'] as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_name' => $item['product_name'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['quantity'] * $item['price'],
                    'special_notes' => $item['special_notes'] ?? null,
                ]);
            }

            return redirect()->route('cashier.orders.show', $order->id)
                ->with('success', 'Order created successfully! Waiting for barista to confirm.');
        } catch (\Exception $e) {
            return back()->withError('Error creating order: ' . $e->getMessage());
        }
    }

    /**
     * Show single order
     */
    public function show(Order $order)
    {
        // Verify this order belongs to the cashier
        if ($order->cashier_id !== auth()->id()) {
            abort(403);
        }

        return view('cashier.orders.show', compact('order'));
    }

    /**
     * Cancel order
     */
    public function cancel(Order $order)
    {
        if ($order->cashier_id !== auth()->id()) {
            abort(403);
        }

        if ($order->status !== 'pending') {
            return back()->withError('Cannot cancel order that is being prepared or completed.');
        }

        $order->cancel();

        return back()->with('success', 'Order cancelled successfully.');
    }
}
