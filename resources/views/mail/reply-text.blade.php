{!! $advice->isVerdict() ? 'Vores vurdering: ' : '' !!}{!! $advice->headline !!}

{!! $advice->summary !!}

{!! $advice->stepsHeading !!}:

@foreach ($advice->steps as $step)
{{ $loop->iteration }}. {!! $step !!}
@endforeach
@if ($advice->ifAlreadyActed)

{!! $advice->ifAlreadyActed !!}
@endif
@if ($aboutSubject || $aboutSender)

Mailen, vi har kigget på:
@if ($aboutSubject)
Emne: "{!! $aboutSubject !!}"
@endif
@if ($aboutSender)
Afsender: {!! $aboutSender !!}
@endif
@endif
@if ($reasons !== [])

Derfor vurderer vi sådan:

@foreach ($reasons as $reason)
{!! count($reasons) > 1 ? '- ' : '' !!}{!! $reason !!}
@endforeach
@if ($sourceNote)

{!! $sourceNote !!}
@endif
@endif

{!! $advice->footnote() !!}
