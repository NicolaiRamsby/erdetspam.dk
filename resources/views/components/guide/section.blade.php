@props(['id', 'title', 'intro' => null])

<x-ui.section :id="$id" :title="$title" :intro="$intro">
    <div class="space-y-8">
        {{ $slot }}
    </div>
</x-ui.section>
