# Status

Sidst opdateret: 19/12-2026.

## Hvor står vi

Første udgave er i drift på erdetspam.dk: en mail videresendt til `tjek@erdetspam.dk` bliver vurderet og besvaret. Adressen er ikke delt offentligt endnu. Hvad udgaven kan, står i [specs/2026-12-18-foerste-udgave.md](specs/2026-12-18-foerste-udgave.md).

- Forside, modtagelse fra Mailgun, vurdering og svarmail hænger sammen fra ende til anden og er dækket af Pest-test.
- Scoreren fanger alle 6 svindelmails og beskylder ingen af de 13 ægte i det private testsæt (`tests/Feature/RealMailsTest.php`, springes over hvor filen ikke findes).
- Designet er fastlagt i [design.md](design.md) og bygget som komponenter. Forside, svarmail og testside er bygget på det.
- Siden fortæller søgemaskiner og delingstjenester, hvad den er: sitemap, canonical, delingsdata med billede og ikoner ([specs/2026-12-19-seo-grundlag.md](specs/2026-12-19-seo-grundlag.md)). Filerne under `/build/` gemmes i et år hos den besøgende. Domænet er verificeret i Google Search Console under Deveo-kontoen med en TXT-post i Cloudflare, som skal blive stående, og sitemappet er indsendt.
- Siden `/privatliv` fortæller, hvem der står bag (Deveo ApS), hvad der sker med mailen, og hvad der gemmes. Offentlige sider sætter ingen cookies ([specs/2026-12-19-privatlivstekst.md](specs/2026-12-19-privatlivstekst.md)). Kontaktadressen `kontakt@erdetspam.dk` kræver en rute i Mailgun.
- Siden har indhold til den, der søger eller allerede har klikket ([specs/2026-12-19-indholdssider.md](specs/2026-12-19-indholdssider.md)): `/svindelmails` med seks typer, hver med et opdigtet eksempel, tegnene og hvad man gør; `/hjaelp` med numre til spærring af kort, MitID, hotline, politi og rådgivning; `/spoergsmaal` med spørgsmål og svar om tjenesten. En menu med fire links står øverst og nederst på alle sider; forsiden har den kun nederst og én linje under adressen til den, der allerede har trykket på et link. Numrene står i `config/help.php` og er kontrolleret 19/12-2026.
- Siderne under `/videresend` viser trin for trin, hvordan man videresender en mail i Gmail, Outlook, Mail på iPhone og iPad og Mail på Mac ([specs/2026-12-19-vejledninger-pr-mailprogram.md](specs/2026-12-19-vejledninger-pr-mailprogram.md)). Trinnene er skrevet efter producenternes egen hjælp ([research/2026-12-19-videresend-pr-mailprogram.md](research/2026-12-19-videresend-pr-mailprogram.md)). Forsiden og `/spoergsmaal` linker til dem.
- Et værn mod oversvømmelse står ved modtagelsen, før køen ([specs/2026-12-19-vaern-mod-oversvoemmelse.md](specs/2026-12-19-vaern-mod-oversvoemmelse.md)): afsenderen skal være bekræftet, og der er grænser pr. adresse, pr. domæne og for hele tjenesten. Den, der går over sin egen grænse, får én besked om, at vi svarer igen i morgen. Begrundelsen står i [adr/0014](adr/0014-graenser-ved-modtagelsen.md).
- Mærket er et spørgsmålstegn i en grøn cirkel, tegnet som en form og brugt øverst på siden, i fanen i browseren og i delingsbilledet ([specs/2026-12-19-logo.md](specs/2026-12-19-logo.md), [ADR 0015](adr/0015-maerket-er-spoergsmaalstegnet.md)).
- Drift: site i Forge med egen systembruger og MySQL, kø-worker på databasen, deploy ved push til GitHub (webhook til Forges deploy hook), Cloudflare foran, Mailgun (EU) for mail ind og ud. Begrundelsen står i [adr/0007](adr/0007-drift-forge-cloudflare-databasekoe.md).
- Baggrund: [research/2026-12-18-eksisterende-tjenester.md](research/2026-12-18-eksisterende-tjenester.md), [research/2026-12-18-signaltest.md](research/2026-12-18-signaltest.md) og [research/2026-12-19-svindeltyper-og-hjaelp.md](research/2026-12-19-svindeltyper-og-hjaelp.md).

## Lokalt

```bash
composer install && npm install && npm run build
cp .env.example .env && php artisan key:generate
touch database/database.sqlite && php artisan migrate
php artisan serve
```

På `/preview/test` kan en videresendt mail indsættes som tekst, så man ser hvad der findes i den, og det svar der ville blive sendt. De fem svarmails kan også ses i browseren på `/preview/mail/fraud` (også `caution`, `marketing`, `no_signs`, `unreadable`), og beskeden ved dagsgrænsen på `/preview/mail/daily-limit`. Designguiden med farver, skrift og komponenter står på `/preview/design`, og delingsbilledet på `/preview/share-image`. De findes kun lokalt.

## Hvad nu

Det, der mangler, før adressen deles, opgaverne for at blive fundet på Google, den faste kontrol af numrene, og opgaverne til senere (AI-vurdering, stemmeagent) står i [arbejdsliste.md](arbejdsliste.md). De åbne beslutninger står i [decisions.md](decisions.md).
