# Status

Sidst opdateret: 19/12-2026.

## Hvor står vi

Første udgave er i drift på erdetspam.dk: en mail videresendt til `tjek@erdetspam.dk` bliver vurderet og besvaret. Adressen er ikke delt offentligt endnu. Hvad udgaven kan, står i [specs/2026-12-18-foerste-udgave.md](specs/2026-12-18-foerste-udgave.md).

- Forside, modtagelse fra Mailgun, vurdering og svarmail hænger sammen fra ende til anden og er dækket af Pest-test.
- Scoreren fanger alle svindelmails og beskylder ingen af de ægte i de to private testsæt på 19 og 92 mails (`tests/Feature/RealMailsTest.php`, springes over hvor filerne ikke findes). Af de svindelmails, reglerne ikke var skrevet ud fra, blev 5 af 8 fanget, før reglerne blev rettet ([research/2026-12-19-test-mod-spam-mappen.md](research/2026-12-19-test-mod-spam-mappen.md)).
- Designet er fastlagt i [design.md](design.md) og bygget som komponenter. Forside, svarmail og testside er bygget på det.
- Siden fortæller søgemaskiner og delingstjenester, hvad den er: sitemap, canonical, delingsdata med billede og ikoner ([specs/2026-12-19-seo-grundlag.md](specs/2026-12-19-seo-grundlag.md)). Filerne under `/build/` gemmes i et år hos den besøgende. Domænet er verificeret i Google Search Console under Deveo-kontoen med en TXT-post i Cloudflare, som skal blive stående, og sitemappet er indsendt.
- Siden `/privatliv` fortæller, hvem der står bag (Deveo ApS), hvad der sker med mailen, og hvad der gemmes. Offentlige sider sætter ingen cookies ([specs/2026-12-19-privatlivstekst.md](specs/2026-12-19-privatlivstekst.md)).
- Siden har indhold til den, der søger eller allerede har klikket ([specs/2026-12-19-indholdssider.md](specs/2026-12-19-indholdssider.md)): `/svindelmails` med seks typer, hver med et opdigtet eksempel, tegnene og hvad man gør; `/hjaelp` med numre til spærring af kort, MitID, hotline, politi og rådgivning; `/spoergsmaal` med spørgsmål og svar om tjenesten. En menu med fire links står øverst og nederst på alle sider; forsiden har den kun nederst og én linje under adressen til den, der allerede har trykket på et link. Numrene står i `config/help.php` og er kontrolleret 19/12-2026.
- Siderne under `/videresend` viser trin for trin, hvordan man videresender en mail i Gmail, Outlook, Mail på iPhone og iPad og Mail på Mac ([specs/2026-12-19-vejledninger-pr-mailprogram.md](specs/2026-12-19-vejledninger-pr-mailprogram.md)). Trinnene er skrevet efter producenternes egen hjælp ([research/2026-12-19-videresend-pr-mailprogram.md](research/2026-12-19-videresend-pr-mailprogram.md)). Forsiden og `/spoergsmaal` linker til dem.
- Et værn mod oversvømmelse står ved modtagelsen, før køen ([specs/2026-12-19-vaern-mod-oversvoemmelse.md](specs/2026-12-19-vaern-mod-oversvoemmelse.md)): afsenderen skal være bekræftet, og der er grænser pr. adresse, pr. domæne og for hele tjenesten. Den, der går over sin egen grænse, får én besked om, at vi svarer igen i morgen. Begrundelsen står i [adr/0014](adr/0014-graenser-ved-modtagelsen.md).
- Mærket er et spørgsmålstegn i en grøn cirkel, tegnet som en form og brugt øverst på siden, i fanen i browseren og i delingsbilledet ([specs/2026-12-19-logo.md](specs/2026-12-19-logo.md), [ADR 0015](adr/0015-maerket-er-spoergsmaalstegnet.md)).
- En sprogmodel kan vurdere mailen oven på de faste tegn ([specs/2026-12-19-ai-vurdering.md](specs/2026-12-19-ai-vurdering.md), [ADR 0016](adr/0016-sprogmodellen-kan-kun-skaerpe.md)). Den kan kun skærpe en vurdering og vælger sine begrundelser og en detalje til hver fra faste lister, så sætningerne i svaret er vores ([ADR 0017](adr/0017-faste-saetninger-med-huller.md)). Laget er bygget mod OpenAI og dækket af Pest-test med efterlignede svar, men det står slukket (`ERDETSPAM_AI_MODE=off`): det er ikke afgjort, hvor mails fra borgere behandles. Mod de to private testsæt kaldte modellen alene alle 21 svindelmails svindel og beskyldte ingen af de 85 ægte, for 0,6 cent pr. mail.
- De hjemmesider, en mail linker til, kan slås op på Googles liste over usikre sider ([specs/2026-12-19-liste-over-usikre-sider.md](specs/2026-12-19-liste-over-usikre-sider.md), [ADR 0018](adr/0018-opslag-paa-googles-liste-over-usikre-sider.md)). Kun hjemmesidens navn sendes, et hit giver "Det ligner svindel", og svaret siger, at listen kommer fra Google og ikke er fejlfri. Google matcher selv hoveddomænet, når et underdomæne slås op, men en side, der kun står på listen med en bestemt sti, fanges ikke. Opslaget er dækket af Pest-test med efterlignede svar og afprøvet lokalt mod Google med Googles egne testadresser. Det står slukket som standard (`ERDETSPAM_UNSAFE_SITES=off`) og tændes i drift med nøglen i Forge.
- Nicolai får besked som mail, når noget går galt, og hver morgen, når tjenesten er blevet brugt ([specs/2026-12-19-besked-naar-svar-ikke-blev-sendt.md](specs/2026-12-19-besked-naar-svar-ikke-blev-sendt.md), [ADR 0019](adr/0019-beskeder-om-drift-som-mail.md)). Hver time ser serveren efter job, der har fejlet alle forsøg, mails afvist ved grænsen for hele tjenesten og en kø, der har stået stille i over 15 minutter, og sender højst én mail med tal, tidsrum og fejlens type. Kl. 7.00 dansk tid sendes gårsdagens antal pr. svar. Begge kræver `ERDETSPAM_ALERT_ADDRESS` i `.env` og at planlæggeren (`schedule:run`) kører hvert minut. Uden adressen sendes intet.
- En mail til `kontakt@erdetspam.dk` sendes videre til samme adresse som beskederne om driften ([specs/2026-12-19-kontaktmails-sendes-videre.md](specs/2026-12-19-kontaktmails-sendes-videre.md), [ADR 0020](adr/0020-kontaktmails-sendes-videre-af-appen.md)). Appen ser på, hvem mailen var sendt til, og sender afsenderens adresse, emnet og teksten videre som en ny mail, hvor svar går til afsenderen. Kontrollen ved døren er den samme som for `tjek@`. Mailen vurderes ikke, gemmes ikke og får intet automatisk svar. Det kræver, at ruten i Mailgun dækker begge adresser.
- Drift: site i Forge med egen systembruger og MySQL, kø-worker på databasen, deploy ved push til GitHub (webhook til Forges deploy hook), Cloudflare foran, Mailgun (EU) for mail ind og ud. Begrundelsen står i [adr/0007](adr/0007-drift-forge-cloudflare-databasekoe.md).
- Baggrund: [research/2026-12-18-eksisterende-tjenester.md](research/2026-12-18-eksisterende-tjenester.md), [research/2026-12-18-signaltest.md](research/2026-12-18-signaltest.md), [research/2026-12-19-test-mod-spam-mappen.md](research/2026-12-19-test-mod-spam-mappen.md) og [research/2026-12-19-svindeltyper-og-hjaelp.md](research/2026-12-19-svindeltyper-og-hjaelp.md).

## Lokalt

```bash
composer install && npm install && npm run build
cp .env.example .env && php artisan key:generate
touch database/database.sqlite && php artisan migrate
php artisan serve
```

På `/preview/test` kan en videresendt mail indsættes som tekst, så man ser hvad der findes i den, hvad listen over usikre sider og sprogmodellen svarede, hvis de er slået til, og det svar der ville blive sendt. De fem svarmails kan også ses i browseren på `/preview/mail/fraud` (også `caution`, `marketing`, `no_signs`, `unreadable`, og `fraud?listed=1` med linjen om listen over usikre sider), og beskeden ved dagsgrænsen på `/preview/mail/daily-limit`. Designguiden med farver, skrift og komponenter står på `/preview/design`, og delingsbilledet på `/preview/share-image`. De findes kun lokalt.

Sprogmodellen prøves lokalt med `OPENAI_API_KEY` og `ERDETSPAM_AI_MODE=doubt` i `.env`. Opslaget på listen over usikre sider prøves lokalt med `GOOGLE_WEB_RISK_KEY` og `ERDETSPAM_UNSAFE_SITES=on`.

`php artisan erdetspam:report-missed` og `php artisan erdetspam:report-checks` sender de to beskeder til Nicolai med det samme. Lokalt havner de i loggen, når `ERDETSPAM_ALERT_ADDRESS` er sat. De kan ses i browseren med opdigtede tal på `/preview/operator/missed`, `/preview/operator/refused` og `/preview/operator/daily`. En opdigtet mail til kontaktadressen, som den ser ud, når den er sendt videre, står på `/preview/operator/contact`.

`php artisan erdetspam:ai-trial` kører de private testmails mod modellen og viser, hvad den ændrer, og hvad det koster. Hver mail er et betalt kald, og kommandoen virker kun lokalt.

## Hvad nu

Det, der mangler, før adressen deles, opgaverne for at blive fundet på Google, den faste kontrol af numrene, og opgaverne til senere (sprogmodellen tændes, stemmeagent) står i [arbejdsliste.md](arbejdsliste.md). De åbne beslutninger står i [decisions.md](decisions.md).
