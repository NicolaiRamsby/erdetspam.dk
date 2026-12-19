# 0017: Modellen udfylder huller i faste sætninger

Dato: 19/12-2026. Besluttet af Nicolai. Bygger videre på [ADR 0016](0016-sprogmodellen-kan-kun-skaerpe.md).

## Kontekst

Efter ADR 0016 vælger modellen begrundelser fra en liste på syv, og hver har én generel sætning: "Mailen giver sig ud for at komme fra et firma eller en myndighed". En sprogmodel kan forklare mere konkret end det, og en konkret forklaring er lettere at forstå for en læser uden it-kendskab.

Alternativerne var at lade modellen skrive en til to sætninger selv, med tal, links og adresser fjernet og en længdegrænse, og at blive ved de syv generelle sætninger.

## Beslutning

- Til hver begrundelse kan modellen vælge én detalje fra en fast liste: hvem mailen giver sig ud for, hvad den beder om, hvad den lover, og hvad den truer med.
- Hver detalje har en fast dansk sætning hos os. Passer ingen detalje, bruges begrundelsens generelle sætning.
- Modellen skriver stadig aldrig tekst til borgeren. En detalje uden for listen gør hele svaret ubrugeligt.

## Hvorfor

- Svaret kan sige "giver sig ud for at komme fra PostNord" og "vil have dig til at oplyse dit kortnummer", og en mail kan stadig ikke få sine egne ord, et telefonnummer eller en beroligende sætning ind i det.
- Fri tekst med værn fjerner tal og links, men ikke en vildledende sætning. Det værste, en mail kan opnå her, er en forkert detalje fra vores egen liste.

## Konsekvenser

- En ny slags svindel får den generelle sætning, indtil detaljen er skrevet ind i koden.
- Listen over navne, modellen kan pege på, skal holdes ved lige. Den er større end listen hos det faste tegn, fordi modellen ikke behøver at kende afsenderens rigtige domæner.
- Hver detalje er en sætning, der skal være rigtig og let at læse. Listen holdes kort.
