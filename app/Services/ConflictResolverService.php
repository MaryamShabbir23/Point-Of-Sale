<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;

/**
 * Decides which version of a record wins when a sync conflict is detected.
 *
 * A conflict occurs when:
 *   - A record exists both locally and on the server.
 *   - Both have been modified since the last successful sync.
 *
 * Strategies (configured in config/sync.php):
 *   'server_wins'  — remote record always overrides local.
 *   'latest_wins'  — whichever updated_at timestamp is newer wins.
 */
class ConflictResolverService
{
    public function __construct(
        private readonly string $strategy,
    ) {}

    /**
     * Resolve a conflict between a local model and an incoming remote payload.
     *
     * @param  Model  $local           The locally stored Eloquent model.
     * @param  array  $remotePayload   The full attribute array from the server.
     * @return array  The winning attribute set to persist locally.
     */
    public function resolve(Model $local, array $remotePayload): array
    {
        return match ($this->strategy) {
            'server_wins' => $remotePayload,
            'latest_wins' => $this->resolveByTimestamp($local, $remotePayload),
            default       => $remotePayload,
        };
    }

    private function resolveByTimestamp(Model $local, array $remote): array
    {
        $localUpdated  = $local->updated_at?->timestamp ?? 0;
        $remoteUpdated = isset($remote['updated_at'])
            ? strtotime($remote['updated_at'])
            : 0;

        return $remoteUpdated >= $localUpdated ? $remote : $local->toArray();
    }

    public function getStrategy(): string
    {
        return $this->strategy;
    }
}
