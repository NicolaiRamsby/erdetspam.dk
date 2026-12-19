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
 * The answer to the citizen. Sent as a reply to the mail they sent us, so it lands
 * next to it in their mail program.
 */
final class ReplyMail extends Mailable
{
    /** @var list<string> */
    public array $reasons;

    public ?string $aboutSubject;

    public ?string $aboutSender;

    /**
     * @param  list<string>  $reasons
     */
    public function __construct(
        public Advice $advice,
        private readonly string $inboundSubject,
        private readonly ?string $inboundMessageId,
        array $reasons = [],
        ?string $aboutSubject = null,
        ?string $aboutSender = null,
    ) {
        // Everything quoted from the suspicious mail is made unclickable before it reaches a view.
        $this->reasons = array_map(Defang::text(...), $reasons);
        $this->aboutSubject = $aboutSubject === null || $aboutSubject === '' ? null : Defang::text($aboutSubject);
        $this->aboutSender = $aboutSender === null || $aboutSender === '' ? null : Defang::text($aboutSender);
    }

    public function envelope(): Envelope
    {
        $subject = $this->inboundSubject === '' ? $this->advice->headline : 'Re: '.$this->inboundSubject;

        return new Envelope(subject: $subject, using: [$this->markAsAutomaticReply(...)]);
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

        $messageId = trim((string) $this->inboundMessageId, " \t<>");

        if (preg_match('/^[^\s<>@]+@[^\s<>@]+$/', $messageId) === 1) {
            $headers->addIdHeader('In-Reply-To', $messageId);
            $headers->addIdHeader('References', $messageId);
        }
    }
}
