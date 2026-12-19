<?php

declare(strict_types=1);

namespace App\Mail;

use App\Design\Palette;
use App\Scoring\Verdict;
use App\Stats\DailyChecks;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Yesterday's numbers for the operator: how many mails got which answer.
 */
final class DailyChecksMail extends Mailable
{
    public function __construct(public DailyChecks $checks) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'erdetspam.dk: '.$this->headline());
    }

    public function content(): Content
    {
        return new Content(view: 'mail.daily-checks', text: 'mail.daily-checks-text', with: [
            'headline' => ucfirst($this->headline()),
            'day' => ucfirst($this->checks->day->locale('da')->isoFormat('dddd D. MMMM')),
            'mails' => $this->mails(),
            'answers' => $this->answers(),
        ]);
    }

    /**
     * One row per answer, with the colour and character the citizen saw it in.
     *
     * @return list<array{headline: string, count: int, tone: array{ink: string, glyph: string}|null}>
     */
    private function answers(): array
    {
        $answers = [];

        foreach ($this->checks->perOutcome as $outcome => $count) {
            $answers[] = [
                'headline' => DailyChecks::headline($outcome),
                'count' => $count,
                'tone' => Verdict::tryFrom($outcome) === null ? null : Palette::tone($outcome),
            ];
        }

        return $answers;
    }

    private function headline(): string
    {
        return $this->mails().' tjekket i går';
    }

    private function mails(): string
    {
        $total = $this->checks->total();

        return $total === 1 ? '1 mail' : "{$total} mails";
    }
}
