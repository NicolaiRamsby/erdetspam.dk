@props(['icon', 'title'])

<div {{ $attributes->class('flex gap-5 rounded-card bg-brand-wash p-6 sm:p-7') }}>
    <span class="flex size-14 shrink-0 items-center justify-center rounded-full bg-white text-brand">
        <x-ui.icon :name="$icon" />
    </span>
    <div>
        <p class="text-subtitle font-bold">{{ $title }}</p>
        <p class="mt-1 max-w-read">{{ $slot }}</p>
    </div>
</div>
