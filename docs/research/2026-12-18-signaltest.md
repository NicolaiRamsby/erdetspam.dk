# Signaltest mod 19 rigtige mails

Udført 18/12-2026. Formålet var at se, om få simple tegn kan skelne svindel fra ufarlig mail, når man kun har det, en videresendt mail indeholder: afsendernavn, afsenderadresse, links og tekst.

## Data

19 mails fra en spam-mappe: 6 svindelmails og 13 ufarlige (nyhedsbreve fra webshops og softwarefirmaer, en lovpligtig meddelelse og en ægte mødeaflysning, der var havnet i spam). Svindelmailene udgav sig for PostNord, Skattestyrelsen (to stk.), en cloudtjeneste, et energiselskab og Zoho.

## De fire tegn

| Tegn | Vægt | Ramte svindel | Ramte ufarlige |
|---|---|---|---|
| Pres kombineret med krav om penge, oplysninger eller en trussel mod kontoen | 2 | 6 af 6 | 0 af 13 |
| Afsendernavnet er et kendt brand, men adressen tilhører en anden | 2 | 3 af 6 | 0 af 13 |
| Links fører til andre domæner end afsenderens | 1 | 6 af 6 | 1 af 13 |
| Gratis mailadresse eller rester af en skabelon | 1 | 3 af 6 | 0 af 13 |

Fra 3 point dømmes "tydelige tegn på svindel". Resultat: 6 af 6 svindelmails fanget, 13 af 13 ufarlige frikendt.

## Hvad vi lærte

- **Hastværk alene er ikke et tegn.** Reklamer bruger "sidste dag" hele tiden. Det er først, når presset følges af et krav om betaling, udbetaling eller oplysninger, at det kun rammer svindel.
- **Ét tegn må ikke dømme alene.** En ægte rykker presser også og beder om penge. Derfor giver intet enkelt tegn nok point.
- **Nyhedsbreve linker næsten aldrig til afsenderens eget domæne.** De går gennem udsendelsesplatformens sporingsdomæne (Klaviyo, beehiiv, Pipedrive m.fl.). Uden en liste over de platforme rammer link-tegnet de fleste ufarlige mails.
- **Svindlere sender gennem ægte tjenester.** Én mail havde en rigtig fakturatjenestes domæne som afsender, og to brugte Googles domæner som mellemled til det farlige link. En ægte afsenderadresse eller et kendt domæne i linket frikender altså ikke en mail.
- **Videresendelse fjerner headers.** SPF, DKIM og afsenderserver er væk, så vurderingen kan kun bygge på indholdet.

## Hvad testen ikke viser

- Reglerne er skrevet ud fra de samme 19 mails, som de er testet på. Tallet viser, at koden virker, ikke at reglerne holder på nye mails.
- Alle ufarlige mails kom fra en spam-mappe. Der var ingen ægte rykkere, fakturaer, pakkebeskeder eller mails fra banker og myndigheder, som er dem, der ligner svindel mest.
- Stavefejl er ikke med. Det kræver en ordbog eller en sprogmodel.
- Listen over brands og deres ægte domæner er ikke kontrolleret brand for brand.
- Opdelingen af domæner er forenklet og skal erstattes af Public Suffix List.
- Én svindelmail nåede kun lige grænsen på 3 point.

## Næste test

Kør de samme regler mod mails, de ikke er skrevet ud fra, og sørg for at ægte rykkere og myndighedsmails er med.
