{{--
    Yesterday's numbers for the operator, in the same frame as the answer to a citizen. Each answer
    stands with the colour and character the citizen saw it in, so the list reads at a glance.
--}}
@use('App\Design\Palette')
@extends('mail.layout')
@php
    $ink = Palette::hex('ink');
    $line = Palette::hex('line-soft');
    $text = 'color:'.$ink.'; font-family:Arial, Helvetica, sans-serif; font-size:18px; line-height:28px;';
@endphp

@section('title', $headline)
@section('preheader', $day.' fik '.$mails.' svar.')

@section('content')
    <h1 style="margin:0; font-family:Arial, Helvetica, sans-serif; font-size:26px; line-height:34px; font-weight:bold;">{{ $headline }}</h1>
    <p style="margin:6px 0 22px 0;">{{ $day }}</p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
        @foreach ($answers as $answer)
            <tr>
                <td width="46" valign="middle" style="padding:10px 0; border-top:2px solid {{ $line }};">
                    @include('mail.partials.dot', ['size' => 32, 'color' => $answer['tone']['ink'] ?? $ink, 'text' => $answer['tone']['glyph'] ?? '?', 'fontSize' => 20])
                </td>
                <td valign="middle" style="padding:10px 12px 10px 0; border-top:2px solid {{ $line }}; {{ $text }}">{{ $answer['headline'] }}</td>
                <td align="right" valign="middle" style="padding:10px 0; border-top:2px solid {{ $line }}; {{ $text }} font-weight:bold; text-align:right; white-space:nowrap;">{{ $answer['count'] }}</td>
            </tr>
        @endforeach
        <tr>
            <td colspan="2" valign="middle" style="padding:16px 12px 0 0; border-top:2px solid {{ $ink }}; {{ $text }} font-weight:bold;">I alt siden starten</td>
            <td align="right" valign="middle" style="padding:16px 0 0 0; border-top:2px solid {{ $ink }}; {{ $text }} font-weight:bold; text-align:right; white-space:nowrap;">{{ $checks->sinceStart }}</td>
        </tr>
    </table>
@endsection
