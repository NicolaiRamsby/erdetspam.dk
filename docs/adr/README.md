# Beslutninger med begrundelse (ADR)

Én fil pr. beslutning, der havde et reelt alternativ: hvad vi stod med, hvad vi valgte, hvorfor, og hvad det koster os. Oversigten over alt, der er besluttet og står åbent, er [decisions.md](../decisions.md).

| Nr. | Beslutning | Status |
|---|---|---|
| [0001](0001-faste-tegn-foerst-ai-senere.md) | Faste tegn vurderer først, AI kommer senere | Gælder, kravet om EU er afløst af 0022 |
| [0002](0002-mailgun-eu-frem-for-egen-mailserver.md) | Mailgun (EU) frem for egen mailserver | Gælder |
| [0003](0003-indsendt-mail-er-fjendtlige-data.md) | En indsendt mail er fjendtlige data | Gælder |
| [0004](0004-svar-kun-til-bekraeftet-afsender.md) | Vi svarer kun en bekræftet afsender | Gælder |
| [0005](0005-indsendte-mails-gemmes-ikke.md) | Indsendte mails gemmes ikke | Gælder |
| [0006](0006-fire-udfald-og-aldrig-sikker.md) | Fire udfald, og aldrig "sikker" | Gælder |
| [0007](0007-drift-forge-cloudflare-databasekoe.md) | Drift: Forge, Cloudflare og kø i databasen | Gælder |
| [0008](0008-svarmailens-form.md) | Svarmailens form | Gælder |
| [0009](0009-dataansvar-og-retsgrundlag.md) | Dataansvar og retsgrundlag | Gælder |
| [0010](0010-ingen-cookies-paa-offentlige-sider.md) | Ingen cookies på offentlige sider | Erstattet af 0021 |
| [0011](0011-numre-og-hjaelp-staar-paa-siden.md) | Numre og hjælp står på siden, ikke i svarmailen | Gælder |
| [0012](0012-eksemplerne-skriver-vi-selv.md) | Eksemplerne på svindelmails skriver vi selv | Gælder |
| [0013](0013-vejledninger-efter-producentens-egen-hjaelp.md) | Vejledninger skrives efter producentens egen hjælp, uden skærmbilleder | Gælder |
| [0014](0014-graenser-ved-modtagelsen.md) | Grænserne står ved modtagelsen, og kun adressegrænsen giver en besked | Gælder |
| [0015](0015-maerket-er-spoergsmaalstegnet.md) | Mærket er et spørgsmålstegn i en grøn cirkel | Gælder |
| [0016](0016-sprogmodellen-kan-kun-skaerpe.md) | Sprogmodellen er et lag ovenpå, der kun kan skærpe | Gælder |
| [0017](0017-faste-saetninger-med-huller.md) | Modellen udfylder huller i faste sætninger | Gælder |
| [0018](0018-opslag-paa-googles-liste-over-usikre-sider.md) | Opslag på Googles liste over usikre sider, med kilden i svaret | Gælder |
| [0019](0019-beskeder-om-drift-som-mail.md) | Beskeder om driften kommer som mail, samlet i timen og én gang om dagen | Gælder |
| [0020](0020-kontaktmails-sendes-videre-af-appen.md) | Mails til kontaktadressen sendes videre af appen | Gælder |
| [0021](0021-besoegstal-med-google-analytics-efter-et-ja.md) | Besøg tælles med Google Analytics, og kun efter et ja | Gælder |
| [0022](0022-sprogmodellen-taendes-uden-for-eu.md) | Sprogmodellen tændes, og teksten behandles uden for EU | Gælder |

## Sådan skrives en ny

- Næste ledige nummer, filnavn `NNNN-kort-emne.md`, og en linje i tabellen ovenfor og i [decisions.md](../decisions.md).
- Afsnit: Kontekst, Beslutning, Hvorfor, Konsekvenser. Øverst dato, og om Nicolai har besluttet det, eller om det er valgt under bygningen og gælder, indtil han ændrer det.
- En beslutning rettes ikke bagud. Ændres den, skrives en ny ADR, og den gamle får status "Erstattet af NNNN".
- Repoet er offentligt: ingen nøgler, servernavne, rigtige mails eller vurderinger af partnere.
