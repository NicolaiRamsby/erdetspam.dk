@props(['number', 'title'])

<li class="flex gap-5">
    <span class="flex size-14 shrink-0 items-center justify-center rounded-full bg-brand text-subtitle font-bold text-white" aria-hidden="true">{{ $number }}</span>
    <div class="pt-2">
        <h3 class="text-subtitle font-bold">{{ $title }}</h3>
        <p class="mt-1 max-w-read">{{ $slot }}</p>
    </div>
</li>
