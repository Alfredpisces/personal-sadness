<?php

namespace App\Http\Controllers\Barista;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class OrderController extends Controller
{
    /**
     * Show barista orders
     */
    public function index()
    {
        $pendingOrders = Order::where('status', 'pending')
            ->with(['cashier', 'items'])
            ->orderBy('created_at')
            ->get();

        $preparingOrders = Order::where('barista_id', auth()->id())
            ->where('status', 'preparing')
            ->with(['cashier', 'items'])
            ->orderBy('created_at')
            ->get();

        $readyOrders = Order::where('status', 'ready')
            ->with(['cashier', 'items'])
            ->orderByDesc('updated_at')
            ->limit(10)
            ->get();

        $stats = [
            'pending' => $pendingOrders->count(),
            'preparing' => $preparingOrders->count(),
            'ready' => $readyOrders->count(),
        ];

        return view('barista.orders.index', compact('pendingOrders', 'preparingOrders', 'readyOrders', 'stats'));
    }

    /**
     * Accept and start preparing order
     */
    public function startPreparing(Order $order)
    {
        if ($order->status !== 'pending') {
            return back()->withError('Order is not available for preparation.');
        }

        $order->update([
            'barista_id' => auth()->id(),
            'status' => 'preparing',
        ]);

        return back()->with('success', 'Order marked as preparing!');
    }

    /**
     * Mark order as ready
     */
    public function markReady(Order $order)
    {
        if ($order->barista_id !== auth()->id() || $order->status !== 'preparing') {
            abort(403);
        }

        $order->markAsReady();

        return back()->with('success', 'Order ready for pickup!');
    }

    /**
     * View order details
     */
    public function show(Order $order)
    {
        return view('barista.orders.show', compact('order'));
    }
}
