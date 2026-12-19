@php
    $suspect = $assessment->suspect;
    $result = $assessment->result;
    $isReplyToUs = $assessment->reply === null;
    $isVerdict = ! $isReplyToUs && $assessment->outcome !== \App\Reply\Advice::UNREADABLE;
@endphp

<x-ui.section id="resultat" title="Resultat">
    <x-ui.card>
        <dl class="grid gap-x-6 gap-y-4 sm:grid-cols-[12rem_1fr]">
            <dt class="font-bold">Udfald</dt>
            <dd>
                @if ($isVerdict)
                    <x-ui.badge :tone="$assessment->outcome" />
                @elseif ($isReplyToUs)
                    Et svar på vores eget svar
                @else
                    Vi kunne ikke finde mailen
                @endif
            </dd>
            <dt class="font-bold">Score</dt>
            <dd>{{ $assessment->score() }} (3 eller mere er svindel, 2 er vær forsigtig, 1 er vær forsigtig, når mailen ikke ligner reklame)</dd>
            <dt class="font-bold">Tegn, der slog ud</dt>
            <dd class="space-y-3">
                @forelse ($result?->reasons ?? [] as $key => $reason)
                    <p><code class="font-bold">{{ $key }}</code><br>{{ $reason }}</p>
                @empty
                    Ingen
                @endforelse
            </dd>
            <dt class="font-bold">Listen over usikre sider</dt>
            <dd>
                @if (! config('erdetspam.unsafe_sites.enabled'))
                    Slukket
                @elseif ($lookups === [])
                    Ikke spurgt: mailen har ingen links, vi slår op
                @else
                    @foreach ($lookups as $host => $answer)
                        <p class="break-all">
                            <code class="font-bold">{{ $host }}</code><br>
                            {{ match ($answer) {
                                \App\Scoring\UnsafeSites\LookupTrace::LISTED => 'Står på listen',
                                \App\Scoring\UnsafeSites\LookupTrace::NOT_LISTED => 'Står ikke på listen',
                                \App\Scoring\UnsafeSites\LookupTrace::OVER_LIMIT => 'Ikke spurgt: dagens loft er nået',
                                default => 'Intet svar (se loggen)',
                            } }}
                        </p>
                    @endforeach
                @endif
            </dd>
            <dt class="font-bold">Sprogmodellen</dt>
            <dd>
                @if (! $assessment->aiAsked())
                    Ikke spurgt
                @elseif ($assessment->aiOutcome() === null)
                    Spurgt, men gav intet brugbart svar (se loggen)
                @else
                    <x-ui.badge :tone="$assessment->aiOutcome()" />
                    @php($opinion = $assessment->consultation->opinion)
                    @foreach ($opinion->reasons as $reason)
                        <p class="mt-3"><code class="font-bold">{{ $reason->value }}{{ isset($opinion->details[$reason->value]) ? ': '.$opinion->details[$reason->value] : '' }}</code><br>{{ $opinion->sentenceFor($reason) }}</p>
                    @endforeach
                @endif
            </dd>
        </dl>
    </x-ui.card>

    <h3 class="mt-12 text-subtitle font-bold">Det fandt vi i mailen</h3>
    @if ($suspect)
        <x-ui.card class="mt-4">
            <dl class="grid gap-x-6 gap-y-4 sm:grid-cols-[12rem_1fr]">
                <dt class="font-bold">Afsenders navn</dt>
                <dd>{{ $suspect->fromName ?: 'Ikke fundet' }}</dd>
                <dt class="font-bold">Afsenders adresse</dt>
                <dd class="break-all">{{ $suspect->fromEmail ?: 'Ikke fundet' }}</dd>
                <dt class="font-bold">Emne</dt>
                <dd>{{ $suspect->subject ?: 'Ikke fundet' }}</dd>
                <dt class="font-bold">Links</dt>
                <dd>
                    @forelse ($suspect->links as $link)
                        <p class="break-all">{{ $link['host'] }}@if ($link['text'] !== '' && $link['text'] !== $link['host']) (tekst: "{{ $link['text'] }}")@endif</p>
                    @empty
                        Ingen
                    @endforelse
                </dd>
                <dt class="font-bold">Tekst, vi vurderer</dt>
                <dd class="whitespace-pre-wrap break-words font-mono text-note">{{ $suspect->text }}</dd>
            </dl>
        </x-ui.card>
    @else
        <p class="mt-4 max-w-read">Vi fandt ingen videresendt mail i teksten. Der skal være en linje med "Fra:" eller "From:" og mindst én linje mere som "Emne:" eller "Dato:" lige efter.</p>
    @endif

    <h3 class="mt-12 text-subtitle font-bold">Svaret, vi ville sende</h3>
    @if ($isReplyToUs)
        <p class="mt-2 max-w-read">Intet. Mailen er et svar på vores eget svar, og sådan et svarer vi ikke på.</p>
    @else
        <p class="mt-2"><span class="font-bold">Emne:</span> {{ $assessment->reply->envelope()->subject }}</p>

        <iframe title="Svarmailen" srcdoc="{{ $assessment->reply->render() }}" class="mt-4 block w-full rounded-card border-2 border-line-soft bg-page" style="height: 900px;"
                onload="this.style.height = this.contentDocument.documentElement.scrollHeight + 'px'"></iframe>
    @endif
</x-ui.section>
