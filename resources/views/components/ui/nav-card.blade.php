@props(['href', 'title'])

{{-- A way on to another page. The whole card can be pressed. --}}
<li>
    <a href="{{ $href }}" {{ $attributes->class('group block h-full cursor-pointer rounded-card border-2 border-line-soft bg-white p-6 hover:border-brand focus-visible:outline-3 focus-visible:outline-offset-3 focus-visible:outline-ink') }}>
        <span class="block text-subtitle font-bold text-brand underline decoration-2 underline-offset-4 group-hover:text-brand-deep">{{ $title }}</span>
        <span class="mt-2 block">{{ $slot }}</span>
    </a>
</li>
