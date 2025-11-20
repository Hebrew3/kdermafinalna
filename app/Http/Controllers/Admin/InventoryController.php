<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    /**
     * Display a listing of the inventory.
     */
    public function index(Request $request)
    {
        $query = InventoryItem::query();

        // Filter by category
        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        // Filter by stock status
        if ($request->filled('stock_status')) {
            switch ($request->stock_status) {
                case 'out_of_stock':
                    $query->outOfStock();
                    break;
                case 'low_stock':
                    $query->needsReordering();
                    break;
                case 'in_stock':
                    $query->where('current_stock', '>', 0)
                          ->whereRaw('current_stock > minimum_stock');
                    break;
            }
        }

        // Filter by expiry status
        if ($request->filled('expiry_status')) {
            switch ($request->expiry_status) {
                case 'expired':
                    $query->expired();
                    break;
                case 'expiring_soon':
                    $query->expiringSoon();
                    break;
            }
        }

        // Search functionality
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter by active status
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $items = $query->orderBy('name')
                      ->paginate(15);

        // Get statistics
        $stats = [
            'total_items' => InventoryItem::active()->count(),
            'out_of_stock' => InventoryItem::active()->outOfStock()->count(),
            'low_stock' => InventoryItem::active()->needsReordering()->count(),
            'expiring_soon' => InventoryItem::active()->expiringSoon()->count(),
            'total_value' => InventoryItem::active()->sum(DB::raw('current_stock * cost_price')),
        ];

        // Get categories
        $categories = InventoryItem::select('category')
            ->distinct()
            ->whereNotNull('category')
            ->pluck('category')
            ->sort();

        return view('admin.inventory.index', compact('items', 'stats', 'categories'));
    }

    /**
     * Show the form for creating a new inventory item.
     */
    public function create()
    {
        // Get existing categories for dropdown
        $categories = InventoryItem::select('category')
            ->distinct()
            ->whereNotNull('category')
            ->pluck('category')
            ->sort();

        return view('admin.inventory.create', compact('categories'));
    }

    /**
     * Store a newly created inventory item.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:255|unique:inventory_items,sku',
            'description' => 'nullable|string',
            'category' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'cost_price' => 'required|numeric|min:0',
            'selling_price' => 'nullable|numeric|min:0',
            'current_stock' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
            'maximum_stock' => 'nullable|integer|min:0',
            'unit' => 'required|string|max:50',
            'supplier' => 'nullable|string|max:255',
            'expiry_date' => 'nullable|date|after:today',
            'storage_location' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        // Generate SKU if not provided
        if (empty($request->sku)) {
            $request->merge(['sku' => $this->generateSKU($request->name, $request->category)]);
        }

        InventoryItem::create($request->all());

        return redirect()->route('admin.inventory.index')
                        ->with('success', 'Inventory item created successfully.');
    }

    /**
     * Display the specified inventory item.
     */
    public function show(InventoryItem $inventoryItem)
    {
        return view('admin.inventory.show', compact('inventoryItem'));
    }

    /**
     * Show the form for editing the specified inventory item.
     */
    public function edit(InventoryItem $inventoryItem)
    {
        // Get existing categories for dropdown
        $categories = InventoryItem::select('category')
            ->distinct()
            ->whereNotNull('category')
            ->pluck('category')
            ->sort();

        return view('admin.inventory.edit', compact('inventoryItem', 'categories'));
    }

    /**
     * Update the specified inventory item.
     */
    public function update(Request $request, InventoryItem $inventoryItem)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:255|unique:inventory_items,sku,' . $inventoryItem->id,
            'description' => 'nullable|string',
            'category' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'cost_price' => 'required|numeric|min:0',
            'selling_price' => 'nullable|numeric|min:0',
            'current_stock' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
            'maximum_stock' => 'nullable|integer|min:0',
            'unit' => 'required|string|max:50',
            'supplier' => 'nullable|string|max:255',
            'expiry_date' => 'nullable|date',
            'storage_location' => 'nullable|string|max:255',
            'is_active' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        $inventoryItem->update($request->all());

        return redirect()->route('admin.inventory.index')
                        ->with('success', 'Inventory item updated successfully.');
    }

    /**
     * Remove the specified inventory item.
     */
    public function destroy(InventoryItem $inventoryItem)
    {
        $inventoryItem->delete();

        return redirect()->route('admin.inventory.index')
                        ->with('success', 'Inventory item deleted successfully.');
    }

    /**
     * Update stock quantity.
     */
    public function updateStock(Request $request, InventoryItem $inventoryItem)
    {
        $request->validate([
            'quantity' => 'required|integer',
            'type' => 'required|in:add,subtract,set',
            'notes' => 'nullable|string|max:500',
        ]);

        $oldStock = $inventoryItem->current_stock;

        switch ($request->type) {
            case 'add':
                $newStock = $oldStock + $request->quantity;
                break;
            case 'subtract':
                $newStock = max(0, $oldStock - $request->quantity);
                break;
            case 'set':
                $newStock = max(0, $request->quantity);
                break;
        }

        $inventoryItem->update(['current_stock' => $newStock]);

        return response()->json([
            'success' => true,
            'message' => 'Stock updated successfully.',
            'old_stock' => $oldStock,
            'new_stock' => $newStock,
        ]);
    }

    /**
     * Get low stock items.
     */
    public function lowStock()
    {
        $items = InventoryItem::active()
            ->needsReordering()
            ->orderBy('current_stock')
            ->paginate(15);

        return view('admin.inventory.low-stock', compact('items'));
    }

    /**
     * Get expiring items.
     */
    public function expiring()
    {
        $items = InventoryItem::active()
            ->where(function($query) {
                $query->expiringSoon()->orWhere(function($q) {
                    $q->expired();
                });
            })
            ->orderBy('expiry_date')
            ->paginate(15);

        return view('admin.inventory.expiring', compact('items'));
    }

    /**
     * Toggle inventory item status.
     */
    public function toggleStatus(InventoryItem $inventoryItem)
    {
        $inventoryItem->is_active = !$inventoryItem->is_active;
        $inventoryItem->save();

        $status = $inventoryItem->is_active ? 'activated' : 'deactivated';
        
        return redirect()->route('admin.inventory.index')
                        ->with('success', "Inventory item {$status} successfully.");
    }

    /**
     * Generate SKU for inventory item.
     */
    private function generateSKU($name, $category): string
    {
        $prefix = strtoupper(substr($category, 0, 3));
        $namePart = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $name), 0, 3));
        $timestamp = now()->format('ymd');
        
        $baseSKU = $prefix . $namePart . $timestamp;
        
        // Ensure uniqueness
        $counter = 1;
        $sku = $baseSKU;
        
        while (InventoryItem::where('sku', $sku)->exists()) {
            $sku = $baseSKU . str_pad($counter, 2, '0', STR_PAD_LEFT);
            $counter++;
        }
        
        return $sku;
    }
}
