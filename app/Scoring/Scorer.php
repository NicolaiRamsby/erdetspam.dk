<?php

declare(strict_types=1);

namespace App\Scoring;

use App\Scoring\Signals\Signal;

final readonly class Scorer
{
    // One strong signal (2) is not enough to call fraud: a genuine payment reminder
    // also pushes and asks for money. It is enough to tell the reader to be careful.
    private const FRAUD_THRESHOLD = 3;

    private const CAUTION_THRESHOLD = 2;

    private const MARKETING_MARKERS = '/unsubscribe|afmeld|no longer want to receive|ikke længere (at )?modtage|nyhedsbrev|email preferences|view in browser/u';

    /** @param list<Signal> $signals */
    public function __construct(private array $signals) {}

    public function score(SuspectMail $mail): Result
    {
        $score = 0;
        $reasons = [];

        foreach ($this->signals as $signal) {
            $reason = $signal->detect($mail);

            if ($reason !== null) {
                $score += $signal->weight();
                $reasons[$signal->key()] = $reason;
            }
        }

        $verdict = match (true) {
            $score >= self::FRAUD_THRESHOLD => Verdict::Fraud,
            $score >= self::CAUTION_THRESHOLD => Verdict::Caution,
            $this->looksLikeMarketing($mail) => Verdict::Marketing,
            // One weak sign is still a sign: the answer may not say "no signs" and then list one.
            $score > 0 => Verdict::Caution,
            default => Verdict::NoSigns,
        };

        return new Result($verdict, $score, $reasons);
    }

    private function looksLikeMarketing(SuspectMail $mail): bool
    {
        foreach ($mail->linkDomains() as $domain) {
            if (Domain::isMailPlatform($domain)) {
                return true;
            }
        }

        $linkTexts = implode(' ', array_column($mail->links, 'text'));

        return preg_match(self::MARKETING_MARKERS, mb_strtolower($mail->text.' '.$linkTexts)) === 1;
    }
}
