<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SyncLog extends Model
{
    protected $fillable = [
        'store_id', 'direction', 'entity_type',
        'sync_started_at', 'sync_completed_at',
        'records_processed', 'records_succeeded', 'records_failed',
        'status', 'error_message',
    ];

    protected $casts = [
        'sync_started_at'   => 'datetime',
        'sync_completed_at' => 'datetime',
    ];

    public function store() { return $this->belongsTo(Store::class); }

    public function complete(int $processed, int $succeeded, int $failed): void
    {
        $this->update([
            'sync_completed_at'  => now(),
            'records_processed'  => $processed,
            'records_succeeded'  => $succeeded,
            'records_failed'     => $failed,
            'status'             => $failed === 0 ? 'completed' : 'failed',
        ]);
    }
}
