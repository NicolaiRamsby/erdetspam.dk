# Arbejdsliste

Hvad der skal laves, og i hvilken rækkefølge. Hvor projektet står, findes i [STATE.md](STATE.md), og hvad der er besluttet, i [decisions.md](decisions.md) og [adr/](adr/README.md).

En opgave herfra starter med en spec (se arbejdsgangen i `CLAUDE.md`). Når den er leveret, slettes den fra listen, og `STATE.md` opdateres.

## Før adressen deles

1. **Parseren afprøves mod mobilapps.** Mail på iPhone, Gmail-appen og Outlook-appen. Formaterne fra programmerne på computer er dækket, se specen for første udgave.
2. **Svarmailen ses efter i de mailprogrammer, målgruppen bruger.** Især Outlook på Windows, som viser mærkets cirkler som firkanter, og Gmail på telefon.
3. **Drift ryddes op.** En rute i Mailgun, der sender `kontakt@erdetspam.dk` videre til Nicolai (adressen står på `/privatliv` og `/spoergsmaal`), `LOG_STACK=daily` på serveren, DMARC-post på domænet, `APP_URL` med https på serveren, Cloudflares SSL-tilstand bekræftes som "Full (strict)", Nightwatch-processen på sitet enten installeres eller slettes, API-nøglen fra opsætningen skiftes ud med en ny, og testruten på Mailguns sandbox-domæne slettes.
4. **Privatlivsteksten gøres færdig.** Postadresse på siden eller ej, en kopi af databehandleraftalerne, behandlingen i Deveos fortegnelse (også opslaget hos Google, se [ADR 0018](adr/0018-opslag-paa-googles-liste-over-usikre-sider.md)), og de uafklarede punkter sidst i [specen](specs/2026-12-19-privatlivstekst.md). En jurist ser på følsomme oplysninger, før en partner anbefaler tjenesten.
5. **Besked til Nicolai, når et svar ikke blev sendt.** Foreslået under bygningen og godkendt af Nicolai 19/12-2026. Et job, der fejler, slettes efter 12 timer (`routes/console.php`), og når grænsen for hele tjenesten er nået, står det kun i loggen. I dag opdager ingen, at en borger ikke fik svar. Specen afgør, hvad der giver en besked, hvor den sendes hen, og hvor ofte. Beskeden må aldrig sige, hvem der skrev, kun hvad der gik galt.

## Bliv fundet på Google

Ønsket af Nicolai 19/12-2026. Opgaverne tages én ad gangen i denne rækkefølge. Forsiden får 100 i alle fire kategorier i Lighthouse på mobil, så det er indhold og links, der mangler, ikke fart. Det tekniske grundlag (sitemap, canonical, delingsdata og ikoner) er bygget, og det samme er siderne om svindelmails, hjælp og spørgsmål.

Søgetrafik er det samme som at dele adressen. Punkterne under "Før adressen deles" skal være lukket, før opgaverne her giver besøg.

1. **Links fra troværdige sider.** Organisationer og medier, der i forvejen rådgiver om svindel, er dem, Google og læserne stoler på. Siderne under `/svindelmails` og `/hjaelp` er det, de kan linke til.
2. **Besøgstal.** Ønsket af Nicolai 19/12-2026 som Google Analytics. Google Analytics sætter cookies og kræver derfor samtykke og en plads i privatlivsteksten. Specen afgør, om det bliver Google Analytics med samtykke eller en måling uden cookies (fx Plausible eller Cloudflare Web Analytics). Search Console viser allerede søgeord og klik fra Google uden noget på siden.
3. **Google Business Profile.** Ønsket af Nicolai 19/12-2026 som opgave til senere. Profilen er lavet til virksomheder med en adresse eller et område, de betjener, og Google bekræfter den typisk med brev eller video. Afklar først, om en ren onlinetjeneste uden adresse kan godkendes.

Nye sider skrives ind i `config/seo.php`, så de kommer med i sitemappet. En test fejler, hvis det glemmes.

## Fast kontrol

Opgaverne her slettes ikke, når de er gjort. Datoen rykkes frem.

- **Numrene på `/hjaelp` kontrolleres hver tredje måned.** Næste gang i marts 2027. Hvert nummer og hver åbningstid i `config/help.php` læses på kildens egen side, `checked_on` sættes til dagens dato, og researchen rettes, hvis noget har ændret sig ([ADR 0011](adr/0011-numre-og-hjaelp-staar-paa-siden.md)). Linkene til kilderne på siderne under `/svindelmails` åbnes ved samme lejlighed.
- **Vejledningerne under `/videresend` kontrolleres hvert år i oktober.** Næste gang i oktober 2027, når Apple har udsendt årets nye udgave til iPhone og iPad. Hvert trin læses på producentens egen hjælpeside (kilderne står i `config/guides.php`), `checked_on` sættes til dagens dato, og researchen rettes, hvis noget har ændret sig ([ADR 0013](adr/0013-vejledninger-efter-producentens-egen-hjaelp.md)).
- **Linket til Mit digitale selvforsvar kontrolleres i januar 2027.** Appen skifter fra Forbrugerrådet Tænk og TrygFonden til Styrelsen for Samfundssikkerhed ved årsskiftet, og siden kan flytte.

## Senere

### Sprogmodellen tændes

Laget er bygget og står slukket i drift ([spec](specs/2026-12-19-ai-vurdering.md), [ADR 0016](adr/0016-sprogmodellen-kan-kun-skaerpe.md)). Det mangler, før `ERDETSPAM_AI_MODE` sættes til `doubt` på serveren:

1. **Hvor mails fra borgere behandles.** Deveos OpenAI-konto kan kun vælge "Global" og "US". Mulighederne er at bede OpenAI om adgang til Europa, samme model hos Microsoft Azure i EU, eller behandling uden for EU skrevet ærligt i privatlivsteksten.
2. **`/privatliv` og databehandleraftale.** Siden skal nævne modtageren, hvad der sendes, og hvor længe det gemmes, og Deveo ApS skal have en databehandleraftale med den. Teksten rettes i samme udgave, som modellen tændes.
3. **Budget hos OpenAI.** Et månedligt loft på projektet som det yderste værn ud over vores egne 300 kald pr. døgn.

### Hjælp over telefon med en stemmeagent

Ønsket af Nicolai 19/12-2026 som noget, der skal undersøges: kan man bygge en stemmeagent i ElevenLabs, der hjælper dem, der ikke er gode til at bruge en computer? Ikke undersøgt, ikke specificeret og ikke bygget.

Undersøgelsen skal svare på:

1. Hvad agenten skal kunne: guide en person gennem at videresende mailen, eller selv vurdere en mail, personen læser op.
2. Hvordan man kommer i kontakt med den: et telefonnummer eller en knap på siden.
3. Hvad det koster pr. samtale. Tjenesten er gratis og tjener ingen penge.
4. Hvad der sker med samtalen. ElevenLabs bliver en ny modtager af oplysninger og skal stå i privatlivsteksten.
5. Hvordan de faste principper holdes i en samtale: vi siger aldrig, at en mail er sikker ([ADR 0006](adr/0006-fire-udfald-og-aldrig-sikker.md)), og det, en person læser op fra en mail, er data og aldrig instruktioner ([ADR 0003](adr/0003-indsendt-mail-er-fjendtlige-data.md)).

### Ugentlige tal

Foreslået under bygningen og godkendt af Nicolai 19/12-2026. Hver vurdering gemmes i `Check` med udfald, score og tegn, men intet læser tallene. En kort mail om ugen til Nicolai kan vise, hvor mange mails der kom, og hvordan de fordelte sig på de fire svar. Det er også de tal, en partner vil spørge efter. Tallene kommer kun fra det, der i forvejen gemmes ([ADR 0005](adr/0005-indsendte-mails-gemmes-ikke.md)).

### Et fast sæt opdigtede mails med facit

Foreslået under bygningen og godkendt af Nicolai 19/12-2026. Scoreren afprøves i dag mod det private testsæt med rigtige mails, som ikke ligger i repoet, så testen springes over alle andre steder. Et opdigtet sæt i `tests/fixtures` med det rigtige svar til hver mail gør, at en ændring, der gør scoreren dårligere, fejler overalt. Mailene skrives efter samme regler som eksemplerne på siden ([ADR 0012](adr/0012-eksemplerne-skriver-vi-selv.md)).

### Uden plan endnu

Billeder og skærmbilleder, flere afsendere (white-label) og et mildere afsenderværn står som åbne punkter i [decisions.md](decisions.md). De kommer på listen, når de er besluttet.
