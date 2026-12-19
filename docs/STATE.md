# Status

Sidst opdateret: 19/12-2026.

## Hvor står vi

Første udgave er bygget og virker lokalt, men er ikke i drift. Hvad den kan, står i [specs/2026-12-18-foerste-udgave.md](specs/2026-12-18-foerste-udgave.md).

- Forside, modtagelse fra Mailgun, vurdering og svarmail hænger sammen fra ende til anden og er dækket af Pest-test.
- Scoreren fanger alle 6 svindelmails og beskylder ingen af de 13 ægte i det private testsæt (`tests/Feature/RealMailsTest.php`, springes over hvor filen ikke findes).
- Designet er fastlagt i [design.md](design.md) og bygget som komponenter. Forside, svarmail og testside er bygget på det.
- Baggrund: [research/2026-12-18-eksisterende-tjenester.md](research/2026-12-18-eksisterende-tjenester.md) og [research/2026-12-18-signaltest.md](research/2026-12-18-signaltest.md).

## Lokalt

```bash
composer install && npm install && npm run build
cp .env.example .env && php artisan key:generate
touch database/database.sqlite && php artisan migrate
php artisan serve
```

På `/preview/test` kan en videresendt mail indsættes som tekst, så man ser hvad der findes i den, og det svar der ville blive sendt. De fem svarmails kan også ses i browseren på `/preview/mail/fraud` (også `caution`, `marketing`, `no_signs`, `unreadable`). Designguiden med farver, skrift og komponenter står på `/preview/design`. Alle tre findes kun lokalt.

## Mangler før drift

1. Mailgun-konto i EU med domænet, MX-poster, en route der videresender til `/api/mailgun/inbound`, og spamfilteret sat til at mærke med headers (afsenderværnet læser `X-Mailgun-Spf` og `X-Mailgun-Dkim-Check-Result`).
2. Site i Forge med egen systembruger (website isolation), MySQL-database, kø-worker og scheduler.
3. Afprøvning af parseren mod rigtige videresendelser fra mobilapps (Mail på iPhone, Gmail- og Outlook-appen). Formaterne fra programmerne på computer er dækket, se specen.
4. Privatlivstekst og afklaring af dataansvar.
5. De åbne punkter i [decisions.md](decisions.md).

## Planlagt, ikke bygget

- **Vejledninger pr. mailprogram.** Et sted på siden skal der stå, hvordan man videresender en mail i sit eget mailprogram, trin for trin: Outlook, Gmail, Apple Mail og de øvrige, målgruppen bruger. I dag står der kun de tre generelle trin på forsiden og i svaret "Vi kunne ikke finde mailen". Ikke afklaret endnu: hvilke programmer der skal med (også mobilapps og webmail som Yousee og Stofa), og om vejledningerne skal være tekst alene eller med billeder. Hænger sammen med punkt 3 ovenfor, fordi de samme programmer skal afprøves mod parseren.
