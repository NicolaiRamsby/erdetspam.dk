# AI-vurdering af mails

Status: Implementeret

Dato: 19/12-2026. Ønsket af Nicolai: en sprogmodel skal vurdere mails sammen med de faste tegn. Model og sted er valgt: GPT-5.5 med lav ræsonnering i et nyt projekt på Deveos OpenAI-konto. Godkendt af Nicolai samme dag: bygges mod OpenAI's almindelige adresse nu, og en løsning i EU findes senere ([ADR 0016](../adr/0016-sprogmodellen-kan-kun-skaerpe.md)).

## Hvorfor

[Testen mod 92 mails](../research/2026-12-19-test-mod-spam-mappen.md) viste, at de faste tegn fangede 5 af 8 svindelmails, de ikke var skrevet ud fra. De tre, der slap igennem, lignede reklame eller havde kun ét svagt tegn. En model læser meningen i teksten og er ikke bundet til en ordliste.

## Hvad OpenAI kræver

Læst i OpenAI's egen dokumentation 19/12-2026.

| Emne | Det står der |
|---|---|
| Model | `gpt-5.5`, eneste snapshot `gpt-5.5-2026-04-23`. Ræsonnering kan sættes til `low`. Understøtter svar efter et fast skema. |
| Pris | 5 dollar pr. million tokens ind og 30 ud. Behandling i EU koster 10 % oveni. |
| EU | Regionen vælges, når projektet oprettes, og kan ikke ændres bagefter. Kontoen skal være godkendt til det: OpenAI skriver, at man skal kontakte deres salg. Kald går til `eu.api.openai.com`. |
| Hvad OpenAI gemmer | Indhold bruges ikke til træning. Som udgangspunkt gemmes en log mod misbrug i op til 30 dage. Helt uden lagring kræver en særskilt godkendelse fra OpenAI. |

**Set 19/12-2026:** Deveos konto kan kun vælge "Global" og "US", når et projekt oprettes. Europa er ikke en mulighed, før OpenAI har åbnet for det. [ADR 0001](../adr/0001-faste-tegn-foerst-ai-senere.md) siger OpenAI i EU, så det skal afgøres, hvor mails fra borgere behandles:

- Bede OpenAI om adgang til Europa. Ventetiden kendes ikke.
- Samme model hos Microsoft Azure i EU. Microsoft sælger `gpt-5.5`; hvilke europæiske regioner er ikke bekræftet.
- Behandling uden for EU, skrevet ærligt i privatlivsteksten. Det kræver en ny beslutning, der afløser ADR 0001 på det punkt.

Koden er den samme i alle tre tilfælde: adressen til modellen er en indstilling.

**Valgt 19/12-2026:** Laget er bygget mod den almindelige adresse og står slukket i drift. Hvor mails fra borgere behandles, afgøres, før det tændes.

## Forslag

### 1. De faste tegn kører altid, modellen er et lag ovenpå

En indstilling på serveren, `ERDETSPAM_AI_MODE`, med tre stillinger:

- `off`: kun faste tegn, som i dag. Standard.
- `doubt`: modellen ser de mails, de faste tegn ikke har kaldt svindel.
- `always`: modellen ser alle mails.

"Kun AI" er ikke med. De faste tegn er gratis, kan ikke overtales af teksten i en mail, og de er det, der svarer, når modellen er nede.

### 2. Modellen kan kun skærpe en vurdering

Svaret bliver den strengeste af de to vurderinger, i rækkefølgen ingen tegn, reklame, vær forsigtig, svindel. Modellen kan gøre "reklame" til "svindel", men aldrig "svindel" til "ingen tegn".

Mailen er skrevet af en, der vil snyde, og kan indeholde tekst rettet mod modellen. Kan modellen kun skærpe, er det værste, sådan en tekst kan opnå, det svar, de faste tegn havde givet alligevel.

Prisen er, at modellen ikke kan frikende en ægte rykker, som de faste tegn har kaldt "vær forsigtig".

### 3. Kun det, de faste tegn også ser, sendes

Til modellen sendes emne, afsendernavn, afsenderadresse, teksten på links med det domæne, de fører til, og de første 4.000 tegn af teksten.

Der sendes ikke: borgerens egen adresse, hele linkadresser (de kan indeholde personlige koder), vedhæftninger og borgerens egen besked over den videresendte mail. Tal, der ligner CPR-numre og kortnumre, erstattes med `[tal fjernet]`, før teksten sendes.

Tilføjet under bygningen: en linkadresse i teksten bliver til `[link til domænet]`, og i en mailadresse i emnet eller teksten bliver navnet før @ til `[adresse]`. Begge dele kan pege på borgeren, og domænet er det, der er et tegn.

Kald sendes med `store: false`.

### 4. Begrundelsen vælges fra en fast liste

Modellen svarer med et udfald og op til tre begrundelser, valgt blandt faste nøgler. Hver nøgle har én fast dansk sætning hos os, som dem de faste tegn har. Modellen skriver aldrig selv tekst til borgeren.

Fri tekst fra modellen kunne styres af mailen og ende i vores svar med et telefonnummer eller en opfordring. Det strider mod [ADR 0003](../adr/0003-indsendt-mail-er-fjendtlige-data.md) og [ADR 0008](../adr/0008-svarmailens-form.md).

Listen i første udgave:

| Nøgle | Sætning i svaret |
|---|---|
| `impersonation` | Mailen giver sig ud for at komme fra et firma eller en myndighed, men noget tyder på, at den ikke gør det. |
| `asks_credentials` | Mailen vil have dig til at logge ind eller oplyse kode, kortnummer eller MitID. |
| `asks_payment` | Mailen vil have dig til at betale for noget, du ikke har bestilt eller kender til. |
| `too_good` | Mailen lover penge, en præmie eller en gave, du ikke har bedt om. |
| `threat` | Mailen truer med, at noget bliver lukket, slettet eller dyrere, hvis du ikke gør noget nu. |
| `odd_request` | Mailen beder om noget usædvanligt, for eksempel gavekort, hemmeligholdelse eller at du skifter til en anden måde at skrive på. |
| `mismatch` | Det, mailen siger, passer ikke med, hvem den kommer fra, eller hvor dens links fører hen. |

Tilføjet 19/12-2026 efter afprøvningen, valgt af Nicolai ([ADR 0017](../adr/0017-faste-saetninger-med-huller.md)): til hver begrundelse kan modellen vælge én detalje fra en fast liste, og detaljen har sin egen faste sætning. Så siger svaret, hvad netop denne mail gør, og hvert ord er stadig vores.

| Begrundelse | Detaljer modellen kan vælge | Eksempel på sætning |
|---|---|---|
| `impersonation` | Mærkerne fra det faste tegn om afsendernavn, samt Digital Post, borger.dk, Politiet, GLS, DAO, Bring og Spotify | Mailen giver sig ud for at komme fra PostNord, men noget tyder på, at den ikke gør det. |
| `asks_credentials` | adgangskode, kortnummer, MitID, CPR-nummer, tilsendt kode, login gennem et link | Mailen vil have dig til at oplyse dit kortnummer. |
| `asks_payment` | gebyr for en pakke, ukendt regning, abonnement, bøde/afgift/told, betaling før udbetaling, penge for en anden | Mailen beder dig lægge penge ud eller overføre penge for en anden. |
| `too_good` | præmie, penge tilbage, arv eller stor sum, gave eller gavekort, fortjeneste på investering | Mailen lover dig penge tilbage, du ikke har bedt om. |
| `threat` | konto lukkes, data slettes, gebyr eller inkasso, pakke sendes tilbage, politi eller retssag, afsløring | Mailen truer med, at en pakke bliver sendt tilbage, hvis du ikke gør noget nu. |
| `odd_request` | gavekort, hemmeligholdelse, anden kanal, adgang til computeren, ring til et nummer | Mailen beder dig købe gavekort og sende koderne. |
| `mismatch` | ingen | |

Passer ingen detalje, svarer modellen `none`, og begrundelsen får sin generelle sætning fra tabellen ovenfor. En detalje, der ikke står på listen, gør hele svaret ubrugeligt, som en ukendt begrundelse gør. Alle sætninger står i `App\Scoring\Ai\AiReason::details()`. I `checks` gemmes stadig kun begrundelsernes nøgler.

Fem opdigtede mails mod den rigtige model 19/12-2026 gav de rigtige detaljer i alle fem (pakkegebyr fra PostNord, penge for en anden i hemmelighed, kortnummer til MitID, gavekort, og ingen begrundelse for et nyhedsbrev). Detaljerne gør hvert kald omkring 150 tokens større.

Har de faste tegn og modellen begrundelser, der siger det samme, vises kun de faste tegns. Svaret viser højst fire begrundelser i alt, så mailen ikke bliver længere end i dag.

### 5. Når modellen svigter, svarer de faste tegn

Kaldet får 20 sekunder og ét nyt forsøg. Er modellen nede, for langsom, afviser den, eller passer svaret ikke til skemaet, sendes det svar, de faste tegn giver alene. Borgeren mærker ingen forskel. Loggen får en linje om årsagen, uden indhold fra mailen.

### 6. Pris og loft

Skøn: en mail fylder omkring 3.000 tokens ind og 600 ud, altså cirka 25 øre pr. mail i EU. Målt 19/12-2026 mod den almindelige adresse: 111 mails brugte 113.348 tokens ind og 2.976 ud, i alt 0,66 dollar, altså 0,6 cent pr. mail. Skønnet var for højt, fordi modellen med lav ræsonnering næsten ingen tokens bruger på at tænke.

- Egen grænse: højst 300 kald til modellen pr. døgn (`ERDETSPAM_AI_DAILY_LIMIT`). Over den svarer de faste tegn alene.
- Et månedligt budget sættes på projektet hos OpenAI som det yderste værn.

### 7. Hvad der gemmes

Som i dag kun udfald, score og nøgler, nu også modellens udfald og nøgler og om modellen blev spurgt. Ingen tekst.

### 8. Privatlivsteksten

`/privatliv` får OpenAI som modtager: hvad der sendes, hvor det behandles, at det ikke bruges til træning, og hvor længe OpenAI gemmer det. Deveo ApS skal have en databehandleraftale med OpenAI. Teksten rettes i samme udgave, som modellen slås til. Så længe modellen er slukket i drift, sendes intet, og siden står, som den gør.

### 9. Afprøvning

- Pest-test med opdigtede mails og et efterlignet svar fra OpenAI: skærpelse, fejl, forkert skema, loft, og at en mail, der beder modellen om at frikende den, ikke kan.
- De to private testsæt køres mod den rigtige model med `php artisan erdetspam:ai-trial`, som kun virker lokalt med en nøgle: mindst samme resultat som de faste tegn alene, og ingen ægte mail beskyldt. Det sender mails fra Nicolais egen spam-mappe til OpenAI.
- Kørt 19/12-2026 mod de 111 mails: modellen svarede på alle, kaldte alene alle 21 svindelmails svindel og beskyldte ingen af de 85 ægte. Sammen med de faste tegn er resultatet det samme som de faste tegn alene. Ét uopfordret salgsbrev gik fra reklame til vær forsigtig. De faste tegn fanger i forvejen alle 21, så kørslen viser, at modellen ikke gør skade, ikke hvad den fanger af nyt.
- Modellen slås først til i drift, når tallene er set.

## Teknik

- `App\Scoring\Ai\AiAssessor` (interface) med `OpenAiAssessor` og en `NullAiAssessor` til `off`. Laravels HTTP-klient mod Responses API, ingen ny pakke.
- Model `gpt-5.5-2026-04-23`, `reasoning: {effort: "low"}`, svar efter skema med `strict: true`, `store: false`.
- Instruksen er fast og ligger i koden. Mailen sendes som JSON i en besked for sig og omtales i instruksen som data, der ikke skal adlydes.
- `App\Scoring\Combiner` gør to vurderinger til én (forslag 2).
- `App\Scoring\Ai\MailBrief` er det eneste sted, der afgør, hvad der sendes (forslag 3), og `App\Scoring\Ai\AiReason` har de faste begrundelser (forslag 4).
- `App\Scoring\Ai\SecondOpinion` afgør, om modellen spørges: stillingen og dagens loft (`AiBudget`).
- `checks` har fået `ai_asked`, `ai_outcome` og `ai_signals`. `score` og `signals` er stadig de faste tegns, og `outcome` er det svar, borgeren fik.
- Den lokale testside `/preview/test` viser, hvad modellen svarede.
- Nøgle og indstillinger i `config/erdetspam.php` og `.env`: `OPENAI_API_KEY`, `OPENAI_BASE_URL`, `ERDETSPAM_AI_MODE`, `ERDETSPAM_AI_DAILY_LIMIT`. Nøglen lægger Nicolai selv ind i Forge. Testene sætter stillingen til `off` og nøglen til tom, så de aldrig kalder modellen.

## Ikke med

- Billeder og skærmbilleder.
- En side, hvor kontakten kan trykkes på. Indstillingen ændres i Forge.
- At modellen frikender mails.
