@props(['icon', 'title'])

{{-- Something worth knowing, where the order does not matter. For a sequence, use x-ui.step. --}}
<li class="flex gap-5">
    <x-ui.icon-bubble :icon="$icon" />
    <div class="pt-2">
        <h3 class="text-subtitle font-bold">{{ $title }}</h3>
        <p class="mt-1 max-w-read">{{ $slot }}</p>
    </div>
</li>
