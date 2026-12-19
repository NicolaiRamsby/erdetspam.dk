# 0002: Mailgun (EU) frem for egen mailserver

Dato: 18/12-2026. Besluttet af Nicolai.

## Kontekst

Tjenesten skal modtage mail på `tjek@erdetspam.dk` og sende et svar. Det kan en egen mailserver gøre, eller en mailtjeneste, der kalder appen, når der kommer en mail.

## Beslutning

Indgående og udgående mail går gennem Mailgun i EU-regionen. Mailgun modtager mailen og sender den til `POST /api/mailgun/inbound`. Svaret sendes gennem samme konto.

## Hvorfor

- En egen mailserver skal selv holde spam ude, holdes opdateret og passes, og den er en ny vej ind på serveren. Indholdet her er netop mails fra svindlere.
- Mailgun tjekker SPF og DKIM og skriver resultatet i mailens headers. Det er dem, afsenderværnet bygger på ([ADR 0004](0004-svar-kun-til-bekraeftet-afsender.md)).
- Kaldet til appen er signeret, så appen kan afvise alt, der ikke kommer fra Mailgun.
- EU-regionen, fordi mailene indeholder personoplysninger.

## Konsekvenser

- Mailgun ser hver indsendt mail. Hvor længe de gemmer den, skal stå i privatlivsteksten.
- Appen afhænger af tre indstillinger hos Mailgun: ruten til adressen, spamfilteret sat til at mærke og ikke afvise, og signeringsnøglen.
- Uden signeringsnøgle svarer appen 503, og ved forkert signatur 403, så Mailgun prøver igen, og en fejl i opsætningen ikke koster mails.
