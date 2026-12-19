@props(['tone'])

<x-ui.card as="li">
    <x-ui.badge :tone="$tone" />
    <p class="mt-4">{{ $slot }}</p>
</x-ui.card>
