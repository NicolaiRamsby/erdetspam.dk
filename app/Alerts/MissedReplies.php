<?php

declare(strict_types=1);

namespace App\Alerts;

use App\Jobs\ForwardContactMail;
use App\Jobs\ProcessInboundMail;
use App\Jobs\SendDailyLimitNotice;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Cache\Repository as Cache;
use Throwable;

/**
 * Counts the citizens who did not get an answer, so the operator can be told. Numbers and
 * class names only: never a sender, a subject or an exception message, because a message
 * from the mail provider can hold a citizen's address.
 */
final class MissedReplies
{
    /** How long a failed job, and the mail inside it, is kept. /privatliv promises under a day. */
    public const KEPT_HOURS = 12;

    private const REPLIES = 'alerts:failed:replies';

    private const NOTICES = 'alerts:failed:notices';

    private const CONTACTS = 'alerts:failed:contacts';

    private const OTHER = 'alerts:failed:other';

    private const REFUSED = 'alerts:refused';

    private const ERRORS = 'alerts:errors';

    private const SINCE = 'alerts:since';

    private const FIRST_FAILURE = 'alerts:first-failure';

    // Long enough to outlive a mail provider that is down for days, short enough to never pile up.
    private const TTL = 7 * 86400;

    public function __construct(private readonly Cache $cache) {}

    /** A job has used up all its tries. Counting must never turn into a second failure. */
    public function failed(string $job, Throwable $exception): void
    {
        try {
            $this->count(match ($job) {
                ProcessInboundMail::class => self::REPLIES,
                SendDailyLimitNotice::class => self::NOTICES,
                ForwardContactMail::class => self::CONTACTS,
                default => self::OTHER,
            });

            if ($job === ProcessInboundMail::class) {
                $this->cache->add(self::FIRST_FAILURE, now()->getTimestamp(), self::TTL);
            }

            $errors = (array) $this->cache->get(self::ERRORS, []);
            $error = class_basename($exception);

            if (! in_array($error, $errors, true)) {
                $this->cache->put(self::ERRORS, [...$errors, $error], self::TTL);
            }
        } catch (Throwable $failure) {
            report($failure);
        }
    }

    /** A mail was turned away because the limit for the whole service was reached. */
    public function refused(): void
    {
        try {
            $this->count(self::REFUSED);
        } catch (Throwable $failure) {
            report($failure);
        }
    }

    public function pending(): MissedReport
    {
        $since = $this->cache->get(self::SINCE);
        $firstFailure = $this->cache->get(self::FIRST_FAILURE);

        return new MissedReport(
            replies: (int) $this->cache->get(self::REPLIES, 0),
            notices: (int) $this->cache->get(self::NOTICES, 0),
            contacts: (int) $this->cache->get(self::CONTACTS, 0),
            other: (int) $this->cache->get(self::OTHER, 0),
            refused: (int) $this->cache->get(self::REFUSED, 0),
            errors: array_values((array) $this->cache->get(self::ERRORS, [])),
            since: $since === null ? null : CarbonImmutable::createFromTimestamp((int) $since),
            firstFailure: $firstFailure === null ? null : CarbonImmutable::createFromTimestamp((int) $firstFailure),
        );
    }

    /**
     * Called once the report is sent. Only what was reported is taken off, so something
     * counted while the mail was on its way is still there for the next report.
     */
    public function settle(MissedReport $reported): void
    {
        $counted = [
            self::REPLIES => $reported->replies,
            self::NOTICES => $reported->notices,
            self::CONTACTS => $reported->contacts,
            self::OTHER => $reported->other,
            self::REFUSED => $reported->refused,
        ];

        foreach (array_filter($counted) as $key => $amount) {
            $this->cache->decrement($key, $amount);
        }

        $this->cache->forget(self::ERRORS);
        $this->cache->forget(self::SINCE);
        $this->cache->forget(self::FIRST_FAILURE);
    }

    private function count(string $key): void
    {
        $this->cache->add(self::SINCE, now()->getTimestamp(), self::TTL);
        $this->cache->add($key, 0, self::TTL);
        $this->cache->increment($key);
    }
}
