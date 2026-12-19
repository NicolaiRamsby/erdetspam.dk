@props(['as' => 'div'])

<{{ $as }} {{ $attributes->class('rounded-card border-2 border-line-soft bg-white p-6 sm:p-8') }}>
    {{ $slot }}
</{{ $as }}>
