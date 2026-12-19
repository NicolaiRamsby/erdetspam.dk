{{ $day }} fik {{ $mails }} svar.

@foreach ($answers as $answer)
{{ $answer['headline'] }}: {{ $answer['count'] }}
@endforeach

I alt siden starten: {{ $checks->sinceStart }}.
