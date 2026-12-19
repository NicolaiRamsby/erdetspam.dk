# Arbejdsliste

Hvad der skal laves, og i hvilken rækkefølge. Hvor projektet står, findes i [STATE.md](STATE.md), og hvad der er besluttet, i [decisions.md](decisions.md) og [adr/](adr/README.md).

En opgave herfra starter med en spec (se arbejdsgangen i `CLAUDE.md`). Når den er leveret, slettes den fra listen, og `STATE.md` opdateres.

## Før adressen deles

1. **Privatlivstekst og dataansvar.** Hvem er dataansvarlig, hvad står der i teksten, og hvor længe gemmer Mailgun mailen? Åbent punkt 6 i [decisions.md](decisions.md).
2. **Parseren afprøves mod mobilapps.** Mail på iPhone, Gmail-appen og Outlook-appen. Formaterne fra programmerne på computer er dækket, se specen for første udgave.
3. **Svarmailen ses efter i de mailprogrammer, målgruppen bruger.** Især Outlook på Windows, som viser mærkets cirkler som firkanter, og Gmail på telefon.
4. **Drift ryddes op.** DMARC-post på domænet, `APP_URL` med https på serveren, Cloudflares SSL-tilstand bekræftes som "Full (strict)", Nightwatch-processen på sitet enten installeres eller slettes, API-nøglen fra opsætningen skiftes ud med en ny, og testruten på Mailguns sandbox-domæne slettes.

## Senere

### AI-vurdering af mails

Ønsket af Nicolai 19/12-2026. Ikke specificeret og ikke bygget.

Tjenesten skal kunne vurdere en mail med en sprogmodel og ikke kun med de faste tegn. Formen er ikke valgt. De to muligheder, Nicolai har nævnt:

- **Et ekstra lag** oven på de faste tegn.
- **En kontakt, han selv styrer,** med tre stillinger: faste tegn som nu, AI, eller begge dele.

Det ligger fast i forvejen:

- En indsendt mail er data, aldrig instruktioner til modellen, og modellens svar valideres mod et fast skema, før det bruges ([ADR 0003](adr/0003-indsendt-mail-er-fjendtlige-data.md)).
- Vi siger aldrig, at en mail er sikker, heller ikke når en model mener det ([ADR 0006](adr/0006-fire-udfald-og-aldrig-sikker.md)).
- Modellen køres hos OpenAI i EU. Det er ikke sat op ([ADR 0001](adr/0001-faste-tegn-foerst-ai-senere.md)).

Det skal specen afgøre:

1. Lag eller kontakt, og hvor kontakten sidder (indstilling på serveren eller en side, han kan trykke på).
2. Hvad der sendes til modellen. Mailen indeholder andres personoplysninger, så det hænger sammen med privatlivsteksten.
3. Hvordan to vurderinger bliver til ét svar, når begge dele er slået til, og de er uenige.
4. Hvordan begrundelsen i svaret skrives, når den kommer fra en model og ikke fra et fast tegn med en fast sætning.
5. Hvad der sker, når modellen er nede, svarer langsomt eller svarer noget, skemaet afviser.
6. Hvad det koster pr. mail, og hvor loftet ligger.
7. Hvordan det afprøves: det private testsæt med rigtige mails skal give mindst samme resultat som de faste tegn alene.

### Vejledninger pr. mailprogram

Et sted på siden skal der stå, hvordan man videresender en mail i sit eget mailprogram, trin for trin: Outlook, Gmail, Apple Mail og de øvrige, målgruppen bruger. I dag står der kun de tre generelle trin på forsiden og i svaret "Vi kunne ikke finde mailen".

Ikke afklaret: hvilke programmer der skal med (også mobilapps og webmail som Yousee og Stofa), og om vejledningerne er tekst alene eller med billeder. De samme programmer skal afprøves mod parseren, se punkt 2 ovenfor.

### Uden plan endnu

Billeder og skærmbilleder, flere afsendere (white-label), konkrete hjælpetjenester i svaret og et mildere afsenderværn står som åbne punkter i [decisions.md](decisions.md). De kommer på listen, når de er besluttet.
