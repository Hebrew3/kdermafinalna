<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryItem;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    /**
     * Display the POS interface.
     */
    public function index()
    {
        $products = InventoryItem::active()
            ->where('current_stock', '>', 0)
            ->whereNotNull('selling_price')
            ->orderBy('name')
            ->get();

        $clients = User::where('role', 'client')
            ->orderBy('first_name')
            ->get();

        return view('admin.pos.index', compact('products', 'clients'));
    }

    /**
     * Get available products for POS.
     */
    public function getProducts(Request $request)
    {
        $query = InventoryItem::active()
            ->where('current_stock', '>', 0)
            ->whereNotNull('selling_price');

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        $products = $query->orderBy('name')->get();

        return response()->json($products);
    }

    /**
     * Process a sale.
     */
    public function processSale(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.inventory_item_id' => 'required|exists:inventory_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'subtotal' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'amount_paid' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,card,gcash,paymaya,other',
            'client_id' => 'nullable|exists:users,id',
            'notes' => 'nullable|string|max:1000',
        ]);

        DB::beginTransaction();

        try {
            // Validate stock availability
            foreach ($request->items as $item) {
                $inventoryItem = InventoryItem::findOrFail($item['inventory_item_id']);
                
                if ($inventoryItem->current_stock < $item['quantity']) {
                    return response()->json([
                        'success' => false,
                        'message' => "Insufficient stock for {$inventoryItem->name}. Available: {$inventoryItem->current_stock}",
                    ], 400);
                }
            }

            // Calculate change
            $change = max(0, $request->amount_paid - $request->total_amount);

            // Create sale
            $sale = Sale::create([
                'user_id' => auth()->id(),
                'client_id' => $request->client_id,
                'subtotal' => $request->subtotal,
                'discount' => $request->discount ?? 0,
                'tax' => $request->tax ?? 0,
                'total_amount' => $request->total_amount,
                'amount_paid' => $request->amount_paid,
                'change' => $change,
                'payment_method' => $request->payment_method,
                'status' => 'completed',
                'notes' => $request->notes,
            ]);

            // Create sale items and update inventory
            foreach ($request->items as $item) {
                $inventoryItem = InventoryItem::findOrFail($item['inventory_item_id']);
                
                $subtotal = $item['unit_price'] * $item['quantity'];
                $discount = $item['discount'] ?? 0;
                $total = $subtotal - $discount;

                // Create sale item
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'inventory_item_id' => $inventoryItem->id,
                    'item_name' => $inventoryItem->name,
                    'item_sku' => $inventoryItem->sku,
                    'unit_price' => $item['unit_price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $subtotal,
                    'discount' => $discount,
                    'total' => $total,
                ]);

                // Reduce inventory stock
                $inventoryItem->decrement('current_stock', $item['quantity']);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Sale processed successfully.',
                'sale' => $sale->load('items'),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Error processing sale: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get sale receipt.
     */
    public function getReceipt(Sale $sale)
    {
        $sale->load(['items.inventoryItem', 'user', 'client']);
        
        return view('admin.pos.receipt', compact('sale'));
    }

    /**
     * Print receipt.
     */
    public function printReceipt(Sale $sale)
    {
        $sale->load(['items.inventoryItem', 'user', 'client']);
        
        return view('admin.pos.print-receipt', compact('sale'));
    }
}
