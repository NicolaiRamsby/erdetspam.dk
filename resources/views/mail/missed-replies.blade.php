{{--
    To the operator, in the same frame as the answer to a citizen. No red or yellow here: those
    colours mean one of the four answers. The command is the only thing in another typeface,
    because it is typed exactly as it stands.
--}}
@use('App\Design\Palette')
@extends('mail.layout')
@php
    $ink = Palette::hex('ink');
    $text = 'color:'.$ink.'; font-family:Arial, Helvetica, sans-serif; font-size:18px; line-height:28px;';
@endphp

@section('title', $headline)
@section('preheader', $unanswered['what'] ?? $also[0] ?? '')

@section('content')
    <h1 style="margin:0; font-family:Arial, Helvetica, sans-serif; font-size:26px; line-height:34px; font-weight:bold;">{{ $headline }}</h1>

    @if ($since)
        <p style="margin:6px 0 0 0;">Siden kl. {{ $since }}</p>
    @endif

    @if ($unanswered)
        <p style="margin:22px 0 0 0; font-weight:bold;">{{ $unanswered['what'] }}</p>
        @if ($unanswered['error'])
            <p style="margin:0; word-break:break-word; overflow-wrap:anywhere;">{{ $unanswered['error'] }}</p>
        @endif

        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:18px 0 0 0;">
            <tr>
                <td style="padding:16px 20px; background-color:{{ Palette::hex('page') }}; border-radius:20px; {{ $text }}">
                    <div>{{ $unanswered['before'] }}</div>
                    <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:10px 0;">
                        <tr>
                            <td style="padding:8px 14px; background-color:#FFFFFF; border:2px solid {{ Palette::hex('line-soft') }}; border-radius:12px; color:{{ $ink }}; font-family:'Courier New', Courier, monospace; font-size:17px; line-height:26px; font-weight:bold;">{{ $unanswered['command'] }}</td>
                        </tr>
                    </table>
                    <div>{{ $unanswered['after'] }}</div>
                </td>
            </tr>
        </table>
    @endif

    @if ($also !== [])
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:{{ $unanswered ? 26 : 22 }}px 0 0 0;">
            @foreach ($also as $sentence)
                <tr>
                    @php($ruled = $unanswered || ! $loop->first)
                    <td style="padding:{{ $ruled ? 14 : 0 }}px 0 {{ $loop->last ? 0 : 14 }}px 0; {{ $ruled ? 'border-top:2px solid '.Palette::hex('line-soft').';' : '' }} {{ $text }} word-break:break-word; overflow-wrap:anywhere;">{{ $sentence }}</td>
                </tr>
            @endforeach
        </table>
    @endif
@endsection
