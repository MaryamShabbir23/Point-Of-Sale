<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Sale extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid',
        'store_id',
        'cashier_id',
        'customer_id',
        'subtotal',
        'tax',
        'discount_type',
        'discount_amount',
        'total',
        'payment_method',
        'cash_tendered',
        'change_amount',
        'status',
        'note',
        'sync_status',
        'last_synced_at',
    ];

    protected $casts = [
        'subtotal'        => 'decimal:2',
        'tax'             => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total'           => 'decimal:2',
        'cash_tendered'   => 'decimal:2',
        'change_amount'   => 'decimal:2',
        'last_synced_at'  => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Sale $sale) {
            if (empty($sale->uuid)) {
                $sale->uuid = (string) Str::uuid();
            }
        });
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function cashier()
    {
        return $this->belongsTo(Admin::class, 'cashier_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function invoiceNumber(): string
    {
        return 'INV-' . str_pad($this->id, 6, '0', STR_PAD_LEFT);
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
