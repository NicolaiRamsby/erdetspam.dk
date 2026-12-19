<?php

declare(strict_types=1);

namespace App\Inbound;

use App\Scoring\SuspectMail;
use DOMDocument;

/**
 * Recovers the original mail from a forward. A normal forward drops the real headers
 * and leaves the sender as a few lines of text whose wording depends on the mail
 * program and its language, so this reads text only and trusts nothing in it.
 */
final class ForwardedMailParser
{
    private const EMAIL = '/[a-z0-9._%+\-]+@[a-z0-9.\-]+\.[a-z]{2,}/iu';

    private const FORWARD_MARK = 'fwd?|vs|vb|wg|rv|tr|pd|enc|vl|videresendt?';

    private const FORWARD_PREFIX = '/^\s*(('.self::FORWARD_MARK.'|re|sv|aw)\s*:\s*)+/iu';

    private const FORWARDED_SUBJECT = '/^\s*('.self::FORWARD_MARK.')\s*:/iu';

    /** Older Outlook: one line such as: D. 17/12/2026 09.14 skrev "PostNord" <levering@example.com>: */
    private const ATTRIBUTION = '/^([^<>]{0,160}?)[<(]([^<>()\s]+@[^<>()\s]+)[>)][^<>]{0,60}:\s*$/u';

    private const MAX_HEADER_LINES = 12;

    private const MAX_TEXT_LENGTH = 20000;

    private const MAX_HTML_LENGTH = 500000;

    private const MAX_LINKS = 200;

    private readonly string $headerLine;

    private readonly string $inlineHeader;

    private readonly string $inlineSubject;

    public function __construct()
    {
        $any = ForwardLabels::alternation(ForwardLabels::all());
        $from = ForwardLabels::alternation(ForwardLabels::FROM);
        $subject = ForwardLabels::alternation(ForwardLabels::SUBJECT, capitalised: true);

        $this->headerLine = '/^\s*\*?('.$any.')\*?\s*[:：]\*?\s*(.*)$/iu';
        // Yahoo Mail: the dashed separator and every header on a single line.
        $this->inlineHeader = '/^\s*-{3,}[^-]{3,60}-{3,}\s*(?:'.$from.')\s?[:：]\s*([^<>]*<[^<>]+>)(.*)$/iu';
        $this->inlineSubject = '/(?:'.$subject.')\s?[:：]\s*(.+)$/u';
    }

    public function parse(string $subject, string $plain, ?string $html): ?SuspectMail
    {
        $forward = $this->findForward($this->lines($plain), $subject);

        if ($forward === null && $html !== null) {
            $forward = $this->findForward($this->lines($this->htmlToText($html)), $subject);
        }

        if ($forward === null) {
            return null;
        }

        return new SuspectMail(
            subject: $forward['subject'] ?? trim((string) preg_replace(self::FORWARD_PREFIX, '', $subject)),
            fromName: $forward['fromName'],
            fromEmail: $forward['fromEmail'],
            links: $this->links($html, $forward['text']),
            text: mb_substr($forward['text'], 0, self::MAX_TEXT_LENGTH),
        );
    }

    /**
     * @param  list<string>  $lines
     * @return array{fromName: string, fromEmail: string, subject: ?string, text: string}|null
     */
    private function findForward(array $lines, string $subject): ?array
    {
        return $this->fromHeaderBlock($lines)
            ?? $this->fromInlineHeader($lines)
            ?? $this->fromAttribution($lines, $subject);
    }

    /**
     * @param  list<string>  $lines
     * @return array{fromName: string, fromEmail: string, subject: ?string, text: string}|null
     */
    private function fromHeaderBlock(array $lines): ?array
    {
        foreach ($lines as $index => $line) {
            if (preg_match($this->headerLine, $line, $match) !== 1 || ! ForwardLabels::isFrom($match[1])) {
                continue;
            }

            $headers = $this->headerBlock($lines, $index);

            // "Fra:" also occurs in ordinary sentences. A forward has more header lines around it.
            if ($headers['count'] < 2) {
                continue;
            }

            return [
                ...$this->sender($match[2]),
                'subject' => $headers['subject'],
                'text' => $this->textFrom($lines, $headers['end']),
            ];
        }

        return null;
    }

    /**
     * The unbroken run of header lines around the sender line. Thunderbird puts the subject first.
     *
     * @param  list<string>  $lines
     * @return array{count: int, subject: ?string, end: int}
     */
    private function headerBlock(array $lines, int $from): array
    {
        $start = $from;

        while ($start > 0 && $from - $start < self::MAX_HEADER_LINES && preg_match($this->headerLine, $lines[$start - 1]) === 1) {
            $start--;
        }

        $subject = null;
        $end = $start;

        while ($end < count($lines) && $end - $start < self::MAX_HEADER_LINES && preg_match($this->headerLine, $lines[$end], $match) === 1) {
            if (ForwardLabels::isSubject($match[1])) {
                $subject = mb_substr(trim($match[2]), 0, 200);
            }

            $end++;
        }

        return ['count' => $end - $start, 'subject' => $subject, 'end' => $end];
    }

    /**
     * @param  list<string>  $lines
     * @return array{fromName: string, fromEmail: string, subject: ?string, text: string}|null
     */
    private function fromInlineHeader(array $lines): ?array
    {
        foreach ($lines as $index => $line) {
            if (preg_match($this->inlineHeader, $line, $match) !== 1) {
                continue;
            }

            return [
                ...$this->sender($match[1]),
                'subject' => preg_match($this->inlineSubject, $match[2], $found) === 1 ? mb_substr(trim($found[1]), 0, 200) : null,
                'text' => $this->textFrom($lines, $index + 1),
            ];
        }

        return null;
    }

    /**
     * A reply quotes with the same kind of line, so this only counts when the subject says the mail was forwarded.
     *
     * @param  list<string>  $lines
     * @return array{fromName: string, fromEmail: string, subject: ?string, text: string}|null
     */
    private function fromAttribution(array $lines, string $subject): ?array
    {
        if (preg_match(self::FORWARDED_SUBJECT, $subject) !== 1) {
            return null;
        }

        foreach ($lines as $index => $line) {
            if (preg_match(self::ATTRIBUTION, $line, $match) !== 1 || preg_match('/\d/', $line) !== 1) {
                continue;
            }

            return [
                'fromName' => $this->attributedName($match[1]),
                'fromEmail' => mb_strtolower($match[2]),
                'subject' => null,
                // Outlook indents the forwarded mail with four spaces.
                'text' => $this->textFrom(preg_replace('/^ {4}/u', '', $lines), $index + 1),
            ];
        }

        return null;
    }

    /** The name stands in quotes before the address, or alone when the date comes after the address. */
    private function attributedName(string $beforeAddress): string
    {
        if (preg_match('/["«„“]\s*([^"«»„“”]+?)\s*["»“”]\s*\(?\s*$/u', $beforeAddress, $match) === 1) {
            return mb_substr($match[1], 0, 100);
        }

        return preg_match('/\d/', $beforeAddress) === 1 ? '' : mb_substr(trim($beforeAddress, " \t\"'(["), 0, 100);
    }

    /** @return array{fromName: string, fromEmail: string} */
    private function sender(string $value): array
    {
        $email = preg_match(self::EMAIL, $value, $match) === 1 ? mb_strtolower($match[0]) : '';
        $name = trim((string) preg_replace('/[<\[(].*$/u', '', $value), " \t\"'*");

        if ($name === '' || preg_match(self::EMAIL, $name) === 1) {
            $name = '';
        }

        return ['fromName' => mb_substr($name, 0, 100), 'fromEmail' => $email];
    }

    /** @param  list<string>  $lines */
    private function textFrom(array $lines, int $start): string
    {
        return trim(implode("\n", array_slice($lines, $start)));
    }

    /** @return list<string> */
    private function lines(string $text): array
    {
        $text = str_replace(["\r\n", "\r", "\u{00A0}", "\u{FEFF}"], ["\n", "\n", ' ', ''], $text);

        return array_map(
            // Some mail programs quote the forwarded mail with "> " on every line.
            static fn (string $line): string => (string) preg_replace('/^(\s*>)+ ?/u', '', $line),
            explode("\n", $text),
        );
    }

    private function htmlToText(string $html): string
    {
        $html = mb_substr($html, 0, self::MAX_HTML_LENGTH);
        $html = (string) preg_replace('/<(style|script)\b.*?<\/\1>/isu', '', $html);
        $html = (string) preg_replace('/<br\s*\/?>|<\/(p|div|tr|li|h[1-6]|blockquote)>/iu', "\n", $html);

        return html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    /**
     * Reads link targets without ever requesting them.
     *
     * @return list<array{text: string, host: string}>
     */
    private function links(?string $html, string $text): array
    {
        $links = [];

        if ($html !== null && trim($html) !== '') {
            $document = new DOMDocument;
            $previous = libxml_use_internal_errors(true);
            $document->loadHTML(
                '<?xml encoding="UTF-8">'.mb_substr($html, 0, self::MAX_HTML_LENGTH),
                LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING,
            );
            libxml_clear_errors();
            libxml_use_internal_errors($previous);

            foreach ($document->getElementsByTagName('a') as $anchor) {
                $host = $this->host($anchor->getAttribute('href'));

                if ($host !== null) {
                    $label = trim((string) preg_replace('/\s+/u', ' ', $anchor->textContent));
                    $links[$host.'|'.$label] = ['text' => mb_substr($label, 0, 200), 'host' => $host];
                }
            }
        }

        if (preg_match_all('/https?:\/\/[^\s<>"\')\]]+/iu', $text, $matches) > 0) {
            foreach ($matches[0] as $url) {
                $host = $this->host($url);

                if ($host !== null && ! in_array($host, array_column($links, 'host'), true)) {
                    $links[$host.'|'] = ['text' => '', 'host' => $host];
                }
            }
        }

        return array_slice(array_values($links), 0, self::MAX_LINKS);
    }

    private function host(string $url): ?string
    {
        $parts = parse_url(trim($url));

        if (! is_array($parts) || ! in_array(mb_strtolower($parts['scheme'] ?? ''), ['http', 'https'], true)) {
            return null;
        }

        $host = mb_strtolower($parts['host'] ?? '');

        return preg_match('/^[a-z0-9\-]+(\.[a-z0-9\-]+)+$/', $host) === 1 ? $host : null;
    }
}
