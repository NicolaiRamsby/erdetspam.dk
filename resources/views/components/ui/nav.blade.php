@props(['placement' => 'header'])

@php
    // The same four links at the top and at the foot of every page. Words only: a menu
    // behind an icon is easy to miss.
    $items = [
        ['route' => 'home', 'label' => 'Tjek en mail', 'active' => ['home', 'forward', 'forward.*']],
        ['route' => 'scams', 'label' => 'Svindelmails', 'active' => ['scams', 'scams.*']],
        ['route' => 'help', 'label' => 'Har du klikket?', 'active' => ['help']],
        ['route' => 'questions', 'label' => 'Spørgsmål', 'active' => ['questions']],
    ];

    $link = 'flex min-h-12 w-fit cursor-pointer items-center rounded-full px-3 font-bold focus-visible:outline-3 focus-visible:outline-offset-3 focus-visible:outline-ink';
    $rest = 'text-brand underline decoration-2 underline-offset-4 hover:text-brand-deep';
    $current = 'bg-brand-wash text-ink';
@endphp

<nav {{ $attributes }} aria-label="{{ $placement === 'footer' ? 'Menu nederst' : 'Menu' }}">
    {{-- Two lines of two on a phone, one line when there is room. --}}
    <ul class="-mx-3 grid grid-cols-2 gap-x-2 gap-y-1 sm:flex sm:flex-wrap">
        @foreach ($items as $item)
            @php($isCurrent = $placement === 'header' && request()->routeIs(...$item['active']))
            <li>
                <a href="{{ route($item['route']) }}" @class([$link, $current => $isCurrent, $rest => ! $isCurrent]) @if ($isCurrent) aria-current="page" @endif>{{ $item['label'] }}</a>
            </li>
        @endforeach
    </ul>
</nav>
