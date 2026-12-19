@props(['title'])

{{-- A question with its answer in plain sight. Nothing folds out: a hidden answer is easy to miss. --}}
<div {{ $attributes }}>
    <h2 class="text-subtitle font-bold">{{ $title }}</h2>
    <p class="mt-2 max-w-read">{{ $slot }}</p>
</div>
