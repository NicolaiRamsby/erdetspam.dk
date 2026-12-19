{!! $advice->isVerdict() ? 'Vores vurdering: ' : '' !!}{!! $advice->headline !!}

{!! $advice->summary !!}
@if ($aboutSubject || $aboutSender)

Mailen, vi har kigget på:
@if ($aboutSubject)
Emne: {!! $aboutSubject !!}
@endif
@if ($aboutSender)
Afsender: {!! $aboutSender !!}
@endif
@endif

Det skal du gøre nu:

@foreach ($advice->steps as $step)
{{ $loop->iteration }}. {!! $step !!}
@endforeach
@if ($advice->ifAlreadyActed)

{!! $advice->ifAlreadyActed !!}
@endif
@if ($reasons !== [])

Derfor vurderer vi sådan:

@foreach ($reasons as $reason)
- {!! $reason !!}
@endforeach
@endif

@if ($advice->isVerdict())
Vi kan tage fejl. Svaret er en hjælp, ikke en garanti.
@endif
Vi beder dig aldrig om kodeord, kortoplysninger eller MitID.

Dette er et automatisk svar fra erdetspam.dk. Tjenesten er gratis.
