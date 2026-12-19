<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Scoring\Ai\OpenAiAssessor;
use App\Scoring\Combiner;
use App\Scoring\Scorer;
use App\Scoring\SuspectMail;
use App\Scoring\Verdict;
use Illuminate\Console\Command;

/**
 * Shows what the model does to the answers before it is switched on: the fixed signs alone,
 * the model alone and the two together, against mails with a known right answer. The mails
 * are real and private (tests/fixtures/private/ is ignored by git), so this only runs on a
 * developer's own machine. Each mail is one paid call to the model.
 */
final class AiTrial extends Command
{
    protected $signature = 'erdetspam:ai-trial
        {file? : JSON file with mails and their expected answer. Default: every file in tests/fixtures/private}
        {--limit=0 : Stop after this many mails}';

    protected $description = 'Run the private test mails against the real model and show what it changes (local only)';

    // USD per million tokens for gpt-5.5, read 19/12-2026. Only used for the estimate printed here.
    private const USD_PER_MILLION_INPUT = 5.0;

    private const USD_PER_MILLION_OUTPUT = 30.0;

    public function handle(Scorer $scorer, OpenAiAssessor $assessor): int
    {
        if (! app()->environment('local')) {
            $this->error('This only runs locally: the test mails are private and never leave a developer machine.');

            return self::FAILURE;
        }

        if ((string) config('erdetspam.ai.key') === '') {
            $this->error('Set OPENAI_API_KEY in .env first.');

            return self::FAILURE;
        }

        $mails = $this->mails();

        if ($mails === []) {
            $this->error('No test mails found.');

            return self::FAILURE;
        }

        $rows = [];
        $tally = [];
        $failed = 0;
        $inputTokens = 0;
        $outputTokens = 0;

        $this->withProgressBar($mails, function (array $mail) use ($scorer, $assessor, &$rows, &$tally, &$failed, &$inputTokens, &$outputTokens): void {
            $suspect = SuspectMail::fromArray($mail);
            $fixed = $scorer->score($suspect);
            $opinion = $assessor->assess($suspect);
            $together = Combiner::combine($fixed, $opinion)->verdict;

            $failed += $opinion === null ? 1 : 0;
            $inputTokens += $opinion->inputTokens ?? 0;
            $outputTokens += $opinion->outputTokens ?? 0;

            $expected = (string) $mail['expected'];
            $tally[$expected]['mails'] = ($tally[$expected]['mails'] ?? 0) + 1;

            foreach (['fixed' => $fixed->verdict, 'model' => $opinion?->verdict, 'together' => $together] as $who => $verdict) {
                $tally[$expected][$who] = ($tally[$expected][$who] ?? 0) + (int) $this->isRight($expected, $verdict);
            }

            if ($opinion === null || $opinion->verdict !== $fixed->verdict) {
                $rows[] = [
                    $mail['source'].'#'.$mail['id'],
                    $expected,
                    $fixed->verdict->value,
                    $opinion->verdict->value ?? 'no answer',
                    $together->value,
                    implode(', ', $opinion?->reasonLabels() ?? []),
                ];
            }
        });

        $this->newLine(2);
        $this->info('Mails where the model and the fixed signs disagree');
        $this->table(['Mail', 'Expected', 'Fixed signs', 'Model', 'Together', 'Reasons from the model'], $rows);

        $this->info('Right answers (fraud: called fraud. legit: not accused. cold: nothing is right or wrong)');
        $this->table(['Expected', 'Mails', 'Fixed signs', 'Model alone', 'Together'], array_map(
            static fn (string $expected, array $count): array => [$expected, $count['mails'], $count['fixed'], $count['model'], $count['together']],
            array_keys($tally),
            $tally,
        ));

        $cost = $inputTokens / 1_000_000 * self::USD_PER_MILLION_INPUT + $outputTokens / 1_000_000 * self::USD_PER_MILLION_OUTPUT;
        $this->line(sprintf(
            '%d mails, %d without an answer from the model. %d tokens in, %d out: about %.2f USD, %.4f USD per mail.',
            count($mails), $failed, $inputTokens, $outputTokens, $cost, $cost / count($mails),
        ));

        return self::SUCCESS;
    }

    /** @return list<array<string, mixed>> */
    private function mails(): array
    {
        $paths = $this->argument('file') !== null
            ? [(string) $this->argument('file')]
            : (glob(base_path('tests/fixtures/private/*.json')) ?: []);

        $mails = [];

        foreach ($paths as $path) {
            foreach ((array) json_decode((string) @file_get_contents($path), true) as $mail) {
                if (is_array($mail) && isset($mail['id'], $mail['expected'])) {
                    $mails[] = $mail + ['source' => basename($path, '.json')];
                }
            }
        }

        $limit = (int) $this->option('limit');

        return $limit > 0 ? array_slice($mails, 0, $limit) : $mails;
    }

    private function isRight(string $expected, ?Verdict $verdict): bool
    {
        return match ($expected) {
            'fraud' => $verdict === Verdict::Fraud,
            'legit' => $verdict !== null && ! $verdict->accuses(),
            default => true,
        };
    }
}
