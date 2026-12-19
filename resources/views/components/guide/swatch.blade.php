@props(['hex', 'name', 'token', 'role', 'against', 'againstName', 'text' => true])

@php
    $ratio = \App\Design\Contrast::ratio($hex, $against);
@endphp

<li class="flex gap-5">
    <span class="size-20 shrink-0 rounded-full border-2 border-line-soft" style="background-color: {{ $hex }}"></span>
    <div>
        <p class="text-subtitle font-bold">{{ $name }}</p>
        <p><code class="font-mono text-note">{{ $token }}</code> <span class="font-bold">{{ $hex }}</span></p>
        <p class="max-w-read">{{ $role }}</p>
        <p class="text-note">
            Kontrast mod {{ $againstName }}: <strong>{{ number_format($ratio, 1, ',', '') }}:1</strong>@if ($text && $ratio >= \App\Design\Contrast::TEXT_TARGET), over målet på 7:1 for tekst.@elseif ($text), under målet på 7:1 for tekst.@else. Bruges kun til kanter, aldrig til tekst.@endif
        </p>
    </div>
</li>
