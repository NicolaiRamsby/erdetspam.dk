<?php

declare(strict_types=1);

namespace App\Stats;

use App\Mail\OperatorMail;
use App\Models\Check;
use App\Reply\Advice;
use App\Scoring\Verdict;
use Carbon\CarbonImmutable;

/**
 * How many mails got which answer on one day, and how many in all up to then. Read from the
 * anonymous statistics that are kept anyway: no content and no senders.
 */
final readonly class DailyChecks
{
    /**
     * @param  array<string, int>  $perOutcome  How many got each answer, strictest first, by the outcome as it is stored.
     */
    private function __construct(
        public CarbonImmutable $day,
        public array $perOutcome,
        public int $sinceStart,
    ) {}

    /** A day is a Danish day: the server counts in UTC, the operator and the citizens do not. */
    public static function yesterday(): self
    {
        $day = CarbonImmutable::now(OperatorMail::TIMEZONE)->subDay()->startOfDay();
        $end = $day->addDay()->utc();

        $counted = Check::query()
            ->where('created_at', '>=', $day->utc())
            ->where('created_at', '<', $end)
            ->pluck('outcome')
            ->countBy();

        return self::of($day, $counted->all(), Check::query()->where('created_at', '<', $end)->count());
    }

    /**
     * @param  array<string, int>  $counted  How many got each outcome, by the outcome as it is stored.
     */
    public static function of(CarbonImmutable $day, array $counted, int $sinceStart): self
    {
        $perOutcome = [];

        foreach ([Verdict::Fraud->value, Verdict::Caution->value, Verdict::Marketing->value, Verdict::NoSigns->value, Advice::UNREADABLE] as $outcome) {
            $perOutcome[$outcome] = (int) ($counted[$outcome] ?? 0);
        }

        return new self($day, $perOutcome, $sinceStart);
    }

    public function total(): int
    {
        return array_sum($this->perOutcome);
    }

    /** The answer under the words the citizen read. */
    public static function headline(string $outcome): string
    {
        $verdict = Verdict::tryFrom($outcome);

        return $verdict === null ? Advice::unreadable('')->headline : Advice::forVerdict($verdict)->headline;
    }
}
