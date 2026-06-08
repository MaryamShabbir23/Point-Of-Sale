<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Expense extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'uuid', 'store_id', 'recorded_by', 'category', 'title', 'description',
        'amount', 'expense_date', 'receipt_path', 'sync_status', 'last_synced_at',
    ];

    protected $casts = [
        'amount'         => 'decimal:2',
        'expense_date'   => 'date',
        'last_synced_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Expense $e) {
            if (empty($e->uuid)) $e->uuid = (string) Str::uuid();
        });
    }

    public function store()    { return $this->belongsTo(Store::class); }
    public function recorder() { return $this->belongsTo(Admin::class, 'recorded_by'); }

    public function markSynced(): void
    {
        $this->update(['sync_status' => 'synced', 'last_synced_at' => now()]);
    }
}
