# Indholdssider: hjælp, spørgsmål og svindelmails

Status: Implementeret

Dato: 19/12-2026. Dækker tre opgaver fra [arbejdslisten](../arbejdsliste.md): sider om de mest almindelige svindelmails, ofte stillede spørgsmål og links til andre steder med hjælp. Kilderne står i [researchen](../research/2026-12-19-svindeltyper-og-hjaelp.md).

## Hvorfor

Siden har i dag en forside og en privatlivstekst. Den, der søger på "falsk mail fra PostNord" eller "klikket på link i mail hvad gør jeg", finder os ikke, og den, der har fået vores svar og allerede har klikket, får kun rådet "ring selv til din bank". De nye sider skal gøre to ting: give den bekymrede læser det næste skridt med et nummer, der er kontrolleret, og give Google sider, der svarer på det, folk faktisk søger på.

## Beslutninger

1. **Tre nye områder** med disse adresser:
   - `/hjaelp`: "Har du klikket eller givet oplysninger?" med numre og links.
   - `/spoergsmaal`: spørgsmål og svar om tjenesten.
   - `/svindelmails`: oversigt, og én side pr. type under `/svindelmails/<type>`.
2. **Seks typer i første omgang:** pakke, Skattestyrelsen, MitID, regning og abonnement, bank og betalingskort, afpresning. De fem første er dem, der oftest står i advarslerne, og dem vores egen signaltest ramte. Afpresningsmailen er med, fordi den skræmmer mest, og svaret er enkelt: betal ikke, slet den.
3. **Eksemplerne skriver vi selv.** Ingen rigtige mails, ingen logoer og intet, der kan trykkes på. Adresser i eksemplerne ender på `.example`, som ingen kan registrere. Navnene PostNord, Skattestyrelsen og MitID står i teksten, fordi det er dem, folk søger på.
4. **Numre og links til hjælp står på siden, ikke i svarmailen.** Svarmailen ændres ikke ([ADR 0008](../adr/0008-svarmailens-form.md)). Det lukker åbent punkt 2 i [decisions.md](../decisions.md). Hvert nummer står ét sted i koden sammen med kilden og datoen for seneste kontrol, og siden viser datoen. Kontrollen gentages hver tredje måned og får en fast plads i arbejdslisten.
5. **En menu under logoet på alle sider:** fire tekstlinks, "Tjek en mail", "Svindelmails", "Har du klikket?" og "Spørgsmål". Ingen ikon-menu, der skal foldes ud. På en telefon står linkene på to linjer. Sidefoden får de samme links. Rettet af Nicolai 19/12-2026 efter en gennemgang af de færdige sider: forsiden har ingen menu øverst, kun i sidefoden.

## Regler for teksten

- Alt skrives for en læser uden fagord, som resten af siden.
- Vi skriver aldrig, at en mail er ægte, fordi et tegn mangler. En rigtig afsenderadresse kan være forfalsket.
- Det, vi skriver om, hvad en afsender aldrig gør, står kun, hvis afsenderen selv skriver det, og siden linker til stedet. PostNord sender selv sms med betalingslink ved importmoms, så vi skriver ikke, at PostNord aldrig beder om betaling.
- Vi skriver ikke, hvad tjenesten ikke kan. Spørgsmålet om sms'er er derfor ikke med blandt spørgsmålene.
- Ingen tal og statistik på siderne. De står i researchen.
- Et telefonnummer kan trykkes på en telefon, og ved siden af står et link til organisationens egen side, så læseren kan se, at nummeret er rigtigt.
- Kun oplysninger, der er mærket "Ja" i researchen, må stå på en side. Resten læses på kilden først.

## Siden `/hjaelp`

Titel: "Har du klikket på et link eller givet oplysninger?"

Indledning: "Tag det roligt. Det sker for mange, og der er hjælp at få. Find det, der passer på dig."

| Overskrift | Tekst |
|---|---|
| Du har kun trykket på et link | Har du ikke skrevet noget på siden, er der som regel ikke sket noget. Luk siden, og slet mailen. |
| Du har skrevet dine kortoplysninger | Ring til din bank med det samme, eller spær kortet i bankens app. Du kan også spærre kortet på telefon hele døgnet. Dankort og Visa/Dankort: 44 89 29 29. Mastercard og Visa: 44 89 27 50. Hold øje med din konto de næste dage. |
| Du har godkendt noget med MitID eller givet dine koder | Ring til MitID Support på 33 98 00 10. Der er åbent hverdage 8 til 20 og weekender og helligdage 10 til 16. Uden for åbningstiden: ring 33 37 00 37, så bliver dit MitID spærret. Ring også til din bank. |
| Du har overført penge | Ring til din bank med det samme. Banken kan undersøge, om overførslen kan stoppes. Anmeld det bagefter til politiet på politi.dk, eller ring 114. |
| Er du i tvivl om, hvad du skal gøre? | Ring til Cyberhotline for digital sikkerhed på 33 37 00 37. De rådgiver om svindel på nettet. Åbent hverdage 8 til 20 og weekender og helligdage 10 til 16. |

Derefter et afsnit "Mere hjælp":

- Offerrådgivningen, 116 006: "Har du brug for at tale med nogen? Åbent døgnet rundt, gratis og anonymt."
- Ældre Sagens frivillige: "Hjælp til computer og telefon der, hvor du bor. Det er gratis, og du behøver ikke være medlem."
- Appen Mit digitale selvforsvar: "Giver besked, når der er ny svindel i omløb."

Nederst: "Ring altid selv op. Brug aldrig et nummer fra en mail, du er i tvivl om." og "Numrene er kontrolleret den 19. december 2026."

## Siden `/spoergsmaal`

Alle spørgsmål står som almindelige overskrifter med svaret synligt under. Intet skal foldes ud.

| Spørgsmål | Svar |
|---|---|
| Hvad koster det? | Ingenting. Tjenesten er gratis og uden reklamer. |
| Hvem står bag? | Deveo ApS, et lille dansk softwarefirma. Læs mere under "Sådan passer vi på din mail". |
| Hvad sker der med min mail? | Et program læser teksten, og du får svar. Bagefter sletter vi mailen. Link til `/privatliv`. |
| Hvordan videresender jeg en mail? | Åbn mailen, tryk på "Videresend", skriv tjek@erdetspam.dk som modtager, og tryk "Send". |
| Hvor hurtigt får jeg svar? | Som regel inden for få minutter. |
| Jeg har ikke fået svar. Hvad gør jeg? | Kig i mappen med uønsket post. Er svaret ikke kommet efter en time, så send mailen igen. Hjælper det ikke, så skriv til kontakt@erdetspam.dk. |
| Kan jeg stole på svaret? | Svaret er en vurdering ud fra de tegn, vi kender. Er du stadig i tvivl, så kontakt afsenderen selv på et nummer, du selv finder. |
| Svaret siger "ingen tegn på svindel". Er mailen så sikker? | Nej. Det betyder, at vi ikke fandt noget. Beder mailen om penge, koder eller oplysninger, så spørg afsenderen selv først. |
| Hvad er forskellen på spam og svindel? | Spam er reklame, du ikke har bedt om. Den er irriterende, men ufarlig. Svindel vil have dine penge eller dine oplysninger. |
| Skal jeg anmelde en svindelmail? | Har du ikke trykket på noget, er det nok at slette den. Har du mistet penge, så se "Har du klikket?". |
| Jeg har allerede klikket. Hvad gør jeg? | Link til `/hjaelp`. |

## Siderne under `/svindelmails`

Oversigten har én linje og ét link pr. type. Hver typeside har samme opbygning:

1. Overskrift og én sætning om, hvad mailen påstår.
2. Et opdigtet eksempel med afsender, emne og tekst, hvor tegnene er markeret med tal.
3. "Sådan kender du den": tre til fire tegn.
4. "Sådan gør du": tryk ikke på linket, videresend mailen til os, og slå sagen op selv hos afsenderen.
5. "Det siger de selv": hvad den ægte afsender skriver, med link til deres side.
6. "Har du allerede trykket?" med link til `/hjaelp`.

| Adresse | Overskrift | Det vigtigste indhold |
|---|---|---|
| `/svindelmails/pakke` | Falsk mail om en pakke | PostNord og andre pakkefirmaer. Pakken er sat i bero, eller du skal betale et lille beløb. PostNords tre ægte afsenderadresser. |
| `/svindelmails/skat` | Falsk mail fra Skattestyrelsen | Du får penge tilbage, med et beløb og en frist. Skattestyrelsen skriver aldrig beløb i mails og beder ikke om kortoplysninger. Pengene kommer selv på din NemKonto. |
| `/svindelmails/mitid` | Falsk mail om MitID | Dit MitID skal fornyes eller bliver spærret. Ingen beder om dit bruger-ID eller dine koder. |
| `/svindelmails/regning` | Falsk mail om en regning eller et abonnement | Betalingen fejlede, opdatér dit kort. Streaming, el, telefon. Log selv ind hos firmaet, og se efter dér. |
| `/svindelmails/bank` | Falsk mail fra banken eller om dit betalingskort | Bekræft dine oplysninger, eller du får penge retur. Ring selv til banken på nummeret bag på kortet. |
| `/svindelmails/afpresning` | Mail, der truer med at dele billeder af dig | Afsenderen påstår at have optagelser og kræver betaling. Betal ikke, svar ikke, slet mailen. |

Eksempel på teksten, her for pakkesiden:

> Fra: PostNord Levering (besked@pakke-levering.example)
> Emne: Din pakke kunne ikke leveres
>
> Kære kunde. Din pakke er sat i bero, fordi der mangler et husnummer. Bekræft din adresse, og betal 19 kr. inden 24 timer. Ellers sendes pakken retur.

Tegnene: adressen efter @ er ikke PostNords, du skal skynde dig, og beløbet er lille, så du taster dit kort uden at tænke over det. Under eksemplet: "PostNords mails om pakker kommer fra postnord.dk, postdanmark.dk eller postnord.com. Står der noget andet, er mailen falsk. Står der det rigtige, kan den stadig være falsk."

Teksten til de fem andre sider er skrevet efter samme mønster.

## Det, der skal bygges

1. Menuen og sidefoden i `layout`, først i designguiden.
2. En ny komponent til det opdigtede eksempel og en til et telefonnummer med kilde. Begge først i designguiden. Eksemplet indeholder aldrig et link.
3. Numre, åbningstider, kilder og kontroldato i `config/help.php`. Siden og testen læser derfra.
4. Ni ruter med hver sit navn, skrevet ind i `config/seo.php`, så de kommer i sitemappet. Hver side får egen titel og beskrivelse.
5. Forsiden får et afsnit med links til de tre områder.
6. Tests: hver side svarer og sætter ingen cookies, hver side står i sitemappet, eksemplerne har ingen links, og numrene på `/hjaelp` er dem fra `config/help.php`.
7. Ingen strukturerede data nu. Googles særlige visning af spørgsmål og svar er, så vidt vi ved, forbeholdt myndigheder og sundhedssider. Det er ikke kontrolleret i dag.

Beslutning 4 står som [ADR 0011](../adr/0011-numre-og-hjaelp-staar-paa-siden.md) og beslutning 3 som [ADR 0012](../adr/0012-eksemplerne-skriver-vi-selv.md).

## Valgt under bygningen

- Tegnene i eksemplet er markeret med rød og et tal, og de samme røde tal står ved forklaringen under eksemplet. Trinnene under "Sådan gør du" er grønne som på forsiden.
- Spærring af MitID uden for åbningstiden står som sit eget nummer i `config/help.php`, fordi det er et andet nummer end MitID Support.
- Siden om afpresningsmails har egne trin: betal ikke, svar ikke, slet mailen. Den beder ikke læseren videresende mailen til os.
- Siderne om regning og bank henviser til myndighedernes side sikkerdigital.dk, fordi der ikke er én afsender, der kan citeres.
- Det, researchen kun har fra en søgning, står ikke på nogen side: ingen tal, ingen "mest almindelige", og intet om GLS, DHL, Nets, Netflix eller e-Boks.
- Forsiden fik først et afsnit med links til de tre områder. Det er taget ud igen sammen med menuen øverst: de samme tre links stod tre gange, og menuen skubbede adressen ned på en telefon. Under adressen står nu én linje til den, der allerede har trykket på et link.

## Ikke afklaret

- Hvor mange der søger på de enkelte emner. Search Console viser det, når siderne har ligget der nogle uger.
- `kontakt@erdetspam.dk` skal have sin rute i Mailgun, før svaret "skriv til kontakt@erdetspam.dk" holder.
- Om man kan spærre hele sit MitID selv uden at ringe. Siden sender derfor folk til telefonen.
- Fra 2027 drives Mit digitale selvforsvar af Styrelsen for Samfundssikkerhed. Linket skal kontrolleres igen efter nytår.

## Uden for specen

Vejledninger pr. mailprogram, besøgstal, links fra andre sider, flere svindeltyper (sundhedskort, falsk mail fra politiet, bøder) og ændringer i svarmailen.
