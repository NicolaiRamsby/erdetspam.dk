<?php

declare(strict_types=1);

namespace App\Inbound;

/**
 * A mail received on the public inbox, as delivered by Mailgun's route webhook.
 * Kept as plain data so it can travel through the (encrypted) queue.
 */
final readonly class InboundMail
{
    // A sender controls the size; the job payload must stay bounded.
    private const MAX_PLAIN_BYTES = 200000;

    private const MAX_HTML_BYTES = 500000;

    /**
     * @param  list<array{0: string, 1: string}>  $headers
     */
    public function __construct(
        public string $fromEmail,
        public string $envelopeSender,
        public string $subject,
        public string $plain,
        public ?string $html,
        public array $headers,
    ) {}

    /** @param array<string, mixed> $input The fields Mailgun posts for a forward() route. */
    public static function fromMailgun(array $input): self
    {
        $headers = $input['message-headers'] ?? [];

        if (is_string($headers)) {
            $headers = json_decode($headers, true) ?: [];
        }

        $html = $input['body-html'] ?? null;

        if (is_array($html)) {
            $html = implode("\n", array_filter($html, 'is_string'));
        }

        return new self(
            fromEmail: self::address((string) ($input['from'] ?? '')),
            envelopeSender: self::address((string) ($input['sender'] ?? '')),
            subject: mb_substr(trim((string) preg_replace('/\s+/u', ' ', (string) ($input['subject'] ?? ''))), 0, 200),
            plain: mb_strcut((string) ($input['body-plain'] ?? ''), 0, self::MAX_PLAIN_BYTES),
            html: is_string($html) && trim($html) !== '' ? mb_strcut($html, 0, self::MAX_HTML_BYTES) : null,
            headers: array_values(array_filter(
                (array) $headers,
                static fn (mixed $header): bool => is_array($header) && is_string($header[0] ?? null) && is_string($header[1] ?? null),
            )),
        );
    }

    /** First value of a header, compared case-insensitively. */
    public function header(string $name): ?string
    {
        foreach ($this->headers as [$headerName, $value]) {
            if (strcasecmp($headerName, $name) === 0) {
                return $value;
            }
        }

        return null;
    }

    /** @return list<string> */
    public function headerValues(string $name): array
    {
        $values = [];

        foreach ($this->headers as [$headerName, $value]) {
            if (strcasecmp($headerName, $name) === 0) {
                $values[] = $value;
            }
        }

        return $values;
    }

    private static function address(string $value): string
    {
        return preg_match('/[a-z0-9._%+\-]+@[a-z0-9.\-]+\.[a-z]{2,}/iu', $value, $match) === 1
            ? mb_strtolower($match[0])
            : '';
    }
}
