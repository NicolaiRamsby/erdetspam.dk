# 0015: Mærket er et spørgsmålstegn i en grøn cirkel

Dato: 19/12-2026. Besluttet af Nicolai med specen [2026-12-19-logo.md](../specs/2026-12-19-logo.md).

## Kontekst

Mærket var et ikon fra Tabler: en konvolut med et spørgsmålstegn i en grøn cirkel. Ikonet er frit tilgængeligt og kan stå på enhver anden side, og i 16 px groede konvolutten og spørgsmålstegnet sammen.

Tre retninger blev tegnet: et spørgsmålstegn i en cirkel, en taleboble med et spørgsmålstegn, og en konvolut med et lille spørgsmålstegn i hjørnet. Der var også et forslag om at skrive navnet i logoet som ordene "er det spam" fulgt af mærket.

## Beslutning

- Mærket er et hvidt spørgsmålstegn i en grøn cirkel (Mos). Tegnet er det fede spørgsmålstegn fra Atkinson Hyperlegible, lagt ind som en form.
- Navnet står som før: "erdetspam.dk" ved siden af mærket.
- Mærket står øverst på siden, i fanen i browseren, på hjemmeskærmen og i delingsbilledet.

## Hvorfor

- Navnet er et spørgsmål, så mærket er spørgsmålet.
- Det er tydeligt helt ned i 16 px. Taleboblens hale og konvoluttens lille tegn forsvinder i den størrelse.
- Svarmailen viste i forvejen et spørgsmålstegn i en grøn cirkel, fordi den ikke har billeder ([ADR 0008](0008-svarmailens-form.md)). Nu er mærket det samme på siden og i mailen.
- Skjold, hængelås og flueben blev ikke tegnet. De lover sikkerhed, og det gør vi aldrig ([ADR 0006](0006-fire-udfald-og-aldrig-sikker.md)).
- Navnet blev ikke skrevet om til "er det spam", fordi adressen så ikke ville stå i logoet.

## Konsekvenser

- Et spørgsmålstegn i en cirkel er et almindeligt tegn, som også bruges for "hjælp". Mærket er vores sammen med farven og navnet, ikke alene.
- Tegnet i svarmailen står i Arial og er derfor ikke helt det samme som på siden.
- Ændres mærket, laves `public/favicon.svg`, `ui/logo-mark` og de tre filer fra `bin/brand-images.sh` om sammen. En test fejler, hvis de to første er forskellige.
