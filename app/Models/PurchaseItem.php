<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PurchaseItem extends Model
{
    protected $fillable = [
        'uuid', 'purchase_id', 'product_id', 'product_name',
        'quantity', 'quantity_received', 'unit_cost', 'subtotal',
    ];

    protected $casts = [
        'unit_cost' => 'decimal:2',
        'subtotal'  => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function (PurchaseItem $item) {
            if (empty($item->uuid)) $item->uuid = (string) Str::uuid();
        });
    }

    public function purchase() { return $this->belongsTo(Purchase::class); }
    public function product()  { return $this->belongsTo(Product::class); }
}
