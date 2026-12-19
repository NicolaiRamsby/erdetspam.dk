# Test mod 92 mails fra en spam-mappe

Udført 19/12-2026. Det er den test, [signaltesten](2026-12-18-signaltest.md) efterlyste: de samme regler kørt mod mails, de ikke er skrevet ud fra.

## Data

92 mails fra en spam-mappe: 15 svindelmails, 72 ufarlige (næsten alle nyhedsbreve og reklamer, to mødeindkaldelser) og 5 uopfordrede salgsmails, som hverken er svindel eller noget, modtageren har bedt om. 19 af mailene var også med i den første test. Facit er sat ved gennemlæsning.

Mailene ligger i `tests/fixtures/private/`, som ikke er i git, og køres af `tests/Feature/RealMailsTest.php`.

## Resultat før rettelserne

| Slags | Antal | Svindel | Vær forsigtig | Reklame | Ingen tegn |
|---|---|---|---|---|---|
| Svindel | 15 | 12 | 2 | 1 | 0 |
| Ufarlige | 72 | 0 | 0 | 70 | 2 |
| Uopfordret salg | 5 | 0 | 0 | 3 | 2 |

Ingen ufarlig mail blev beskyldt. Af de 8 svindelmails, reglerne ikke var skrevet ud fra, blev 5 fanget.

## De tre, der slap igennem

| Mail | Hvorfor den slap | Rettelse |
|---|---|---|
| En falsk besked om ny digital post med en knap til at logge ind med MitID. Fik "reklame". | Mærket stod kun på knappen, ikke i afsendernavnet, og ordet "Afmeld" i bunden gjorde ét svagt tegn til reklame. | Et mærkenavn på en knap tæller nu som i afsendernavnet, når knappen fører et andet sted hen end til mærket, afsenderen selv eller en udsendelsesplatform. |
| En falsk besked om en betaling til en AI-tjeneste, der ikke gik igennem. Fik "vær forsigtig". | Afsendernavnet var skrevet med kyrilliske bogstaver, der ligner de latinske, så intet mærke kunne genkendes. | Nyt tegn `lookalike_letters` (2 point): et ord, der blander latinske bogstaver med kyrilliske eller græske. |
| En falsk besked om, at et cloudlager er fyldt. Fik "vær forsigtig". | En næsten ens mail blev fanget på ordet "Advarsel" i emnet. Denne havde intet ord for pres. | "Sat på pause" tæller som pres, når mailen også truer kontoen eller beder om penge eller oplysninger. |

Efter rettelserne: 15 af 15 svindelmails fanget, 0 af 72 ufarlige beskyldt, og de 19 mails fra den første test giver samme resultat som før.

## Hvad testen ikke viser

- De tre rettelser er skrevet ud fra de mails, de er testet på. De 5 af 8 er det ærlige tal for, hvor meget reglerne fanger af nyt.
- Mailene er læst direkte i postkassen, ikke videresendt gennem et mailprogram og vores parser.
- Domænets alder var ikke med.
- Alle mails kom igen fra en spam-mappe. Ægte rykkere, fakturaer, pakkebeskeder og mails fra banker og myndigheder mangler stadig.
- En mail med kun ét svagt tegn og et "Afmeld" i bunden kaldes stadig reklame. Det er nødvendigt, fordi de fleste ægte nyhedsbreve linker til andre domæner end afsenderens, men en svindelmail uden andre tegn kan gemme sig der.
