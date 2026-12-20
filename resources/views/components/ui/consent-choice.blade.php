{{-- The way back to the question about counting visits, at the foot of every page. Shown by the
     script: it is the script that remembers the answer, so without it there is nothing to change. --}}
<div data-consent-footer hidden {{ $attributes }}>
    <p data-consent-state aria-live="polite"></p>
    <button
        type="button"
        data-consent-open
        class="flex min-h-12 w-fit cursor-pointer items-center rounded font-bold text-brand underline decoration-2 underline-offset-4 hover:text-brand-deep focus-visible:outline-3 focus-visible:outline-offset-3 focus-visible:outline-ink"
    >Skift dit valg om cookies</button>
</div>
