<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class InventoryItem extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'sku',
        'description',
        'category',
        'brand',
        'cost_price',
        'selling_price',
        'current_stock',
        'minimum_stock',
        'maximum_stock',
        'unit',
        'supplier',
        'expiry_date',
        'storage_location',
        'is_active',
        'images',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'cost_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'current_stock' => 'integer',
        'minimum_stock' => 'integer',
        'maximum_stock' => 'integer',
        'expiry_date' => 'date',
        'is_active' => 'boolean',
        'images' => 'array',
    ];

    /**
     * Get the formatted cost price.
     */
    public function getFormattedCostPriceAttribute(): string
    {
        return '₱' . number_format($this->cost_price, 2);
    }

    /**
     * Get the formatted selling price.
     */
    public function getFormattedSellingPriceAttribute(): string
    {
        return $this->selling_price ? '₱' . number_format($this->selling_price, 2) : 'N/A';
    }

    /**
     * Get the stock status.
     */
    public function getStockStatusAttribute(): string
    {
        if ($this->current_stock <= 0) {
            return 'out_of_stock';
        } elseif ($this->current_stock <= $this->minimum_stock) {
            return 'low_stock';
        } elseif ($this->maximum_stock && $this->current_stock >= $this->maximum_stock) {
            return 'overstock';
        } else {
            return 'in_stock';
        }
    }

    /**
     * Get the stock status color.
     */
    public function getStockStatusColorAttribute(): string
    {
        return match($this->stock_status) {
            'out_of_stock' => 'bg-red-100 text-red-800',
            'low_stock' => 'bg-yellow-100 text-yellow-800',
            'overstock' => 'bg-purple-100 text-purple-800',
            'in_stock' => 'bg-green-100 text-green-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    /**
     * Get the expiry status.
     */
    public function getExpiryStatusAttribute(): ?string
    {
        if (!$this->expiry_date) {
            return null;
        }

        $daysToExpiry = now()->diffInDays($this->expiry_date, false);

        if ($daysToExpiry < 0) {
            return 'expired';
        } elseif ($daysToExpiry <= 30) {
            return 'expiring_soon';
        } else {
            return 'good';
        }
    }

    /**
     * Get the expiry status color.
     */
    public function getExpiryStatusColorAttribute(): string
    {
        return match($this->expiry_status) {
            'expired' => 'bg-red-100 text-red-800',
            'expiring_soon' => 'bg-yellow-100 text-yellow-800',
            'good' => 'bg-green-100 text-green-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    /**
     * Check if item needs reordering.
     */
    public function needsReordering(): bool
    {
        return $this->current_stock <= $this->minimum_stock;
    }

    /**
     * Check if item is expired or expiring soon.
     */
    public function isExpiringSoon(): bool
    {
        return in_array($this->expiry_status, ['expired', 'expiring_soon']);
    }

    /**
     * Scope a query to only include active items.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include items that need reordering.
     */
    public function scopeNeedsReordering($query)
    {
        return $query->whereRaw('current_stock <= minimum_stock');
    }

    /**
     * Scope a query to only include out of stock items.
     */
    public function scopeOutOfStock($query)
    {
        return $query->where('current_stock', '<=', 0);
    }

    /**
     * Scope a query to only include items expiring soon.
     */
    public function scopeExpiringSoon($query)
    {
        return $query->where('expiry_date', '<=', now()->addDays(30))
                    ->where('expiry_date', '>=', now());
    }

    /**
     * Scope a query to only include expired items.
     */
    public function scopeExpired($query)
    {
        return $query->where('expiry_date', '<', now());
    }

    /**
     * Scope a query to filter by category.
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope a query to search items.
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('sku', 'like', "%{$search}%")
              ->orWhere('brand', 'like', "%{$search}%")
              ->orWhere('supplier', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%");
        });
    }

    /**
     * Get sale items for this inventory item.
     */
    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }
}
