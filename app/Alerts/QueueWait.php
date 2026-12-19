<?php

declare(strict_types=1);

namespace App\Alerts;

use Illuminate\Database\ConnectionResolverInterface as Database;

/**
 * Tells whether the queue stands still: a mail has waited far longer than a worker needs.
 * Only knows the database queue, which is the one the service runs on.
 */
final readonly class QueueWait
{
    public const TOO_LONG_MINUTES = 15;

    public function __construct(private Database $database) {}

    /** Minutes the oldest job has waited, or null when nothing has waited too long. */
    public function stalledMinutes(): ?int
    {
        $queue = (array) config('queue.connections.'.config('queue.default'));

        if (($queue['driver'] ?? null) !== 'database') {
            return null;
        }

        $jobs = fn () => $this->database->connection($queue['connection'] ?? null)->table($queue['table']);

        // A job a worker took and never finished counts from when it was taken.
        $oldest = collect([
            $jobs()->whereNull('reserved_at')->min('available_at'),
            $jobs()->whereNotNull('reserved_at')->min('reserved_at'),
        ])->filter()->min();

        if ($oldest === null) {
            return null;
        }

        $minutes = intdiv(now()->getTimestamp() - (int) $oldest, 60);

        return $minutes > self::TOO_LONG_MINUTES ? $minutes : null;
    }
}
