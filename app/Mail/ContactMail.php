<?php

declare(strict_types=1);

namespace App\Mail;

use App\Inbound\InboundMail;
use App\Reply\Defang;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Str;

/**
 * Passes a mail written to the contact address on to the operator. A stranger wrote the text and
 * it arrives in our own design, so it is carried as text only and nothing in it can be clicked.
 */
final class ContactMail extends Mailable
{
    private const MAX_CHARS = 20000;

    public function __construct(
        private readonly string $sender,
        private readonly string $topic,
        private readonly string $body,
    ) {}

    public static function fromInbound(InboundMail $mail): self
    {
        $body = trim($mail->plain) !== '' ? $mail->plain : self::textOf((string) $mail->html);

        return new self($mail->fromEmail, $mail->subject, $body);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'erdetspam.dk kontakt: '.($this->topic !== '' ? $this->topic : 'uden emne'),
            // The address comes from a stranger's mail: one the mailer would refuse must not fail the job.
            replyTo: filter_var($this->sender, FILTER_VALIDATE_EMAIL) === false ? [] : [new Address($this->sender)],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.contact', text: 'mail.contact-text', with: [
            'sender' => $this->sender,
            'topic' => $this->topic === '' ? null : Defang::text($this->topic),
            'body' => $this->readable(),
        ]);
    }

    private function readable(): string
    {
        $body = str_replace(["\r\n", "\r"], "\n", $this->body);
        $body = trim((string) preg_replace('/\n{3,}/', "\n\n", $body));

        return Defang::text(Str::limit($body, self::MAX_CHARS, "…\n\n(Teksten er forkortet.)"));
    }

    private static function textOf(string $html): string
    {
        $html = (string) preg_replace('/<(style|script|head)\b.*?<\/\1>/is', '', $html);
        $html = (string) preg_replace('/<(br|\/p|\/div|\/tr|\/li|\/h[1-6])\b[^>]*>/i', "\n", $html);

        return html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}
