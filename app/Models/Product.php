<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid',
        'store_id',
        'category_id',
        'name',
        'barcode',
        'sku',
        'unit',
        'description',
        'price',
        'cost_price',
        'stock_quantity',
        'low_stock_threshold',
        'is_active',
        'sync_status',
        'last_synced_at',
    ];

    protected $casts = [
        'price'          => 'decimal:2',
        'cost_price'     => 'decimal:2',
        'is_active'      => 'boolean',
        'last_synced_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Product $product) {
            if (empty($product->uuid)) {
                $product->uuid = (string) Str::uuid();
            }
        });
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true)->orderBy('sort_order');
    }

    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function isLowStock(): bool
    {
        return $this->stock_quantity <= $this->low_stock_threshold;
    }

    public static function generateBarcode(): string
    {
        do {
            $digits = '200' . str_pad(rand(0, 999999999), 9, '0', STR_PAD_LEFT);
            $sum = 0;
            for ($i = 0; $i < 12; $i++) {
                $sum += $digits[$i] * ($i % 2 === 0 ? 1 : 3);
            }
            $check   = (10 - ($sum % 10)) % 10;
            $barcode = $digits . $check;
        } while (self::where('barcode', $barcode)->exists());

        return $barcode;
    }

    public function markSynced(): void
    {
        $this->update(['sync_status' => 'synced', 'last_synced_at' => now()]);
    }

    public function markSyncPending(): void
    {
        $this->update(['sync_status' => 'pending']);
    }
}
