<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SaleItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'sale_id',
        'product_id',
        'product_name',
        'barcode',
        'quantity',
        'unit_price',
        'cost_price',
        'subtotal',
        'sync_status',
        'last_synced_at',
    ];

    protected $casts = [
        'unit_price'     => 'decimal:2',
        'cost_price'     => 'decimal:2',
        'subtotal'       => 'decimal:2',
        'last_synced_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (SaleItem $item) {
            if (empty($item->uuid)) {
                $item->uuid = (string) Str::uuid();
            }
        });
    }

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
