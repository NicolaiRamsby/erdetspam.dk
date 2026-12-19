# 0018: Opslag på Googles liste over usikre sider, med kilden i svaret

Dato: 19/12-2026. Besluttet af Nicolai. Bygger videre på [ADR 0003](0003-indsendt-mail-er-fjendtlige-data.md) og gør en undtagelse fra [ADR 0008](0008-svarmailens-form.md).

## Kontekst

De faste tegn ser kun på, hvad mailen selv viser, og det eneste opslag udefra var domænets alder. Et link til en svindelside på et gammelt domæne med et pænt navn gav ingen tegn. Der findes lister over sider, andre allerede har set blive brugt til svindel.

Alternativerne var Googles Safe Browsing, som er gratis uden loft og kun får en kodet stump af adressen, URLhaus, som mest dækker skadelige programmer, og ingen liste. Der er ingen offentlig dansk liste. Specen står i [specs/2026-12-19-liste-over-usikre-sider.md](../specs/2026-12-19-liste-over-usikre-sider.md).

## Beslutning

- Vi slår de hjemmesider, en mail linker til, op hos Google Web Risk. Det er det andet opslag hos en tredjepart.
- Kun hjemmesidens navn sendes. Resten af linket, afsenderen, emnet og teksten sendes aldrig. Højst fire opslag pr. mail, og ikke for de kendte udsendelsesplatforme.
- Et hit er alene nok til "Det ligner svindel". Vi spørger om sider, der narrer folk, og sider, der spreder skadelige programmer.
- Begrundelsen nævner ikke hjemmesidens navn. Under begrundelserne står én linje om, at listen kommer fra Google og ikke er fejlfri. Linjen står der kun, når tegnet har slået ud.
- Et opslag får højst 3 sekunder, og et opslag, der fejler, giver intet tegn. Svar gemmes ikke. Et dagsloft holder os under det, der er gratis.
- Opslaget er slukket, til en nøgle er lagt ind og kontakten står på "on". `/privatliv` nævner Google, når det er tændt.

## Hvorfor

- Listen siger ikke "det ligner", men "andre har set det". Det er det eneste tegn, der ikke kan skrives uden om i mailens ordlyd.
- Googles vilkår for Web Risk tillader en advarsel, når kilden fremgår, og det står tydeligt, at listen ikke er fejlfri. Uden linjen må listen ikke bruges. Derfor nævner svaret et firma ved navn og bliver to sætninger længere, selv om ADR 0008 holder navngivne tjenester ude og mailen kort.
- Safe Browsing kræver en engelsk linje med et link i advarslen og må kun bruges uden indtægt. Et link i en mail, hvis råd er "tryk ikke på links", modarbejder rådet, og kravet om ingen indtægt spærrer for, at en organisation en dag betaler for tjenesten.
- Resten af et link kan rumme borgerens mailadresse eller en personlig kode. Navnet alene siger ikke, hvem der skrev til os.
- Et svar, der venter på en liste, der er nede, er værre end et svar uden det ene tegn.

## Konsekvenser

- Står kun én underside af et ellers almindeligt websted på listen, finder vi den ikke.
- En side, der står på listen ved en fejl, giver en ægte mail det strengeste udfald. Linjen om kilden siger, at det kan ske.
- Vi er afhængige af en nøgle hos Google og af, at vilkårene bliver ved med at tillade brugen. Over 100.000 opslag om måneden koster det penge, og dagsloftet står derfor på 3.000.
- Hvad Google gemmer om et opslag, og hvor det behandles, er ikke læst. Det skal afklares, og opslaget skal ind i Deveos fortegnelse.
- Undtagelsen fra ADR 0008 gælder kun denne ene linje. Den åbner ikke for andre navne, links eller numre i svaret.
