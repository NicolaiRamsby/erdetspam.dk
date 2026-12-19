@props(['href'])

{{-- A link in running text. Underlined, so it can be told from the words around it without colour. The file ends without a line break: it would show as a space before a full stop. --}}
<a href="{{ $href }}" {{ $attributes->class('rounded font-bold text-brand underline decoration-2 underline-offset-4 hover:text-brand-deep focus-visible:outline-3 focus-visible:outline-offset-3 focus-visible:outline-ink') }}>{{ $slot }}</a>