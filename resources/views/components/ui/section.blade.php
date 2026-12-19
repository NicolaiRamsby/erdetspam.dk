@props(['id', 'title', 'intro' => null])

<section id="{{ $id }}" {{ $attributes->class('mx-auto max-w-3xl scroll-mt-6 px-5 py-10 sm:px-8 sm:py-14') }} aria-labelledby="{{ $id }}-title">
    <h2 id="{{ $id }}-title" class="text-title font-bold">{{ $title }}</h2>

    @if ($intro)
        <p class="mt-3 max-w-read text-lead">{{ $intro }}</p>
    @endif

    <div class="mt-8">
        {{ $slot }}
    </div>
</section>
