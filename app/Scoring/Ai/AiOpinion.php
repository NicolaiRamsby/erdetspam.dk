<?php

declare(strict_types=1);

namespace App\Scoring\Ai;

use App\Scoring\Verdict;

/** What the model thinks of one mail, after its answer has been checked against our fixed shape. */
final readonly class AiOpinion
{
    private const MAX_REASONS = 3;

    /**
     * @param  list<AiReason>  $reasons
     * @param  array<string, string>  $details  the detail the model picked for a reason, by the reason's key
     */
    public function __construct(
        public Verdict $verdict,
        public array $reasons = [],
        public int $inputTokens = 0,
        public int $outputTokens = 0,
        public array $details = [],
    ) {}

    /**
     * The model's answer is as untrusted as the mail it read: anything but exactly a known
     * verdict, known reasons and known details is thrown away whole.
     */
    public static function fromAnswer(mixed $answer, int $inputTokens = 0, int $outputTokens = 0): ?self
    {
        if (! is_array($answer) || array_diff(array_keys($answer), ['verdict', 'reasons']) !== []) {
            return null;
        }

        $verdict = is_string($answer['verdict'] ?? null) ? Verdict::tryFrom($answer['verdict']) : null;
        $given = $answer['reasons'] ?? null;

        if ($verdict === null || ! is_array($given) || ! array_is_list($given)) {
            return null;
        }

        $reasons = [];
        $details = [];

        foreach ($given as $entry) {
            if (! is_array($entry) || array_diff(array_keys($entry), ['reason', 'detail']) !== []) {
                return null;
            }

            $reason = is_string($entry['reason'] ?? null) ? AiReason::tryFrom($entry['reason']) : null;
            $detail = $entry['detail'] ?? null;

            if ($reason === null || ! is_string($detail) || ! in_array($detail, AiReason::allDetails(), true)) {
                return null;
            }

            if (isset($reasons[$reason->value])) {
                continue;
            }

            $reasons[$reason->value] = $reason;

            // A detail from another reason's list is one of ours and harmless, it just does not
            // fit: the reason then gets its general sentence.
            if (array_key_exists($detail, $reason->details())) {
                $details[$reason->value] = $detail;
            }
        }

        if (! $verdict->accuses()) {
            return new self($verdict, [], $inputTokens, $outputTokens);
        }

        // An accusation the citizen gets no reason for cannot be sent.
        if ($reasons === []) {
            return null;
        }

        $kept = array_slice(array_values($reasons), 0, self::MAX_REASONS);

        return new self($verdict, $kept, $inputTokens, $outputTokens, array_intersect_key(
            $details,
            array_flip(array_map(static fn (AiReason $reason): string => $reason->value, $kept)),
        ));
    }

    /** The sentence the citizen reads for one of the reasons. */
    public function sentenceFor(AiReason $reason): string
    {
        return $reason->sentence($this->details[$reason->value] ?? null);
    }

    /**
     * The reasons with the detail after a colon, for our own eyes.
     *
     * @return list<string>
     */
    public function reasonLabels(): array
    {
        return array_map(
            fn (AiReason $reason): string => $reason->value.(isset($this->details[$reason->value]) ? ':'.$this->details[$reason->value] : ''),
            $this->reasons,
        );
    }

    /** @return list<string> */
    public function reasonKeys(): array
    {
        return array_map(static fn (AiReason $reason): string => $reason->value, $this->reasons);
    }
}
