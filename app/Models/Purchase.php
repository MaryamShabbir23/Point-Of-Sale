<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Purchase extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'uuid', 'store_id', 'supplier_id', 'received_by', 'reference_number',
        'subtotal', 'tax', 'total', 'status', 'purchase_date', 'note',
        'sync_status', 'last_synced_at',
    ];

    protected $casts = [
        'subtotal'       => 'decimal:2',
        'tax'            => 'decimal:2',
        'total'          => 'decimal:2',
        'purchase_date'  => 'date',
        'last_synced_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Purchase $p) {
            if (empty($p->uuid)) $p->uuid = (string) Str::uuid();
        });
    }

    public function store()    { return $this->belongsTo(Store::class); }
    public function supplier() { return $this->belongsTo(Supplier::class); }
    public function receiver() { return $this->belongsTo(Admin::class, 'received_by'); }
    public function items()    { return $this->hasMany(PurchaseItem::class); }

    public function markSynced(): void
    {
        $this->update(['sync_status' => 'synced', 'last_synced_at' => now()]);
    }
}
