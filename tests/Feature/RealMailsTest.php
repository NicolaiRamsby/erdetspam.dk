<?php

use App\Scoring\Scorer;
use App\Scoring\Signals\BrandMismatch;
use App\Scoring\Signals\LookalikeLetters;
use App\Scoring\Signals\PressureWithDemand;
use App\Scoring\Signals\SloppySender;
use App\Scoring\Signals\UnrelatedLinks;
use App\Scoring\SuspectMail;
use App\Scoring\Verdict;

/**
 * Runs the scorer against real mails. They hold private data and live outside this
 * public repository (tests/fixtures/private/ is ignored by git), so the test is
 * skipped wherever the files are missing. Mails marked "cold" are unsolicited sales
 * mails: no verdict is right or wrong for them.
 */
it('catches the real scam mails and accuses none of the genuine ones', function () {
    $paths = glob(base_path('tests/fixtures/private/spam-folder-*.json')) ?: [];

    if ($paths === []) {
        $this->markTestSkipped('Private fixtures not present.');
    }

    $scorer = new Scorer([new PressureWithDemand, new BrandMismatch, new LookalikeLetters, new UnrelatedLinks, new SloppySender]);
    $missed = [];
    $accused = [];

    foreach ($paths as $path) {
        foreach (json_decode((string) file_get_contents($path), true) as $mail) {
            $verdict = $scorer->score(SuspectMail::fromArray($mail))->verdict;
            $label = basename($path, '.json')."#{$mail['id']}: {$verdict->value}";

            if ($mail['expected'] === 'fraud' && $verdict !== Verdict::Fraud) {
                $missed[] = $label;
            }

            if ($mail['expected'] === 'legit' && in_array($verdict, [Verdict::Fraud, Verdict::Caution], true)) {
                $accused[] = $label;
            }
        }
    }

    expect($missed)->toBe([])->and($accused)->toBe([]);
});
