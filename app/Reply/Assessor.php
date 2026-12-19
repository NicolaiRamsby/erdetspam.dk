<?php

declare(strict_types=1);

namespace App\Reply;

use App\Inbound\ForwardedMailParser;
use App\Mail\ReplyMail;
use App\Scoring\Domain;
use App\Scoring\Scorer;
use App\Scoring\SuspectMail;

/** Turns the content of a received mail into the answer we send back. */
final readonly class Assessor
{
    public function __construct(
        private ForwardedMailParser $parser,
        private Scorer $scorer,
        private string $inboxAddress,
    ) {}

    public function assess(string $subject, string $plain, ?string $html, ?string $messageId = null): Assessment
    {
        $suspect = $this->parser->parse($subject, $plain, $html);
        $quotesOurAnswer = $suspect !== null && $this->isOurOwnAnswer($suspect);

        // A "thank you" to our answer expects nothing back, and any answer to it reads as if the check failed.
        if ($quotesOurAnswer && preg_match('/^\s*(?:re|sv)\s*:/iu', $subject) === 1) {
            return new Assessment(null, Assessment::REPLY_TO_US);
        }

        if ($suspect === null || $quotesOurAnswer) {
            return new Assessment(
                new ReplyMail(Advice::unreadable($this->inboxAddress), $messageId),
                Advice::UNREADABLE,
            );
        }

        $result = $this->scorer->score($suspect);

        return new Assessment(
            new ReplyMail(
                Advice::forVerdict($result->verdict),
                $messageId,
                array_values($result->reasons),
                $suspect->subject,
                trim($suspect->fromName.' '.($suspect->fromEmail === '' ? '' : "({$suspect->fromEmail})")),
            ),
            $result->verdict->value,
            $suspect,
            $result,
        );
    }

    /** Our own mail stands in the place where a forward has the suspicious one. */
    private function isOurOwnAnswer(SuspectMail $suspect): bool
    {
        $ownDomain = Domain::registrable(substr((string) strrchr($this->inboxAddress, '@'), 1));

        return $ownDomain !== '' && $suspect->senderDomain() === $ownDomain;
    }
}
