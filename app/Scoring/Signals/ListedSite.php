<?php

declare(strict_types=1);

namespace App\Scoring\Signals;

use App\Scoring\Domain;
use App\Scoring\SuspectMail;
use App\Scoring\UnsafeSites\LookupBudget;
use App\Scoring\UnsafeSites\LookupTrace;
use App\Scoring\UnsafeSites\UnsafeSiteLookup;

/**
 * A site the mail links to is on a list of unsafe sites: others have already seen it used
 * to trick people. The only sign that is enough on its own to say fraud.
 */
final readonly class ListedSite implements Signal
{
    public const KEY = 'listed_site';

    // The site is not named: a mail program can turn a name into a link, and then we would
    // have sent the citizen a link to it ourselves. "Usikre" and not "svindel": the list can be wrong.
    public const SENTENCE = 'Mailen linker til en hjemmeside, der står på en liste over usikre hjemmesider.';

    // The list's owner requires that its source and its limits are shown with every warning built on it.
    public const SOURCE_NOTE = 'Listen kommer fra Google. Den er ikke fejlfri: en side kan mangle på listen, og en side kan stå der ved en fejl.';

    // Each lookup can cost a few seconds; the citizen is waiting for an answer.
    private const MAX_LOOKUPS = 4;

    public function __construct(
        private UnsafeSiteLookup $lookup,
        private LookupBudget $budget,
        private LookupTrace $trace,
    ) {}

    public function key(): string
    {
        return self::KEY;
    }

    public function weight(): int
    {
        return 3;
    }

    public function detect(SuspectMail $mail): ?string
    {
        $this->trace->start();

        foreach ($this->hosts($mail) as $host) {
            if (! $this->budget->spend()) {
                $this->trace->record($host, LookupTrace::OVER_LIMIT);

                return null;
            }

            $listed = $this->lookup->isListed($host);

            $this->trace->record($host, match ($listed) {
                true => LookupTrace::LISTED,
                false => LookupTrace::NOT_LISTED,
                null => LookupTrace::NO_ANSWER,
            });

            if ($listed === true) {
                return self::SENTENCE;
            }
        }

        return null;
    }

    /**
     * The hosts to ask about. Those outside the sender's own domain come first: when a mail
     * has more links than we look up, the scam site is rarely on the domain the mail claims to be from.
     *
     * @return list<string>
     */
    private function hosts(SuspectMail $mail): array
    {
        $sender = $mail->senderDomain();
        $foreign = [];
        $own = [];

        foreach (array_unique(array_column($mail->links, 'host')) as $host) {
            $domain = Domain::registrable($host);

            if (Domain::isMailPlatform($domain)) {
                continue;
            }

            if ($domain === $sender) {
                $own[] = $host;
            } else {
                $foreign[] = $host;
            }
        }

        return array_slice([...$foreign, ...$own], 0, self::MAX_LOOKUPS);
    }
}
