<?php

return [

    // The address citizens forward suspicious mails to. Shown on the front page.
    'inbox_address' => env('ERDETSPAM_INBOX_ADDRESS', 'tjek@erdetspam.dk'),

    // Where citizens write about their data. Shown on /privatliv.
    'contact_address' => env('ERDETSPAM_CONTACT_ADDRESS', 'kontakt@erdetspam.dk'),

    // Where the operator is told about missed replies and yesterday's numbers. Only ever set in
    // .env: the repository is public. Empty means no such mails are sent.
    'alert_address' => env('ERDETSPAM_ALERT_ADDRESS', ''),

    // The company that answers for the service (the data controller). Shown on /privatliv.
    'operator' => [
        'name' => 'Deveo ApS',
        'cvr' => '38994778',
    ],

    // Mail claiming to come from our own domain is never answered (loop protection).
    'domain' => env('ERDETSPAM_DOMAIN', 'erdetspam.dk'),

    // Only answer when SPF or DKIM backs the visible sender. Without it the service
    // could be used to send our reply to someone who never wrote to us.
    'require_sender_authentication' => (bool) env('ERDETSPAM_REQUIRE_SENDER_AUTH', true),

    // Mails per sender per day. The first one above this gets a single notice, the rest silence.
    'daily_limit_per_sender' => (int) env('ERDETSPAM_DAILY_LIMIT_PER_SENDER', 20),

    // Mails per sender domain per day, so one domain cannot answer for a thousand addresses.
    'daily_limit_per_domain' => (int) env('ERDETSPAM_DAILY_LIMIT_PER_DOMAIN', 60),

    // Mails for the whole service. Above these nothing is queued until the hour or the day has passed.
    'hourly_limit' => (int) env('ERDETSPAM_HOURLY_LIMIT', 200),
    'daily_limit' => (int) env('ERDETSPAM_DAILY_LIMIT', 1000),

    // Mail providers where many citizens share one domain: no limit per domain, only per sender
    // and for the whole service. A provider missing here gets the domain limit until it is added.
    'shared_mail_domains' => [
        'gmail.com', 'googlemail.com',
        'hotmail.com', 'hotmail.dk', 'outlook.com', 'outlook.dk', 'live.com', 'live.dk', 'msn.com',
        'icloud.com', 'me.com', 'mac.com',
        'yahoo.com', 'yahoo.dk',
        'proton.me', 'protonmail.com',
        'yousee.dk', 'mail.dk', 'tele.dk', 'tdcadsl.dk', 'stofanet.dk', 'privat.dk', 'webspeed.dk',
        'jubii.dk', 'ofir.dk', 'sol.dk',
    ],

    // A language model as a second opinion on top of the fixed signs. It can only make an
    // answer stricter. "off" asks nobody, "doubt" asks about mails the fixed signs have not
    // called fraud, "always" asks about every mail.
    'ai' => [
        'mode' => env('ERDETSPAM_AI_MODE', 'off'),

        // Calls to the model per day. Above this the fixed signs answer alone.
        'daily_limit' => (int) env('ERDETSPAM_AI_DAILY_LIMIT', 300),

        // Where the model is reached. A setting, so the same code can use another region or host.
        'base_url' => env('OPENAI_BASE_URL', 'https://api.openai.com/v1'),
        'key' => env('OPENAI_API_KEY', ''),

        // A dated snapshot, so the model does not change under us without a new trial.
        'model' => env('OPENAI_MODEL', 'gpt-5.5-2026-04-23'),
        'reasoning_effort' => env('OPENAI_REASONING_EFFORT', 'low'),
        'timeout' => (int) env('OPENAI_TIMEOUT', 20),
    ],

    // Asks Google Web Risk whether the sites a mail links to are on its list of unsafe sites.
    // Only the host name is sent. Off until the switch says "on" and a key is in place:
    // anything else, a typo included, leaves it off.
    'unsafe_sites' => [
        'enabled' => strtolower(trim((string) env('ERDETSPAM_UNSAFE_SITES', 'off'))) === 'on'
            && (string) env('GOOGLE_WEB_RISK_KEY', '') !== '',
        'key' => env('GOOGLE_WEB_RISK_KEY', ''),

        // Lookups per day. 3,000 a day stays under the 100,000 a month that are free.
        'daily_limit' => (int) env('ERDETSPAM_UNSAFE_SITES_DAILY_LIMIT', 3000),

        // Seconds per lookup. The citizen is waiting, and a mail can cost four lookups.
        'timeout' => 3,
    ],

    // Counts visits with Google Analytics, and only for a visitor who has said yes. Empty, or
    // anything that is not a measurement id, means no counting and no question about cookies.
    'analytics' => [
        'id' => preg_match('/^G-[A-Z0-9]{4,20}$/', (string) env('GOOGLE_ANALYTICS_ID', '')) === 1
            ? (string) env('GOOGLE_ANALYTICS_ID')
            : '',
    ],

];
