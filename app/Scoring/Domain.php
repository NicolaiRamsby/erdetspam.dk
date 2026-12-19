<?php

declare(strict_types=1);

namespace App\Scoring;

final class Domain
{
    // Stand-in for the Public Suffix List; replace with a PSL library before relying on exotic TLDs.
    private const TWO_PART_SUFFIXES = [
        'co.uk', 'org.uk', 'ac.uk', 'gov.uk', 'com.au', 'co.nz', 'co.jp', 'com.br', 'com.tr', 'co.za',
    ];

    /**
     * Bulk-mail platforms whose tracking domains legitimately replace the sender's own links.
     */
    private const MAIL_PLATFORMS = [
        'klclick.com', 'klclick1.com', 'kmail-lists.com', 'myklpages.com', // Klaviyo
        'beehiiv.com', 'beehiivstatus.com',
        'onpdr.com', // Pipedrive Campaigns
        'list-manage.com', 'mailchi.mp', // Mailchimp
        'sendgrid.net',
    ];

    public static function registrable(string $host): string
    {
        $labels = explode('.', mb_strtolower(trim($host, '. ')));
        $lastTwo = implode('.', array_slice($labels, -2));
        $take = in_array($lastTwo, self::TWO_PART_SUFFIXES, true) ? 3 : 2;

        return implode('.', array_slice($labels, -$take));
    }

    public static function isMailPlatform(string $registrableDomain): bool
    {
        return in_array($registrableDomain, self::MAIL_PLATFORMS, true);
    }
}
