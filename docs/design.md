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
| Mærket som ikon, og billedet der vises, når et link deles | `public/favicon.svg` og `resources/views/preview/share-image.blade.php` |

`config/design.php` er kilden til farverne, fordi svarmailen skal bruge dem inline (via `App\Design\Palette`). `tests/Unit/Design/PaletteTest.php` fejler, hvis stylesheetet og config kommer ud af trit, eller hvis et tekstpar falder under 7:1 i kontrast.

## Ikoner og delingsbillede

`public/favicon.svg` er mærket som fil. `favicon.ico` og `apple-touch-icon.png` er lavet ud fra den, og `share.png` (1200 x 630 px) er et billede af den lokale side `/preview/share-image`. Ændres mærket, farverne eller skriften, laves de tre filer om med siden kørende lokalt:

```bash
bin/brand-images.sh http://localhost:8000
```

## Svarmailen

Mailen følger samme udtryk, men med det et mailprogram kan vise:

- Ingen billeder og ingen hentet skrift. Så henter læserens mailprogram intet udefra, og mailen ser ens ud overalt. Skriften er Arial.
- Ikoner er ét tegn i en farvet cirkel: mærket er et spørgsmålstegn i grøn, trinnene er tal, og hvert svar har sit tegn (`glyph` i `config/design.php`): × for svindel, ! for vær forsigtig, i for reklame og en streg for ingen tegn på svindel.
- Svaret står som mærkat med farve, tegn og ord. Ordet er det samme som på siden, og en test fejler, hvis de to kommer ud af trit. Mærkatet fylder hele bredden og har let rundede hjørner: som pille lignede det en knap, og der sker intet, når man trykker.
- Brødtekst er 18 px, og kun svaret er større (26 px). Et mailprogram viser mailen i et smallere felt end en side, så 20 px virker råbende dér.
- Rækkefølgen er svar, trinnene, boksen til den, der allerede har gjort noget, og først derefter hvilken mail og hvorfor. Det, læseren skal gøre, står på første skærm på en telefon.
- Trinnene hedder "Det skal du gøre nu" ved svindel og vær forsigtig, og "Det kan du gøre" ved reklame og ingen tegn på svindel. En ordre dér gør læseren urolig uden grund.
- Kort: et trin er én kort sætning, en begrundelse er én sætning uden citater fra mailen, og fodnoten er én linje. Én begrundelse står som en sætning, flere som punkter.
- Boksen til den, der allerede har gjort noget, har svarets egen lyse farve (rød eller gul), aldrig grøn. Grøn læses som "alt er godt". Den nævner kodeord, kortoplysninger og MitID, og den siger "ring selv".
- Ingen links, og alt citeret fra den mistænkelige mail er gjort uklikbart, står i anførselstegn, er skåret til 80 tegn og har fået telefonnumre fjernet. Lange ord brydes, så mailen aldrig bliver bredere end skærmen.
- Først i mailen står en skjult linje med det første, læseren skal gøre. Mailprogrammet viser den ved siden af emnet i indbakken.

## Regler


- Al tekst har samme mørke farve. Ingen grå tekst, ingen kursiv, ingen hele ord med stort.
- Ny farve eller ny komponent tilføjes først i designguiden og bruges derefter.
- En fejlbesked står over feltet, ikke under, så den ses uden at rulle.
- En bekræftelse må ikke flytte indholdet. Den vises som en boble ved det, man trykkede på, og forsvinder selv.
- "Ingen tegn på svindel" er grå, ikke grøn. Grøn læses som "sikker", og det lover vi aldrig.
- Ikonerne er Tabler Icons (MIT), lagt ind i `ui/icon.blade.php`. Et ikon står aldrig uden ord.

## Sprog

Korte sætninger og hverdagsord. Sig hvad man skal gøre nu. Rolig stemme uden udråbstegn og fagord. Vi skræmmer ikke, og vi lover aldrig, at en mail er sikker. Eksempler står nederst i designguiden.

## Baggrund

Valgene bygger på NN/g's undersøgelse af ældre brugere, W3C's råd om ældre brugere, NHS' og GOV.UK's designsystemer, Det Fælles Designsystem og FTC's gennemgang af svindeladvarsler: stor tekst, høj kontrast, lys men ikke kridhvid baggrund, venstrestillet tekst og handlingsanvisende sprog frem for frygt.
