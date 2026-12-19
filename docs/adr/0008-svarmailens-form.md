# 0008: Svarmailens form

Dato: 19/12-2026. Besluttet af Nicolai efter det første svar i et rigtigt mailprogram, og kortet ned samme dag, da den første udgave virkede for lang til en ældre læser.

## Kontekst

Det første svar i produktion havde emnet "Re:" plus emnet fra den mistænkelige mail, lå i samme tråd som den, havde hverken mærke eller ikon, og al tekst var 20 px eller større. I indbakken lignede det, at svindleren havde skrevet igen, og mailen virkede råbende.

## Beslutning

- Emnet er vores eget: "Svar fra erdetspam.dk:" plus vurderingen. Intet fra den mistænkelige mail står i emnet.
- Mailen er stadig et svar i sine headers (`In-Reply-To` og `References`) og er mærket som automatisk svar.
- Ingen billeder. Mærket og ikonet for vurderingen er ét tegn i en farvet cirkel: × ! i og en streg. Trinnenes tal står på samme måde.
- Brødtekst er 18 px. Kun vurderingen er større.
- Ingen links, ingen telefonnumre og ingen navngivne hjælpetjenester.
- Handlingen står før forklaringen: svar, "Det skal du gøre nu", "har du allerede klikket", og derefter hvilken mail og hvorfor.
- Mailen er kort: et trin er én kort sætning, en begrundelse er én sætning uden citater fra mailen, og fodnoten er én linje.
- Boksen "har du allerede klikket" har svarets egen farve, ikke grøn.

## Hvorfor

- Emnet er det første, borgeren ser. Det skal være tydeligt, hvem der svarer, og hvad svaret er.
- Spamfiltre stoler mere på et svar på en mail, modtageren selv har sendt, end på en ny mail fra en ukendt afsender. Derfor beholdes headerne, selv om emnet er nyt.
- Mange mailprogrammer viser ikke billeder, før læseren trykker "hent billeder", og det er netop det, vi lærer folk at lade være med i mistænkelige mails. Et tegn i en farvet celle vises altid.
- Reglen om, at et svar altid er farve, ikon og ord, gælder også i mailen.
- Vejledninger til ældre læsere anbefaler korte afsnit, få budskaber ad gangen og så lidt rulning som muligt, og folk læser kun en mindre del af en tekst. Derfor står det, man skal gøre, først, og resten er skåret til.
- Grøn læses som "alt er godt". Rådet til den, der allerede har klikket, er det mest presserende i mailen.
- Telefonnumre og tilbud skal kontrolleres, før de sendes til folk i en presset situation. Det er åbent punkt 2 i [decisions.md](../decisions.md).

## Konsekvenser

- Mailprogrammer, der samler tråde efter headers, lægger stadig svaret sammen med den mail, borgeren sendte. Andre viser det som en ny mail.
- Outlook på Windows viser cirklerne som firkanter.
- Begrundelsen viser ikke længere, hvilke ord i mailen der udløste et tegn. Det gælder også testsiden.
- De fire tegn er valgt, fordi de findes i Arial overalt. Et nyt udfald skal have et tegn fra samme tegnsæt, og en test fejler ellers.
