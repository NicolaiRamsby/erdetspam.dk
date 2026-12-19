# Beslutninger

Kun det, Nicolai har besluttet, står under "Besluttet". Alt andet står åbent, også når der er en anbefaling.

## Besluttet

| Dato | Beslutning |
|---|---|
| 18/12-2026 | Værktøjet er gratis og ikke-kommercielt. Formålet er at hjælpe folk, der ikke har en tech-kyndig at spørge. |
| 18/12-2026 | Indgangen er mail: borgeren videresender den mistænkelige mail til en adresse og får svar på mail. |
| 18/12-2026 | Tjenesten svarer borgeren direkte med en vurdering. Det er forskellen til de rådgivningssider, der findes. |
| 18/12-2026 | Bygges i Laravel. |
| 18/12-2026 | Navn og domæne er erdetspam.dk. |
| 18/12-2026 | Fire udfald i svaret: svindel, vær forsigtig, reklame, ingen tegn fundet. |
| 18/12-2026 | Faste regler vurderer først. AI bruges kun ved tvivl, via OpenAI i EU. AI er ikke med i første udgave. |
| 18/12-2026 | Indgående mail går gennem Mailgun (EU), ikke egen mailserver. |
| 18/12-2026 | Første udgave tager kun imod almindeligt videresendte mails. Ikke vedhæftede mails, ikke billeder. |
| 18/12-2026 | Det eneste opslag hos tredjepart er domænets alder via RDAP. Kun domænenavnet sendes. |
| 18/12-2026 | Adressen, folk videresender til, er `tjek@erdetspam.dk`. |
| 19/12-2026 | Hosting er en DigitalOcean-server styret med Laravel Forge. Deploy sker ved git push. |
| 19/12-2026 | Domænets navneservere ligger hos Cloudflare. |

## Valgt under bygningen

Claudes valg i første udgave. De gælder, indtil Nicolai ændrer dem.

| Valg | Hvorfor |
|---|---|
| Score 3 giver "svindel", score 2 giver "vær forsigtig". | To stærke tegn, eller et stærkt og et svagt, skal til før vi siger svindel. Ét stærkt tegn alene rammer også ægte rykkere. |
| Vi svarer kun, når SPF eller DKIM bekræfter afsenderens domæne. Ellers intet svar. | Ellers kan en forfalsket afsender få os til at sende mail til tredjemand. |
| Vi svarer aldrig automatisk mail (autosvar, lister, bounces, vores eget domæne). | Forhindrer at to autosvar sender til hinanden i ring. |
| Højst 20 svar pr. afsender pr. døgn. Derefter intet svar. | Misbrug og fejlkonfigurerede klienter. |
| Indsendte mails gemmes ikke. Jobbet i køen er krypteret, og kun udfald, score og tegn gemmes. | Mailen indeholder andres personoplysninger. |
| Svaret har ingen links, og alt citeret fra den mistænkelige mail gøres uklikbart. | Vores svar må aldrig kunne føre nogen ind på svindlerens side. |
| Ugyldig signatur fra Mailgun giver 403, ikke 406. | Mailgun prøver igen ved 403, så en forkert nøgle hos os ikke koster mails. |
| Svarmailen nævner ingen telefonnumre eller navngivne hjælpetjenester. | Numre og tilbud skal kontrolleres, før de sendes til folk i en presset situation. |
| Designet er "den hjælpsomme nabo": grønt, rundt og roligt, se [design.md](design.md). | Skal være let, forståeligt og trygt, og må ikke ligne en myndighed, som svindlere efterligner. |
| "Ingen tegn fundet" vises i grå, ikke grøn. | Grøn læses som "sikker", og det lover vi aldrig. |

## Retning, ikke besluttet

- Organisationer med mange medlemmer i målgruppen skal måske kunne tilbyde tjenesten som deres egen (white-label) oven på samme motor. Afgør, om løsningen skal bygges til flere afsendere fra start.

## Åbent

1. **Ordlyden i svarene** skal afprøves på ikke-tekniske læsere.
2. **Skal svaret henvise til konkrete hjælpetjenester** (bankens spærrenummer, politiets anmeldelse), og hvilke?
3. **Er afsenderværnet for strengt?** Borgere hos små mailudbydere uden SPF og DKIM får intet svar og ingen forklaring.
4. **AI ved tvivl:** hvornår er en mail "i tvivl", og hvad må sendes til modellen?
5. **Billeder og skærmbilleder.** Mange svindelmails er næsten kun billeder.
6. **Opbevaring og GDPR.** Hvem er dataansvarlig, hvad står der i privatlivsteksten, og hvor længe gemmer Mailgun mailen?
7. **Flere afsendere (white-label).** Se "Retning".
8. **Hosting og database.**
