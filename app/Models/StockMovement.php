<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class StockMovement extends Model
{
    protected $fillable = [
        'uuid', 'store_id', 'product_id', 'admin_id',
        'type', 'quantity', 'quantity_before', 'quantity_after',
        'reference_type', 'reference_id', 'note',
        'sync_status', 'last_synced_at',
    ];

    protected $casts = [
        'last_synced_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (StockMovement $sm) {
            if (empty($sm->uuid)) $sm->uuid = (string) Str::uuid();
        });
    }

    public function store()   { return $this->belongsTo(Store::class); }
    public function product() { return $this->belongsTo(Product::class); }
    public function admin()   { return $this->belongsTo(Admin::class); }

    public function reference()
    {
        return $this->morphTo('reference');
    }
}
