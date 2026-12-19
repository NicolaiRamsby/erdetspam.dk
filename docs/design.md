# Design

Retningen hedder "den hjælpsomme nabo": rolig, venlig og til at forstå for en læser uden it-kendskab, som måske ser dårligt. Den levende udgave med alle farver, skriftstørrelser, ikoner og komponenter står på `/preview/design` (kun lokalt). Denne fil forklarer reglerne bag.

## Den røde tråd

1. **Farve betyder svar.** Siden er grøn og rolig. Rød, gul, blå og grå bruges kun til de fire svar.
2. **Aldrig farve alene.** Et svar består altid af farve, ikon og ord.
3. **Én ting ad gangen.** Hvert skærmbillede har én handling og højst én grøn knap.
4. **Stort, rundt og med luft.** Mindste tekst er 18 px, brødtekst 20 px, knapper mindst 56 px høje, og teksten står til venstre.

## Hvor tingene ligger

| Hvad | Hvor |
|---|---|
| Farver som hex, svarenes ikon og ord | `config/design.php` |
| Farver, skriftroller og runding som CSS | `resources/css/app.css` (`@theme`) |
| Komponenter | `resources/views/components/ui/` |
| Designguidens egne hjælpere | `resources/views/components/guide/` og `resources/views/preview/design/` |

`config/design.php` er kilden til farverne, fordi svarmailen skal bruge dem inline (via `App\Design\Palette`). `tests/Unit/Design/PaletteTest.php` fejler, hvis stylesheetet og config kommer ud af trit, eller hvis et tekstpar falder under 7:1 i kontrast.

## Svarmailen

Mailen følger samme udtryk, men med det et mailprogram kan vise:

- Ingen billeder og ingen hentet skrift. Så henter læserens mailprogram intet udefra, og mailen ser ens ud overalt. Skriften er Arial.
- Ikoner er ét tegn i en farvet cirkel: mærket er et spørgsmålstegn i grøn, trinnene er tal, og hvert svar har sit tegn (`glyph` i `config/design.php`): × for svindel, ! for vær forsigtig, i for reklame og en streg for ingen tegn fundet.
- Svaret står som mærkat med farve, tegn og ord. Ordet er det samme som på siden, og en test fejler, hvis de to kommer ud af trit.
- Brødtekst er 18 px, og kun svaret er større (26 px). Et mailprogram viser mailen i et smallere felt end en side, så 20 px virker råbende dér.
- Rækkefølgen er svar, "Det skal du gøre nu", "har du allerede klikket", og først derefter hvilken mail og hvorfor. Det, læseren skal gøre, står på første skærm på en telefon.
- Kort: et trin er én kort sætning, en begrundelse er én sætning uden citater fra mailen, og fodnoten er én linje. Én begrundelse står som en sætning, flere som punkter.
- Boksen "har du allerede klikket" har svarets egen lyse farve (rød eller gul), aldrig grøn. Grøn læses som "alt er godt".
- Ingen links, og alt citeret fra den mistænkelige mail er gjort uklikbart.

## Regler


- Al tekst har samme mørke farve. Ingen grå tekst, ingen kursiv, ingen hele ord med stort.
- Ny farve eller ny komponent tilføjes først i designguiden og bruges derefter.
- En fejlbesked står over feltet, ikke under, så den ses uden at rulle.
- En bekræftelse må ikke flytte indholdet. Den vises som en boble ved det, man trykkede på, og forsvinder selv.
- "Ingen tegn fundet" er grå, ikke grøn. Grøn læses som "sikker", og det lover vi aldrig.
- Ikonerne er Tabler Icons (MIT), lagt ind i `ui/icon.blade.php`. Et ikon står aldrig uden ord.

## Sprog

Korte sætninger og hverdagsord. Sig hvad man skal gøre nu. Rolig stemme uden udråbstegn og fagord. Vi skræmmer ikke, og vi lover aldrig, at en mail er sikker. Eksempler står nederst i designguiden.

## Baggrund

Valgene bygger på NN/g's undersøgelse af ældre brugere, W3C's råd om ældre brugere, NHS' og GOV.UK's designsystemer, Det Fælles Designsystem og FTC's gennemgang af svindeladvarsler: stor tekst, høj kontrast, lys men ikke kridhvid baggrund, venstrestillet tekst og handlingsanvisende sprog frem for frygt.
