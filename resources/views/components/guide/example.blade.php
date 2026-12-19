@props(['name', 'note' => null])

{{-- One component on show, with the name you write to use it. --}}
<div>
    <p class="font-bold"><code class="rounded-md bg-white px-2 py-1 font-mono text-note">{{ $name }}</code></p>

    @if ($note)
        <p class="mt-2 max-w-read">{{ $note }}</p>
    @endif

    <div class="mt-4">
        {{ $slot }}
    </div>
</div>
