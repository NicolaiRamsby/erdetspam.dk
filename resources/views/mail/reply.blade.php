{{--
    Written for readers who are unsure about mail and may see poorly: 18 px type with only the
    verdict larger, one dark text colour, and the verdict as colour, a character and words
    (never colour alone). What to do comes before which mail and why, so the action is on the
    first screen of a phone. Nothing from the suspicious mail may be clickable here.
--}}
@use('App\Design\Palette')
@extends('mail.layout')
@php
    $ink = Palette::hex('ink');
    $tone = $advice->isVerdict() ? Palette::tone($advice->outcome) : null;
    $font = 'font-family:Arial, Helvetica, sans-serif;';
@endphp

@section('title', $advice->headline)
@section('preheader', $advice->preheader)

@section('content')
    @include('mail.partials.verdict', ['advice' => $advice, 'tone' => $tone])

    <p style="margin:20px 0 22px 0;">{{ $advice->summary }}</p>

    <h2 style="margin:0 0 14px 0; font-size:22px; line-height:30px; color:{{ $ink }};">{{ $advice->stepsHeading }}</h2>
    @include('mail.partials.steps', ['steps' => $advice->steps])

    @if ($advice->ifAlreadyActed)
        {{-- In the answer's own colour, never green: green reads as "all is well", and this is the urgent part. --}}
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 26px 0;">
            <tr>
                <td style="padding:16px 20px; background-color:{{ $tone['wash'] ?? Palette::hex('page') }}; border-radius:20px; color:{{ $ink }}; {{ $font }} font-size:18px; line-height:28px; font-weight:bold;">
                    {{ $advice->ifAlreadyActed }}
                </td>
            </tr>
        </table>
    @endif

    @include('mail.partials.about', ['subject' => $aboutSubject, 'sender' => $aboutSender])

    @include('mail.partials.reasons', ['reasons' => $reasons, 'sourceNote' => $sourceNote])

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
        <tr>
            <td style="padding:20px 0 0 0; border-top:2px solid {{ Palette::hex('line-soft') }}; color:{{ $ink }}; {{ $font }} font-size:18px; line-height:28px;">
                <p style="margin:0;">{{ $advice->footnote() }}</p>
            </td>
        </tr>
    </table>
@endsection
