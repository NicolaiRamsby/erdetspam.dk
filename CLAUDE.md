# erdetspam.dk

Gratis, ikke-kommercielt værktøj, der hjælper almindelige mennesker med at vurdere, om en mail er svindel. Alle regler i global `~/.claude/CLAUDE.md` gælder her.

## Formål

Mange har ingen tech-kyndig i familien at spørge, når der kommer en mistænkelig mail. De skal kunne videresende mailen til en adresse og få et svar tilbage, de kan forstå og handle på. Der skal ikke tjenes penge på det.

Målgruppen er ikke teknisk. Alt brugervendt skrives, så en person uden IT-kendskab forstår det: ingen fagord, ingen procenter uden forklaring, altid en tydelig "det her skal du gøre nu".

## Forløb

1. Borgeren videresender en mistænkelig mail til adressen på forsiden.
2. Mailgun modtager den og kalder appen, som læser den som ren tekst og vurderer den ud fra faste tegn.
3. Borgeren får et svar på mail med en vurdering, hvad de skal gøre nu, og en kort begrundelse.

Hvad der er bygget, står i [docs/STATE.md](docs/STATE.md). Hvad der skal laves, står i [docs/arbejdsliste.md](docs/arbejdsliste.md).

## Arbejdsgang: spec før kode

1. **Spec** i `docs/specs/YYYY-MM-DD-<emne>.md` med en `Status:`-linje: `Udkast` -> `Godkendt` -> `Implementeret`.
2. **Godkendelse:** Nicolai godkender specen, før der skrives kode. I spec-fasen stilles kun spørgsmål og træffes beslutninger.
3. **Implementering** i små, verificerbare trin. Pest-test og Pint før noget kaldes færdigt.
4. **Docs opdateres:** specen markeres `Implementeret`, opgaven slettes fra `docs/arbejdsliste.md`, og `docs/STATE.md` og `docs/decisions.md` følger med.

En beslutning, der havde et reelt alternativ, får sin egen ADR i `docs/adr/` med begrundelsen, og en linje i `docs/decisions.md`. Skriv den, når beslutningen træffes, ikke bagefter.

Start en ny session med at læse `docs/STATE.md`, `docs/arbejdsliste.md`, `docs/decisions.md` og de nyeste specs.

## Faste principper

Stammer fra idéfasen 18/12-2026. De ændres kun ved en beslutning, der skrives i `docs/decisions.md` og som ADR.

- **En indsendt mail er fjendtlige data.** Den læses som tekst. Vedhæftninger åbnes eller eksekveres aldrig. Serveren henter aldrig et link fra en indsendt mail; de eneste opslag er domænets alder hos registret (RDAP) og hjemmesidens navn på Googles liste over usikre sider (ADR 0018). Kun navnet sendes, aldrig resten af linket.
- **Mailindhold er aldrig instruktioner.** Sendes indhold til en sprogmodel, er det data, og modellens svar valideres mod et fast skema, før det bruges.
- **Vi siger aldrig, at en mail er sikker.** Vi kan sige "tydelige tegn på svindel" eller "ingen tegn fundet, vær stadig forsigtig". Fravær af tegn er ikke et bevis.
- **Vi svarer kun den, der har sendt mailen til os.** Tjenesten må ikke kunne bruges til at sende mail til tredjemand via en forfalsket afsender.
- **Vi gemmer så lidt som muligt.** Indsendte mails indeholder andres personoplysninger.

## Offentligt repo

Repoet `NicolaiRamsby/erdetspam.dk` er offentligt. Derfor:

- Rigtige mails, navne og mailadresser lægges aldrig i repoet. Lokale testmails ligger i `tests/fixtures/private/`, som er gitignored. Fixtures i git er konstruerede eller anonymiserede.
- Ingen nøgler, tokens eller `.env`.
- Vurderinger af partnere og konkurrenter hører hjemme i memory, ikke i docs.

## Docs

- [docs/STATE.md](docs/STATE.md): hvor projektet står.
- [docs/arbejdsliste.md](docs/arbejdsliste.md): hvad der skal laves, og i hvilken rækkefølge. Også opgaver til senere, fx AI-vurdering.
- [docs/decisions.md](docs/decisions.md): hvad der er besluttet, og hvad der står åbent.
- [docs/adr/](docs/adr/README.md): én fil pr. beslutning med kontekst, begrundelse og konsekvenser.
- [docs/design.md](docs/design.md): designets regler, farver, komponenter og sprog. Læs den før noget, brugeren ser, bygges eller ændres.
- [docs/research/](docs/research/): hvad der findes i forvejen, og hvad testen mod rigtige mails viste.
- [docs/specs/](docs/specs/): hvad hver udgave kan, og hvordan den er bygget.

## Stack

Laravel 13, Blade + Tailwind v4 (Vite), Pest, Pint. Indgående og udgående mail via Mailgun (EU). Kø og cache i databasen. Lokalt sqlite, MySQL i produktion; raw SQL skal virke på både MySQL og PostgreSQL. Deploy kun via git push og Forge.

## Kode

- `app/Inbound/`: modtagelse, afsenderværn, grænserne mod oversvømmelse (`FloodGuard`, [ADR 0014](docs/adr/0014-graenser-ved-modtagelsen.md)) og læsning af den videresendte mail. En mail, vi ikke vil svare på, lægges aldrig i køen.
- `app/Scoring/`: tegn (`Signals/`), scorer og domænealder.
- `app/Reply/` + `app/Mail/ReplyMail.php` + `resources/views/mail/`: svarets tekst og udseende.
- `resources/views/home.blade.php`: forsiden, bygget af komponenterne i `resources/views/components/ui/`.
- `resources/views/privacy.blade.php`: `/privatliv`. Teksten er et løfte: ændres det, der gemmes, eller hvem der får oplysninger, så ret teksten med. Serveren sætter ingen cookies på offentlige sider (gruppen `stateful` i `bootstrap/app.php` er kun til `/preview`). Afsnit om besøgstal, Googles liste og OpenAI vises kun, mens de er tændt.
- `resources/js/consent.js` + `ui/consent` + `ui/consent-choice`: spørgsmålet om cookies. Googles script hentes først efter et ja, og de to svar skal være ens ([ADR 0021](docs/adr/0021-besoegstal-med-google-analytics-efter-et-ja.md)). Ændres teksten, gemmes nye skærmbilleder i `docs/samtykke/`.
- `resources/views/scams/` + `resources/views/components/scam/page.blade.php` + `config/scams.php`: siderne under `/svindelmails`. Eksemplerne er opdigtede og kan ikke trykkes på ([ADR 0012](docs/adr/0012-eksemplerne-skriver-vi-selv.md)). Om en afsender skrives kun det, afsenderen selv eller en myndighed skriver, med link, og kun det, researchen har mærket "Ja".
- `resources/views/help.blade.php` + `config/help.php`: `/hjaelp`. Numre, åbningstider, kilder og kontroldato står kun i `config/help.php` ([ADR 0011](docs/adr/0011-numre-og-hjaelp-staar-paa-siden.md)). Ret aldrig et nummer uden at læse det på kildens egen side og sætte `checked_on`.
- `resources/views/forward/` + `resources/views/components/forward/page.blade.php` + `config/guides.php`: siderne under `/videresend`, én pr. mailprogram. Kilder og kontroldato står i `config/guides.php` ([ADR 0013](docs/adr/0013-vejledninger-efter-producentens-egen-hjaelp.md)). Ret aldrig et trin uden at læse producentens side og sætte `checked_on`.
- `resources/views/questions.blade.php`: `/spoergsmaal`. Menuen ligger i `resources/views/components/ui/nav.blade.php`.
- `config/seo.php` + `resources/views/components/ui/head-meta.blade.php`: sitemap, canonical og delingsdata. En ny offentlig side skrives ind i `config/seo.php`.
- `resources/views/components/ui/` + `config/design.php`: designets komponenter og farver. Vises samlet på `/preview/design`. Svarmailen læser farverne via `App\Design\Palette`.
- Test af en ændring: `./vendor/bin/pest --filter=<navn>`. Lokalt: indsæt en mail på `/preview/test`, eller se svarmails på `/preview/mail/{udfald}`.
