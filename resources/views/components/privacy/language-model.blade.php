@props(['always' => false])

{{-- Shown only while the language model is switched on. What it is sent is decided in
     App\Scoring\Ai\MailBrief: change one, and the other has to follow. --}}
<li>
    <h3 class="text-subtitle font-bold">OpenAI</h3>
    <p class="mt-1 max-w-read">
        @if ($always)
            En kunstig intelligens hos OpenAI læser mailen sammen med vores eget program.
        @else
            En kunstig intelligens hos OpenAI læser mailen, når vores eget program ikke selv finder klare tegn på svindel.
        @endif
        Den får emnet, navn og adresse på den, der har sendt mailen til dig, navnene på de hjemmesider, mailen linker til, og det første af teksten.
    </p>
    <p class="mt-6 max-w-read">
        Din egen adresse sender vi ikke med, og heller ikke det, du selv har skrevet til os.
        Tal, der ligner CPR-numre og kortnumre, fjerner vi først. Står dit navn i selve mailen, kan det komme med.
    </p>
    <p class="mt-6 max-w-read">
        OpenAI bruger ikke mailen til at træne deres kunstige intelligens. De kan gemme det, vi sender, i op til 30 dage for at opdage misbrug.
    </p>
    <p class="mt-6 max-w-read">
        OpenAI behandler mailen uden for EU, blandt andet i USA, og har forpligtet sig til at følge EU's regler.
    </p>
</li>
