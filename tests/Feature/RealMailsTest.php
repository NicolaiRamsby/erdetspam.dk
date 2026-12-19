<?php

use App\Scoring\Scorer;
use App\Scoring\Signals\BrandMismatch;
use App\Scoring\Signals\PressureWithDemand;
use App\Scoring\Signals\SloppySender;
use App\Scoring\Signals\UnrelatedLinks;
use App\Scoring\SuspectMail;
use App\Scoring\Verdict;

/**
 * Runs the scorer against real mails. They hold private data and live outside this
 * public repository (tests/fixtures/private/ is ignored by git), so the test is
 * skipped wherever the file is missing.
 */
it('catches the real scam mails and accuses none of the genuine ones', function () {
    $path = base_path('tests/fixtures/private/spam-folder-2026-12.json');

    if (! is_file($path)) {
        $this->markTestSkipped('Private fixture not present.');
    }

    $scorer = new Scorer([new PressureWithDemand, new BrandMismatch, new UnrelatedLinks, new SloppySender]);
    $missed = [];
    $accused = [];

    foreach (json_decode((string) file_get_contents($path), true) as $mail) {
        $verdict = $scorer->score(SuspectMail::fromArray($mail))->verdict;

        if ($mail['expected'] === 'fraud' && $verdict !== Verdict::Fraud) {
            $missed[] = "#{$mail['id']}: {$verdict->value}";
        }

        if ($mail['expected'] === 'legit' && in_array($verdict, [Verdict::Fraud, Verdict::Caution], true)) {
            $accused[] = "#{$mail['id']}: {$verdict->value}";
        }
    }

    expect($missed)->toBe([])->and($accused)->toBe([]);
});
