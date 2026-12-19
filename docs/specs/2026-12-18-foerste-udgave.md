# Første udgave: fra videresendt mail til svar

Status: Implementeret

## Hvad den kan

1. Forsiden (`/`) forklarer tjenesten i tre trin og viser adressen, mailen skal videresendes til.
2. Mailgun modtager mailen og kalder `POST /api/mailgun/inbound`.
3. Et kø-job finder den videresendte mail i teksten, vurderer den og sender et svar til den, der videresendte.
4. Kun udfald, score og hvilke tegn der slog ud, gemmes (tabellen `checks`).

## Forløb i koden

| Trin | Klasse | Hvad der sker |
|---|---|---|
| Modtag | `MailgunInboundController` | Tjekker Mailguns signatur, afviser gentagelser, lægger et krypteret job i køen. |
| Værn | `Inbound\SenderGate` | Svarer ikke automatisk mail, og kun afsendere hvis adresse er bekræftet af SPF eller DKIM. |
| Læs | `Inbound\ForwardedMailParser` | Finder den oprindelige afsender, emne, tekst og links i den videresendte mail. |
| Vurdér | `Scoring\Scorer` + `Scoring\Signals\*` | Lægger vægten af de tegn, der slår ud, sammen til et udfald. |
| Svar | `Reply\Advice` + `Mail\ReplyMail` | Vælger tekst til udfaldet og sender svaret. |

## Udfald

| Udfald | Hvornår | Overskrift i svaret |
|---|---|---|
| `fraud` | Score 3 eller mere | Det ligner svindel |
| `caution` | Score 2, eller score 1 når mailen ikke ligner reklame | Vær forsigtig |
| `marketing` | Under 2, og mailen har afmeldingslink eller lignende | Det ligner reklame |
| `no_signs` | 0 | Ingen tegn på svindel |
| `unreadable` | Ingen videresendt mail fundet, eller den videresendte mail er vores egen svarmail | Vi kunne ikke finde mailen (med vejledning i at videresende) |

Et svar på vores egen svarmail ("SV:" eller "Re:" med vores mail citeret) får intet svar og tælles ikke.

## Tegn

| Nøgle | Vægt | Slår ud når |
|---|---|---|
| `pressure_with_demand` | 2 | Mailen presser på tid og beder samtidig om penge eller oplysninger. |
| `brand_mismatch` | 2 | Afsenderen kalder sig et kendt firma, men adressen tilhører ikke firmaet. |
| `new_domain` | 2 | Afsenderens eller et links domæne er registreret inden for 30 dage (RDAP). |
| `unrelated_links` | 1 | Links peger på domæner, der ikke har noget med afsenderen at gøre. |
| `sloppy_sender` | 1 | Mailen kommer fra en gratis mailadresse, eller teksten har rester af en skabelon. |

Et nyt tegn er en klasse, der implementerer `Scoring\Signals\Signal`, og en linje i `AppServiceProvider`.

## Svarmailen

- Skrevet til en læser uden IT-kendskab: mørk tekst på hvidt kort i 18 px, udfaldet øverst som mærkat med farve, tegn og ord (se [design.md](../design.md)), derefter nummererede trin ("Det skal du gøre nu" eller "Det kan du gøre"), så hvad man gør, hvis man allerede har givet oplysninger eller godkendt noget, og til sidst hvilken mail det handler om, og begrundelsen.
- Ingen links. Alt, der citeres fra den mistænkelige mail (emne, afsender, domæner), gøres uklikbart, før det sættes ind. Emne og afsender skæres til, og telefonnumre i dem fjernes.
- Emnet er "Vores svar:" plus vurderingen, aldrig emnet fra den mistænkelige mail. Et skjult uddrag med den første handling vises ved siden af emnet i indbakken. Mailen er stadig et svar i sine headers (`In-Reply-To` og `References`) og er mærket som automatisk svar. Begrundelsen står i [ADR 0008](../adr/0008-svarmailens-form.md).
- Lokalt kan alle fem svar ses på `/preview/mail/{fraud|caution|marketing|no_signs|unreadable}`.

## Ikke med

AI-vurdering, billeder og skærmbilleder, "videresend som vedhæftning", flere afsendere (white-label), administrationsside, privatlivstekst.

## Kendte huller

- Parseren læser de formater, Gmail, Apple Mail, Outlook (nyt, på nettet og 2019), Thunderbird og Yahoo Mail bruger, på 22 sprog. Ordene pr. sprog står i `Inbound\ForwardLabels` og følger eksemplerne i det åbne bibliotek `crisp-oss/email-forward-parser`; kommer der et nyt program eller sprog til, er det listen dér, der udvides. Outlook 2019 efterlader kun én linje om afsenderen, magen til den et svar citerer med, så den tæller kun, når emnet viser, at mailen er videresendt (VS:, FW: og lignende). Mobilapps er ikke afprøvet.
- Listen over kendte firmaer og deres domæner i `BrandMismatch` er ikke kontrolleret mod firmaernes faktiske afsenderdomæner.
- Domænealder kan ikke slås op for `.dk`, `.se` og `.de`, fordi de registre ikke tilbyder RDAP. Tegnet slår derfor aldrig ud for dem.
