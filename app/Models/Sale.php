<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_id',
        'cashier_id',
        'subtotal',
        'tax',
        'total',
        'payment_method',
        'cash_tendered',
        'change_amount',
        'note',
    ];

    protected $casts = [
        'subtotal'      => 'decimal:2',
        'tax'           => 'decimal:2',
        'total'         => 'decimal:2',
        'cash_tendered' => 'decimal:2',
        'change_amount' => 'decimal:2',
    ];

    public function cashier()
    {
        return $this->belongsTo(Admin::class, 'cashier_id');
    }

    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function invoiceNumber(): string
    {
        return 'INV-' . str_pad($this->id, 5, '0', STR_PAD_LEFT);
    }
}
