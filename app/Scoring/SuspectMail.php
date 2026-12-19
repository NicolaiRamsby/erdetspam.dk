<?php

declare(strict_types=1);

namespace App\Scoring;

/**
 * The mail a citizen is unsure about, as far as it can be recovered from a forward.
 * Everything in here is untrusted input.
 */
final readonly class SuspectMail
{
    /**
     * @param  list<array{text: string, host: string}>  $links
     */
    public function __construct(
        public string $subject,
        public string $fromName,
        public string $fromEmail,
        public array $links,
        public string $text,
    ) {}

    /**
     * @param  array{subject: string, from_name: string, from_email: string, links: list<array{text: string, host: string}>, text: string}  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['subject'],
            $data['from_name'],
            $data['from_email'],
            $data['links'],
            $data['text'],
        );
    }

    /** Empty when the forward did not reveal the sender's address. */
    public function senderDomain(): string
    {
        if (! str_contains($this->fromEmail, '@')) {
            return '';
        }

        return Domain::registrable(substr((string) strrchr($this->fromEmail, '@'), 1));
    }

    /** Subject and body, lowercased, for keyword matching. */
    public function haystack(): string
    {
        return mb_strtolower($this->subject.' '.$this->text);
    }

    /** @return list<string> Unique registrable domains the mail links to. */
    public function linkDomains(): array
    {
        $domains = array_map(
            static fn (array $link): string => Domain::registrable($link['host']),
            $this->links,
        );

        return array_values(array_unique(array_filter($domains)));
    }

    /** @return list<string> Link domains that are neither the sender's own nor a bulk-mail platform. */
    public function unrelatedLinkDomains(): array
    {
        $sender = $this->senderDomain();

        return array_values(array_filter(
            $this->linkDomains(),
            static fn (string $domain): bool => $domain !== $sender && ! Domain::isMailPlatform($domain),
        ));
    }
}
