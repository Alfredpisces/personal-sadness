<?php

namespace App\Http\Controllers\Manager;

use App\Models\InventoryItem;
use App\Models\StockLog;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class InventoryController extends Controller
{
    /**
     * Get all inventory items
     */
    public function getItems()
    {
        return response()->json(InventoryItem::all());
    }

    /**
     * Store a new inventory item
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'category' => 'required|string',
                'price' => 'required|numeric|min:0',
                'cost' => 'required|numeric|min:0',
                'current_stock' => 'required|integer|min:0',
                'par_level' => 'required|integer|min:1',
                'reorder_point' => 'required|integer|min:0',
                'reorder_quantity' => 'required|integer|min:1',
            ]);

            $item = InventoryItem::create($validated);

            // Log initial stock
            StockLog::create([
                'inventory_item_id' => $item->id,
                'transaction_type' => 'initial',
                'quantity_change' => $item->current_stock,
                'quantity_before' => 0,
                'quantity_after' => $item->current_stock,
                'reason' => 'Initial stock entry',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Item added successfully',
                'item' => $item,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Index method for manager inventory page
     */
    public function index()
    {
        $items = InventoryItem::all();
        $suppliers = \App\Models\Supplier::all();

        return view('manager.inventory.index', [
            'items' => $items,
            'suppliers' => $suppliers,
        ]);
    }

    /**
     * Deduct stock when order is completed
     */
    public function deductStock(Request $request)
    {
        try {
            $validated = $request->validate([
                'inventory_item_id' => 'required|exists:inventory_items,id',
                'quantity' => 'required|integer|min:1',
                'order_id' => 'nullable|integer',
            ]);

            $item = InventoryItem::findOrFail($validated['inventory_item_id']);
            $quantity = $validated['quantity'];

            if ($item->current_stock < $quantity) {
                return response()->json([
                    'success' => false,
                    'message' => "Insufficient stock. Available: {$item->current_stock}, Requested: {$quantity}",
                    'available' => $item->current_stock,
                ], 400);
            }

            $quantityBefore = $item->current_stock;
            $item->current_stock -= $quantity;
            $item->save();

            StockLog::create([
                'inventory_item_id' => $item->id,
                'transaction_type' => 'sale',
                'quantity_change' => -$quantity,
                'quantity_before' => $quantityBefore,
                'quantity_after' => $item->current_stock,
                'reason' => "Order #" . ($validated['order_id'] ?? 'N/A'),
            ]);

            $needsReorder = $item->current_stock <= $item->reorder_point;

            return response()->json([
                'success' => true,
                'message' => "Stock updated successfully",
                'item' => $item,
                'needsReorder' => $needsReorder,
                'reorderSuggestion' => $needsReorder ? $item->reorder_quantity : null,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Add stock
     */
    public function addStock(Request $request)
    {
        try {
            $validated = $request->validate([
                'inventory_item_id' => 'required|exists:inventory_items,id',
                'quantity' => 'required|integer|min:1',
                'reason' => 'required|string|in:reorder,adjustment,return,inventory_count',
                'notes' => 'nullable|string',
            ]);

            $item = InventoryItem::findOrFail($validated['inventory_item_id']);
            $quantity = $validated['quantity'];
            $newStock = $item->current_stock + $quantity;

            $maxAllowed = $item->par_level * 1.5;
            if ($newStock > $maxAllowed) {
                return response()->json([
                    'success' => false,
                    'message' => "Adding {$quantity} units would exceed maximum stock of " . round($maxAllowed),
                    'currentStock' => $item->current_stock,
                    'maxAllowed' => round($maxAllowed),
                    'suggestion' => "Consider adding only " . round($maxAllowed - $item->current_stock) . " units",
                ], 400);
            }

            $quantityBefore = $item->current_stock;
            $item->current_stock = $newStock;
            $item->save();

            StockLog::create([
                'inventory_item_id' => $item->id,
                'transaction_type' => 'restock',
                'quantity_change' => $quantity,
                'quantity_before' => $quantityBefore,
                'quantity_after' => $item->current_stock,
                'reason' => ucfirst($validated['reason']) . ($validated['notes'] ? ": " . $validated['notes'] : ""),
            ]);

            return response()->json([
                'success' => true,
                'message' => "Stock added successfully",
                'item' => $item,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Get stock alerts
     */
    public function getAlerts()
    {
        $items = InventoryItem::all();

        $alerts = [
            'critical' => [],
            'low' => [],
            'overstock' => [],
            'optimal' => [],
        ];

        foreach ($items as $item) {
            $percentage = ($item->current_stock / $item->par_level) * 100;

            if ($item->current_stock <= $item->reorder_point) {
                $alerts['critical'][] = [
                    'id' => $item->id,
                    'name' => $item->name,
                    'current' => $item->current_stock,
                    'reorder_point' => $item->reorder_point,
                    'reorder_quantity' => $item->reorder_quantity,
                    'percentage' => round($percentage, 2),
                ];
            } elseif ($item->current_stock < $item->par_level * 0.5) {
                $alerts['low'][] = [
                    'id' => $item->id,
                    'name' => $item->name,
                    'current' => $item->current_stock,
                    'par_level' => $item->par_level,
                    'percentage' => round($percentage, 2),
                ];
            } elseif ($item->current_stock > $item->par_level * 1.2) {
                $alerts['overstock'][] = [
                    'id' => $item->id,
                    'name' => $item->name,
                    'current' => $item->current_stock,
                    'par_level' => $item->par_level,
                    'excess' => $item->current_stock - $item->par_level,
                    'percentage' => round($percentage, 2),
                ];
            } else {
                $alerts['optimal'][] = [
                    'id' => $item->id,
                    'name' => $item->name,
                    'current' => $item->current_stock,
                    'par_level' => $item->par_level,
                    'percentage' => round($percentage, 2),
                ];
            }
        }

        return response()->json($alerts);
    }

    /**
     * Get stock history
     */
    public function getStockHistory($itemId)
    {
        $logs = StockLog::where('inventory_item_id', $itemId)
            ->orderByDesc('created_at')
            ->get();

        return response()->json($logs);
    }

    /**
     * Delete inventory item
     */
    public function destroy($id)
    {
        try {
            $item = InventoryItem::findOrFail($id);
            StockLog::where('inventory_item_id', $id)->delete();
            $item->delete();

            return response()->json([
                'success' => true,
                'message' => 'Item deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Update inventory item
     */
    public function update(Request $request, $id)
    {
        try {
            $item = InventoryItem::findOrFail($id);

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'category' => 'required|string',
                'price' => 'required|numeric|min:0',
                'cost' => 'required|numeric|min:0',
                'par_level' => 'required|integer|min:1',
                'reorder_point' => 'required|integer|min:0',
                'reorder_quantity' => 'required|integer|min:1',
            ]);

            $item->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Item updated successfully',
                'item' => $item,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
