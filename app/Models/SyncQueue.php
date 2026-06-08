<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SyncQueue extends Model
{
    protected $table = 'sync_queue';

    protected $fillable = [
        'store_id', 'entity_type', 'entity_uuid', 'action',
        'payload', 'status', 'attempts', 'last_attempted_at', 'error_message',
    ];

    protected $casts = [
        'payload'           => 'array',
        'attempts'          => 'integer',
        'last_attempted_at' => 'datetime',
    ];

    public function store() { return $this->belongsTo(Store::class); }

    public function scopePending($q)    { return $q->where('status', 'pending'); }
    public function scopeFailed($q)     { return $q->where('status', 'failed'); }
    public function scopeForStore($q, int $storeId) { return $q->where('store_id', $storeId); }

    public function markProcessing(): void
    {
        $this->update(['status' => 'processing', 'last_attempted_at' => now()]);
    }

    public function markSynced(): void
    {
        $this->update(['status' => 'synced']);
    }

    public function markFailed(string $error): void
    {
        $this->update([
            'status'        => 'failed',
            'error_message' => $error,
            'attempts'      => $this->attempts + 1,
        ]);
    }
}
