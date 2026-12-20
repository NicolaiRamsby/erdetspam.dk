# 0022: Sprogmodellen tændes, og teksten behandles uden for EU

Dato: 20/12-2026. Besluttet af Nicolai. Spec: [2026-12-20-besoegstal-og-sprogmodel.md](../specs/2026-12-20-besoegstal-og-sprogmodel.md). Bygger videre på [ADR 0016](0016-sprogmodellen-kan-kun-skaerpe.md) og afløser kravet om EU i [ADR 0001](0001-faste-tegn-foerst-ai-senere.md).

## Kontekst

Laget med sprogmodellen er bygget og afprøvet mod de private testsæt, men har stået slukket. ADR 0001 sagde OpenAI i EU. Deveos konto hos OpenAI kan kun vælge "Global" og "US", og `/privatliv` lovede, at mailen kun gik til de firmaer, der stod der.

Alternativerne var at vente, til OpenAI åbner for Europa på kontoen, at bruge samme model hos Microsoft Azure i EU, og at tænde nu mod den almindelige adresse og skrive det ærligt.

## Beslutning

- Modellen tændes i drift i stillingen `doubt`: den spørges kun om mails, de faste tegn ikke selv har kaldt svindel.
- Den kører mod OpenAI's almindelige adresse. Teksten kan derfor blive behandlet uden for EU, blandt andet i USA.
- `/privatliv` nævner OpenAI under "Hvem hjælper os?": hvornår modellen læser en mail, hvad den får og ikke får, hvor længe OpenAI kan gemme det, og at det sker uden for EU. Linjen vises kun, mens modellen er tændt.
- Koden med den nye tekst deployes, før modellen tændes.
- En løsning i EU findes senere. Adressen til modellen er en indstilling, så koden er den samme.

## Hvorfor

- Modellen alene kaldte alle 21 svindelmails i de private testsæt svindel og beskyldte ingen af de 85 ægte. De faste tegn fangede 5 af 8 af dem, de ikke var skrevet ud fra. Mens modellen er slukket, slipper flere svindelmails igennem som "ingen tegn".
- Det, modellen får, er skåret ned: emne, afsenderens navn og adresse, linkenes tekst og hjemmesidens navn og de første 4.000 tegn. Borgerens egen adresse og besked sendes ikke, og tal, der ligner CPR- og kortnumre, fjernes først ([ADR 0016](0016-sprogmodellen-kan-kun-skaerpe.md)).
- OpenAI bruger ikke tekst fra API'et til træning og gemmer den i op til 30 dage for at opdage misbrug. Aftalen indgås med OpenAI's irske selskab.
- I stillingen `doubt` ser modellen ikke de mails, de faste tegn selv afgør, så færre mails forlader serveren, og regningen bliver mindre.

## Konsekvenser

- Tekst fra borgernes mails forlader EU. Det er det, ADR 0001 ville undgå, og det står åbent i [decisions.md](../decisions.md), til en løsning i EU er fundet.
- Står borgerens navn eller andre oplysninger i selve mailens tekst, kan de komme med. `/privatliv` siger det.
- Deveo ApS skal have en databehandleraftale med OpenAI, og behandlingen skal ind i fortegnelsen. Et månedligt budget hos OpenAI er det yderste værn ud over vores egne 300 kald pr. døgn.
- Slukkes modellen igen, forsvinder linjen fra `/privatliv` af sig selv.
- `tests/Feature/PrivacyPageTest.php` fejler, hvis siden nævner OpenAI, mens modellen er slukket, eller tier om den, mens den er tændt.
