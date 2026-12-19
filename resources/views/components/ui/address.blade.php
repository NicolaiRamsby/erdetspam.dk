@props(['address'])

{{-- The one thing the whole site exists to show: the address, and a button that copies it. --}}
<div {{ $attributes }} data-copy-address>
    <p class="text-lead font-bold" id="address-label">Videresend mailen til</p>

    <div class="mt-3 flex flex-col gap-4 rounded-card border-2 border-brand bg-white p-4 sm:flex-row sm:items-center sm:justify-between sm:rounded-full sm:py-3 sm:pl-8 sm:pr-3">
        <p class="select-all break-all px-2 text-[1.75rem] font-bold leading-tight sm:px-0 sm:text-[2rem]" aria-labelledby="address-label" data-copy-source>{{ $address }}</p>

        <div class="relative shrink-0">
            <x-ui.button icon="copy" class="w-full" data-copy-button>Kopiér adressen</x-ui.button>

            {{-- Floats over the page so nothing moves when it appears: under the button on a phone, above it on wider screens. --}}
            <p
                role="status"
                data-copy-status
                class="pointer-events-none absolute left-1/2 top-full z-10 mt-4 w-max max-w-64 -translate-x-1/2 -translate-y-1 rounded-field bg-ink px-5 py-2 text-center text-note font-bold text-white opacity-0 transition duration-200 ease-out before:absolute before:-top-1.5 before:left-1/2 before:size-3 before:-translate-x-1/2 before:rotate-45 before:bg-ink before:content-[''] data-visible:translate-y-0 data-visible:opacity-100 motion-reduce:transition-none sm:top-auto sm:bottom-full sm:mb-4 sm:mt-0 sm:translate-y-1 sm:before:top-auto sm:before:-bottom-1.5 sm:data-visible:translate-y-0"
            ></p>
        </div>
    </div>
</div>
