# 0016: Sprogmodellen er et lag ovenpå, der kun kan skærpe

Dato: 19/12-2026. Besluttet af Nicolai med specen [2026-12-19-ai-vurdering.md](../specs/2026-12-19-ai-vurdering.md). Bygger videre på [ADR 0001](0001-faste-tegn-foerst-ai-senere.md).

## Kontekst

De faste tegn fangede 5 af 8 svindelmails, de ikke var skrevet ud fra ([testen mod 92 mails](../research/2026-12-19-test-mod-spam-mappen.md)). En sprogmodel læser meningen i teksten og er ikke bundet til en ordliste. Men mailen er skrevet af en, der vil snyde, den kan indeholde tekst rettet mod modellen, og den indeholder andres personoplysninger.

Alternativerne var at lade modellen vurdere alene, at lade den rette de faste tegn i begge retninger, og at lade den skrive begrundelsen til borgeren selv.

ADR 0001 sagde OpenAI i EU. Da projektet skulle oprettes 19/12-2026, kunne Deveos konto kun vælge "Global" og "US".

## Beslutning

- De faste tegn kører altid. Modellen er et lag ovenpå, styret af `ERDETSPAM_AI_MODE`: `off` (standard), `doubt` (kun mails, de faste tegn ikke har kaldt svindel) og `always`.
- Modellen kan kun skærpe. Svaret er det strengeste af de to, i rækkefølgen ingen tegn, reklame, vær forsigtig, svindel.
- Modellen vælger et udfald og op til tre begrundelser fra en fast liste. Sætningerne er vores. Modellen skriver aldrig tekst til borgeren, og et svar, der ikke passer til skemaet, bruges ikke.
- Til modellen sendes kun emne, afsendernavn, afsenderadresse, linktekster med domæne og de første 4.000 tegn af teksten. Borgerens adresse og besked, hele linkadresser og tal, der ligner CPR- og kortnumre, sendes ikke.
- Svigter modellen, eller er dagens loft nået, svarer de faste tegn alene.
- Laget er bygget mod OpenAI's almindelige adresse og står slukket i drift. En løsning i EU findes senere. Adressen til modellen er en indstilling.

## Hvorfor

- Kan modellen kun skærpe, er det værste, en tekst rettet mod modellen kan opnå, det svar, de faste tegn havde givet alligevel.
- Fri tekst fra modellen kunne styres af mailen og ende i vores svar med et telefonnummer eller en opfordring. Det strider mod [ADR 0003](0003-indsendt-mail-er-fjendtlige-data.md) og [ADR 0008](0008-svarmailens-form.md).
- De faste tegn er gratis og er det, der svarer, når modellen er nede. Derfor er "kun AI" ikke en stilling.
- At bygge mod den almindelige adresse nu betyder, at laget kan afprøves mod de private testsæt, mens spørgsmålet om EU afklares. Koden er den samme, når adressen skiftes.

## Konsekvenser

- Modellen kan ikke frikende en ægte rykker, som de faste tegn har kaldt "vær forsigtig".
- En ny slags svindel kan kun begrundes med en sætning fra listen. Passer ingen, skal listen udvides i koden.
- Hver mail, modellen ser, koster penge. Loftet er 300 kald pr. døgn, og et månedligt budget hos OpenAI er det yderste værn.
- Før laget tændes i drift, skal det være afgjort, hvor mails fra borgere behandles, `/privatliv` skal nævne modtageren, og Deveo ApS skal have en databehandleraftale med den. Tændes det mod den almindelige adresse, behandles mails uden for EU, og det afløser ADR 0001 på det punkt.
- Tallene fra de private testsæt mod den rigtige model skal være set først.
