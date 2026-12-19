<?php

declare(strict_types=1);

namespace App\Mail;

use App\Alerts\MissedReplies;
use App\Alerts\MissedReport;
use Carbon\CarbonImmutable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Tells the operator that citizens did not get an answer. Numbers, times and the kind of error
 * only. The wording is made here, so the mail says the same as HTML and as plain text.
 */
final class MissedRepliesMail extends Mailable
{
    private const COMMAND = 'php artisan queue:retry all';

    public function __construct(public MissedReport $report) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'erdetspam.dk: '.$this->headline());
    }

    public function content(): Content
    {
        $report = $this->report;
        $counted = $report->failures() > 0 || $report->refused > 0;

        return new Content(view: 'mail.missed-replies', text: 'mail.missed-replies-text', with: [
            'headline' => mb_strtoupper(mb_substr($this->headline(), 0, 1)).mb_substr($this->headline(), 1),
            'since' => $counted && $report->since !== null ? $this->clock($report->since) : null,
            'unanswered' => $this->unanswered(),
            'also' => $this->also(),
        ]);
    }

    /** The worst thing first: a citizen without an answer outranks a queue that will catch up. */
    private function headline(): string
    {
        $report = $this->report;

        return match (true) {
            $report->replies === 1 => '1 borger har ikke fået svar',
            $report->replies > 1 => "{$report->replies} borgere har ikke fået svar",
            $report->waitingMinutes !== null => 'køen står stille',
            $report->refused === 1 => '1 mail blev afvist',
            $report->refused > 1 => "{$report->refused} mails blev afvist",
            default => 'en besked blev ikke sendt',
        };
    }

    /**
     * The mails that got no answer, and what to do about it while they are still kept.
     *
     * @return array{what: string, error: string|null, before: string, command: string, after: string}|null
     */
    private function unanswered(): ?array
    {
        $report = $this->report;

        if ($report->replies === 0) {
            return null;
        }

        $one = $report->replies === 1;
        $keptUntil = $report->keptUntil();
        $inTime = $keptUntil !== null && $keptUntil->isFuture();

        return [
            'what' => ($one ? '1 mail' : "{$report->replies} mails").' blev taget imod, men svaret blev ikke sendt.',
            'error' => $this->errors(),
            'before' => $inTime
                ? ($one ? 'Mailen ligger' : 'Mailene ligger').' gemt til kl. '.$this->clock($keptUntil).'. Ret fejlen, og kør'
                : 'En mail slettes '.MissedReplies::KEPT_HOURS.' timer efter fejlen, og de ældste er væk. Ret fejlen, og kør',
            'command' => self::COMMAND,
            'after' => 'på serveren, så '.match (true) {
                ! $inTime => 'får resten',
                $one => 'får den',
                default => 'får de',
            }.' svar.',
        ];
    }

    /**
     * Everything else that happened, one sentence each.
     *
     * @return list<string>
     */
    private function also(): array
    {
        $report = $this->report;

        return array_values(array_filter([
            match (true) {
                $report->contacts === 1 => '1 mail til kontaktadressen blev ikke sendt videre.',
                $report->contacts > 1 => "{$report->contacts} mails til kontaktadressen blev ikke sendt videre.",
                default => null,
            },
            match (true) {
                $report->notices === 1 => '1 besked om dagsgrænsen blev ikke sendt.',
                $report->notices > 1 => "{$report->notices} beskeder om dagsgrænsen blev ikke sendt.",
                default => null,
            },
            match (true) {
                $report->other === 1 => '1 andet job fejlede.',
                $report->other > 1 => "{$report->other} andre job fejlede.",
                default => null,
            },
            $report->replies === 0 ? $this->errors() : null,
            match (true) {
                $report->refused === 1 => '1 mail blev afvist, fordi grænsen for hele tjenesten var nået.',
                $report->refused > 1 => "{$report->refused} mails blev afvist, fordi grænsen for hele tjenesten var nået.",
                default => null,
            },
            $report->waitingMinutes !== null
                ? "Køen står stille. Den ældste mail har ventet i {$report->waitingMinutes} minutter."
                : null,
        ]));
    }

    private function errors(): ?string
    {
        return $this->report->errors === [] ? null : 'Fejlens type: '.implode(', ', $this->report->errors).'.';
    }

    private function clock(CarbonImmutable $moment): string
    {
        return $moment->setTimezone(OperatorMail::TIMEZONE)->format('H.i');
    }
}
