@if ($since)
Siden kl. {{ $since }}:

@endif
@if ($unanswered)
{{ $unanswered['what'] }}
@if ($unanswered['error'])
{{ $unanswered['error'] }}
@endif
{{ $unanswered['before'] }}
"{{ $unanswered['command'] }}" {{ $unanswered['after'] }}

@endif
@foreach ($also as $sentence)
{{ $sentence }}

@endforeach
