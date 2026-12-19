# 0014: Grænserne står ved modtagelsen, og kun adressegrænsen giver en besked

Dato: 19/12-2026. Besluttet af Nicolai med specen [2026-12-19-vaern-mod-oversvoemmelse.md](../specs/2026-12-19-vaern-mod-oversvoemmelse.md).

## Kontekst

Hver mail, vi svarer på, koster et svar hos Mailgun og en plads i køen. Der var én grænse, 20 mails pr. afsenderadresse pr. døgn ([ADR 0004](0004-svar-kun-til-bekraeftet-afsender.md)), og den gjaldt først inde i jobbet. Hver mail blev altså taget imod, krypteret og lagt i køen, før vi opdagede, at vi ikke ville svare på den. Der var ingen grænse for et domæne med mange adresser og ingen for tjenesten som helhed, og den, der ramte sin grænse, fik intet at vide.

Alternativerne var at lade grænserne blive i jobbet, at lægge dem i Cloudflare eller hos Mailgun, at give de store mailudbydere deres egen høje grænse, og at svare med en besked ved hver grænse.

## Beslutning

- Afsenderværnet og alle grænser står i `MailgunInboundController`, før mailen lægges i køen. En mail, vi ikke vil svare på, bliver aldrig lagt i køen og aldrig gemt. Mailgun får 200 hver gang, så den ikke bliver sendt igen.
- Tre grænser, kontrolleret i denne rækkefølge: 20 pr. adresse pr. døgn, 60 pr. domæne pr. døgn, og 200 pr. time og 1.000 pr. døgn for hele tjenesten. En mail tæller kun med, hvis den slipper igennem alle tre. Tallene står i `config/erdetspam.php` og kan ændres i `.env`.
- De store mailudbydere, hvor mange borgere deler domæne, står på en liste i `config/erdetspam.php` og har ingen domænegrænse. En udbyder, der mangler på listen, har grænsen på 60, til den er skrevet ind.
- Første gang en adresse går over sin grænse på et døgn, får den én kort mail om, at vi svarer igen i morgen. Derefter er vi tavse resten af døgnet. Domænegrænsen og grænsen for hele tjenesten giver ingen besked.
- Adresse og domæne tælles som koder (HMAC), der ikke kan regnes tilbage, og som er væk efter et døgn. Hele tjenesten tælles med et tal uden noget om afsenderen.
- Når grænsen for hele tjenesten er nået, tages ingen mails imod, før timen eller døgnet er gået. Det skrives i loggen som en advarsel, højst én gang i timen.

## Hvorfor

- Værnet skal stå, før det koster noget. I køen har mailen allerede kostet en kryptering, en række i databasen og en plads foran de mails, vi vil svare på.
- Afsenderen bekræftes, før der tælles. En forfalsket afsender kan derfor ikke bruge en andens grænse op.
- En grænse pr. domæne stopper den, der ejer et domæne og laver tusind adresser. Hos Gmail og de andre udbydere ville den samme grænse ramme tusindvis af borgere, der intet har med hinanden at gøre.
- Tavshed ser ud som en tjeneste, der er gået i stykker. Den, der har sendt 20 mails på en dag, skal vide, at det er en grænse, og at rådet stadig gælder: tryk ikke på links.
- Ved domænegrænsen og tjenestegrænsen ville en besked selv blive en strøm af mails, og det er netop den, værnet skal standse.
- Værnet ligger i vores egen kode, så det kan testes og ikke afhænger af et abonnement hos en leverandør.

## Konsekvenser

- Der sendes højst én besked for hver 20 mails, vi har taget imod, altså højst 50 om dagen med de nuværende tal.
- En mail, der kommer, mens tjenesten er ved sin grænse, er tabt. Borgeren får intet svar og ingen besked og må sende den igen.
- Et firma eller en forening med eget domæne og mange brugere kan ramme grænsen på 60 om dagen. Så hæves tallet, eller domænet skrives på listen.
- Listen over mailudbydere er håndarbejde. En dansk udbyder, vi har glemt, har grænsen på 60, til den er skrevet ind.
- Ingen får besked, når tjenestegrænsen er nået. Det står kun i loggen.
- Teksten på `/privatliv` dækker både adressen og det, der står efter @.
