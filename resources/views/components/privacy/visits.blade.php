@props(['cookie'])

{{-- What the question about counting visits leads to, in the order the authorities ask for: who,
     why, which cookies and how long, what is seen, and how the answer is taken back. --}}
<p class="max-w-read">
    Vi vil gerne vide, hvor mange der bruger siden, og hvilke sider de læser. Derfor spørger vi, om vi må tælle dit besøg.
    Vi tæller kun, hvis du siger ja, og du kan bruge hele siden uden at svare.
</p>

<h3 class="mt-10 text-subtitle font-bold">Hvis du siger ja</h3>
<p class="mt-1 max-w-read">
    Så tæller vi dit besøg med Google Analytics, som er et program fra firmaet Google.
    Det gemmer to små filer i din browser. De kaldes cookies og hedder _ga og {{ $cookie }}.
    I dem står et tilfældigt nummer, så vi kan se, om et besøg er dit første. De bliver liggende i op til to år.
</p>
<p class="mt-6 max-w-read">
    Vi og Google kan se, hvilke sider du læser, hvilken slags telefon eller computer du bruger, og cirka hvor i landet du er.
    Google bruger din IP-adresse til at se, cirka hvor du er, men gemmer den ikke.
    Vi kan ikke se, hvem du er, og det har ikke noget med din mail at gøre.
</p>
<p class="mt-6 max-w-read">
    Google er et amerikansk firma, og tallene kan blive behandlet uden for EU. Google har forpligtet sig til at følge EU's regler, når det sker.
</p>

<h3 class="mt-10 text-subtitle font-bold">Hvis du siger nej</h3>
<p class="mt-1 max-w-read">
    Så bliver der ikke gemt nogen cookies, og Google får ikke noget at vide om dit besøg.
</p>

<h3 class="mt-10 text-subtitle font-bold">Du kan altid vælge om</h3>
<p class="mt-1 max-w-read">
    Tryk på "Skift dit valg om cookies" nederst på siden. Skifter du til nej, sletter vi de to cookies igen.
    Dit svar bliver husket i din browser i et år. Så spørger vi igen.
</p>
