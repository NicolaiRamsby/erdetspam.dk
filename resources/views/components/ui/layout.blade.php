@props(['title', 'description', 'menu' => true])

@php($analyticsId = (string) config('erdetspam.analytics.id'))

<!DOCTYPE html>
<html lang="da">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <x-ui.head-meta :title="$title" :description="$description" />

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-page font-sans text-body text-ink antialiased">
    <a href="#indhold" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:rounded-full focus:bg-ink focus:px-6 focus:py-3 focus:font-bold focus:text-white">
        Gå til indholdet
    </a>

    {{-- Early in the page, so a keyboard or a screen reader meets the question before the content. --}}
    @if ($analyticsId !== '')
        <x-ui.consent :id="$analyticsId" />
    @endif

    <header>
        <div class="mx-auto max-w-3xl px-5 pb-2 pt-5 sm:px-8">
            <a href="{{ route('home') }}" class="inline-block rounded-full focus-visible:outline-3 focus-visible:outline-offset-3 focus-visible:outline-ink">
                <x-ui.logo />
            </a>

            {{-- The front page has one thing to do, so the menu only stands at its foot. --}}
            @if ($menu)
                <x-ui.nav class="mt-4" />
            @endif
        </div>
    </header>

    <main id="indhold">
        {{ $slot }}
    </main>

    <footer class="mt-16 border-t-2 border-line-soft">
        <div class="mx-auto max-w-3xl px-5 py-8 sm:px-8">
            <x-ui.nav placement="footer" />

            <p class="mt-6">erdetspam.dk er gratis og uden reklamer.</p>
            <p class="mt-2"><x-ui.link :href="route('privacy')">Sådan passer vi på din mail</x-ui.link></p>

            @if ($analyticsId !== '')
                <x-ui.consent-choice class="mt-2" />
            @endif
        </div>
    </footer>
</body>
</html>
