<?php

declare(strict_types=1);

namespace App\Mail;

use App\Reply\Advice;
use App\Reply\Defang;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Symfony\Component\Mime\Email;

/**
 * The answer to the citizen. It has its own subject with the answer in it, not "Re:" plus the
 * subject of the suspicious mail: that looked as if the scammer had written back. The subject
 * is short because a phone shows about 33 characters, and our name is already the sender.
 */
final class ReplyMail extends Mailable
{
    /** @var list<string> */
    public array $reasons;

    public ?string $aboutSubject;

    public ?string $aboutSender;

    /**
     * @param  list<string>  $reasons
     * @param  string|null  $sourceNote  Our own fixed words about where a reason comes from, shown under the reasons.
     */
    public function __construct(
        public Advice $advice,
        private readonly ?string $inboundMessageId,
        array $reasons = [],
        ?string $aboutSubject = null,
        ?string $aboutSender = null,
        public ?string $sourceNote = null,
    ) {
        // Everything quoted from the suspicious mail is made unclickable before it reaches a view.
        $this->reasons = array_map(Defang::text(...), $reasons);
        $this->aboutSubject = $aboutSubject === null || $aboutSubject === '' ? null : Defang::quote($aboutSubject, 80);
        $this->aboutSender = $aboutSender === null || $aboutSender === '' ? null : Defang::quote($aboutSender, 100);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Vores svar: '.$this->advice->headline,
            using: [$this->markAsAutomaticReply(...)],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.reply', text: 'mail.reply-text');
    }

    private function markAsAutomaticReply(Email $message): void
    {
        $headers = $message->getHeaders();
        $headers->addTextHeader('Auto-Submitted', 'auto-replied');
        $headers->addTextHeader('X-Auto-Response-Suppress', 'All');

        // Still a reply in the headers: spam filters trust an answer to a mail the reader sent.
        $messageId = trim((string) $this->inboundMessageId, " \t<>");

        if (preg_match('/^[^\s<>@]+@[^\s<>@]+$/', $messageId) === 1) {
            $headers->addIdHeader('In-Reply-To', $messageId);
            $headers->addIdHeader('References', $messageId);
        }
    }
}
