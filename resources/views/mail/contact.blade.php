{{--
    A mail written to the contact address, passed on to the operator in the same frame as the other
    mails to the operator. The text is a stranger's: it stands in its own box, apart from our words.
--}}
@use('App\Design\Palette')
@extends('mail.layout')
@php
    $ink = Palette::hex('ink');
    $line = Palette::hex('line-soft');
    $text = 'color:'.$ink.'; font-family:Arial, Helvetica, sans-serif; font-size:18px; line-height:28px;';
    $wrap = 'word-break:break-word; overflow-wrap:anywhere;';
@endphp

@section('title', 'Ny besked til kontaktadressen')
@section('preheader', 'Fra '.$sender)

@section('content')
    <h1 style="margin:0; font-family:Arial, Helvetica, sans-serif; font-size:26px; line-height:34px; font-weight:bold;">Ny besked til kontaktadressen</h1>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:22px 0 0 0;">
        <tr>
            <td width="70" valign="top" style="padding:10px 12px 10px 0; border-top:2px solid {{ $line }}; {{ $text }} font-weight:bold;">Fra</td>
            <td valign="top" style="padding:10px 0; border-top:2px solid {{ $line }}; {{ $text }} {{ $wrap }}">{{ $sender }}</td>
        </tr>
        <tr>
            <td width="70" valign="top" style="padding:10px 12px 10px 0; border-top:2px solid {{ $line }}; {{ $text }} font-weight:bold;">Emne</td>
            <td valign="top" style="padding:10px 0; border-top:2px solid {{ $line }}; {{ $text }} {{ $wrap }}">{{ $topic ?? 'Uden emne' }}</td>
        </tr>
    </table>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:12px 0 0 0;">
        <tr>
            <td style="padding:16px 20px; background-color:{{ Palette::hex('page') }}; border-radius:20px; {{ $text }} {{ $wrap }}">{!! $body === '' ? 'Mailen havde ingen tekst.' : nl2br(e($body)) !!}</td>
        </tr>
    </table>

    <p style="margin:22px 0 0 0;">Svar på denne mail, så går dit svar til afsenderen. Links i teksten er gjort uklikbare.</p>
@endsection
