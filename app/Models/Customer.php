<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Customer extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'uuid', 'store_id', 'name', 'phone', 'email', 'address',
        'credit_limit', 'balance', 'is_active', 'sync_status', 'last_synced_at',
    ];

    protected $casts = [
        'credit_limit'   => 'decimal:2',
        'balance'        => 'decimal:2',
        'is_active'      => 'boolean',
        'last_synced_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Customer $c) {
            if (empty($c->uuid)) $c->uuid = (string) Str::uuid();
        });
    }

    public function store()   { return $this->belongsTo(Store::class); }
    public function sales()   { return $this->hasMany(Sale::class); }

    public function markSynced(): void
    {
        $this->update(['sync_status' => 'synced', 'last_synced_at' => now()]);
    }
}
