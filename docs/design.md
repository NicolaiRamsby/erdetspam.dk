# Design

Retningen hedder "den hjælpsomme nabo": rolig, venlig og til at forstå for en læser uden it-kendskab, som måske ser dårligt. Den levende udgave med alle farver, skriftstørrelser, ikoner og komponenter står på `/preview/design` (kun lokalt). Denne fil forklarer reglerne bag.

## Den røde tråd

1. **Farve betyder svar.** Siden er grøn og rolig. Rød, gul, blå og grå bruges kun til de fire svar. Eneste undtagelse er de opdigtede eksempler på svindelmails, hvor tegnene er markeret med rød.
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
| Mærket, og billedet der vises, når et link deles | `resources/views/components/ui/logo-mark.blade.php`, `public/favicon.svg` og `resources/views/preview/share-image.blade.php` |

`config/design.php` er kilden til farverne, fordi svarmailen skal bruge dem inline (via `App\Design\Palette`). `tests/Unit/Design/PaletteTest.php` fejler, hvis stylesheetet og config kommer ud af trit, eller hvis et tekstpar falder under 7:1 i kontrast.

## Ikoner og delingsbillede

Mærket er et hvidt spørgsmålstegn i en grøn cirkel ([ADR 0015](adr/0015-maerket-er-spoergsmaalstegnet.md)). Tegnet er det fede spørgsmålstegn fra Atkinson Hyperlegible, lagt ind som en form, så det ser ens ud, hvor skriften ikke kan hentes. `ui/logo-mark` er mærket på siden, og `ui/logo` er mærket med navnet ved siden af.

`public/favicon.svg` er mærket som fil og skal være den samme tegning som `ui/logo-mark` (`tests/Feature/LogoMarkTest.php`). `favicon.ico` og `apple-touch-icon.png` er lavet ud fra den, og `share.png` (1200 x 630 px) er et billede af den lokale side `/preview/share-image`. Ændres mærket, farverne eller skriften, laves de tre filer om med siden kørende lokalt:

```bash
bin/brand-images.sh http://localhost:8000
```

## Sider med indhold

Siderne under `/svindelmails`, `/hjaelp`, `/spoergsmaal` og `/videresend` er bygget af disse komponenter. De står alle i designguiden.

| Komponent | Bruges til |
|---|---|
| `ui/nav` | Menuen med fire tekstlinks, øverst og nederst på alle sider. Forsiden har den kun nederst: den har én ting at gøre, og fire valg før overskriften tager opmærksomheden fra den. Siden, man står på, er markeret øverst. Ingen menu, der skal foldes ud: på en telefon står linkene på to linjer. |
| `ui/nav-card` | En vej videre til en anden side. Hele kortet kan trykkes. |
| `ui/mail-example` og `ui/mark` | Det opdigtede eksempel på en falsk mail i en stiplet ramme, mærket "Eksempel på en falsk mail". `ui/mark` sætter rød baggrund og et rødt tal på et tegn. Intet i eksemplet kan trykkes på ([ADR 0012](adr/0012-eksemplerne-skriver-vi-selv.md)). |
| `ui/step` med `tone="fraud"` | Forklaringen af et tegn. Tallet er rødt og er det samme som i eksemplet. Uden `tone` er trinnet grønt og betyder "det skal du gøre". |
| `ui/phone` | Et nummer, man kan trykke på, med åbningstid og link til stedet, nummeret er hentet fra. Nummeret læses fra `config/help.php` og skrives aldrig i en side ([ADR 0011](adr/0011-numre-og-hjaelp-staar-paa-siden.md)). |
| `ui/question` | Et spørgsmål med svaret synligt. Intet foldes ud. |
| `scam/page` | Skelettet for en side om én type svindelmail: eksempel, tegnene, hvad man gør, hvad afsenderen selv siger, og hvem man ringer til, hvis man har trykket. |
| `forward/page` | Skelettet for en side om at videresende i ét mailprogram: adressen, nummererede trin for hver enhed, kontroldatoen og vejen tilbage til oversigten. Et trin uden forklaring er kun en overskrift. |
| `ui/consent` og `ui/consent-choice` | Spørgsmålet "Må vi tælle dit besøg?" nederst i vinduet, og vejen tilbage til det i sidefoden. De to svar er ens hvide knapper med grøn kant, lige brede og uden grøn: det må ikke være lettere at sige ja end nej ([ADR 0021](adr/0021-besoegstal-med-google-analytics-efter-et-ja.md)). Spørgsmålet dækker ikke siden, og siden får luft nederst, så længe det vises. |

En knap med et telefonnummer er hvid med grøn kant, så reglen om højst én grøn knap pr. skærmbillede holder, også når to numre står ved siden af hinanden.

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

## Beskederne til driften

De to mails til den, der driver tjenesten, står i samme ramme som svarmailen (`resources/views/mail/layout.blade.php`): mærket, ét hvidt kort, Arial og 18 px.

- Ingen rød eller gul flade, heller ikke når noget er gået galt. De farver betyder et af de fire svar.
- I mailen med gårsdagens tal står hvert svar med den farve og det tegn, borgeren så det med. "Vi kunne ikke finde mailen" har et spørgsmålstegn i tekstens farve.
- Kommandoen, der sender de ventende svar, står i sin egen hvide boks med skrivemaskineskrift, fordi den skal skrives præcis, som den står.
- Ordene laves ét sted (`App\Mail\MissedRepliesMail` og `App\Mail\DailyChecksMail`), så mailen siger det samme som HTML og som ren tekst.

## Regler


- Al tekst har samme mørke farve. Ingen grå tekst, ingen kursiv, ingen hele ord med stort.
- Ny farve eller ny komponent tilføjes først i designguiden og bruges derefter.
- Rød markering og røde tal bruges kun i et opdigtet eksempel og i forklaringen lige under det. Aldrig til at fremhæve noget i sidens egen tekst.
- En fejlbesked står over feltet, ikke under, så den ses uden at rulle.
- En bekræftelse må ikke flytte indholdet. Den vises som en boble ved det, man trykkede på, og forsvinder selv.
- "Ingen tegn på svindel" er grå, ikke grøn. Grøn læses som "sikker", og det lover vi aldrig.
- Ikonerne er Tabler Icons (MIT), lagt ind i `ui/icon.blade.php`. Et ikon står aldrig uden ord.

## Sprog

Korte sætninger og hverdagsord. Sig hvad man skal gøre nu. Rolig stemme uden udråbstegn og fagord. Vi skræmmer ikke, og vi lover aldrig, at en mail er sikker. Eksempler står nederst i designguiden.

## Baggrund

Valgene bygger på NN/g's undersøgelse af ældre brugere, W3C's råd om ældre brugere, NHS' og GOV.UK's designsystemer, Det Fælles Designsystem og FTC's gennemgang af svindeladvarsler: stor tekst, høj kontrast, lys men ikke kridhvid baggrund, venstrestillet tekst og handlingsanvisende sprog frem for frygt.
