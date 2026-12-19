{{--
    Written for readers who are unsure about mail and may see poorly: 18 px type with only the
    verdict larger, one dark text colour, and the verdict as colour, a character and words
    (never colour alone). What to do comes before which mail and why, so the action is on the
    first screen of a phone. Nothing from the suspicious mail may be clickable here. No images and
    no web font: both would make the reader's mail program fetch something, and we tell people
    not to load things from mails.
--}}
@use('App\Design\Palette')
@php
    $ink = Palette::hex('ink');
    $page = Palette::hex('page');
    $tone = $advice->isVerdict() ? Palette::tone($advice->outcome) : null;
    $font = 'font-family:Arial, Helvetica, sans-serif;';
@endphp
<!DOCTYPE html>
<html lang="da">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="format-detection" content="telephone=no, address=no, email=no, date=no">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>{{ $advice->headline }}</title>
</head>
<body style="margin:0; padding:0; background-color:{{ $page }};">
{{-- Shown next to the subject in the inbox, hidden in the mail itself. Without it the inbox shows the logo and the label. --}}
<div aria-hidden="true" style="display:none; max-height:0; max-width:0; overflow:hidden; mso-hide:all; font-size:1px; line-height:1px; color:#FFFFFF; opacity:0;">{{ $advice->preheader }}</div>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:{{ $page }};">
    <tr>
        <td align="center" style="padding:24px 12px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:640px;">
                <tr>
                    <td style="padding:0 12px 16px 12px;">
                        <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                            <tr>
                                <td valign="middle" style="padding:0 10px 0 0;">
                                    @include('mail.partials.dot', ['size' => 34, 'color' => Palette::hex('brand'), 'text' => '?', 'fontSize' => 22])
                                </td>
                                <td valign="middle" style="color:{{ $ink }}; {{ $font }} font-size:20px; line-height:34px; font-weight:bold;">erdetspam.dk</td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style="padding:28px 24px; background-color:#FFFFFF; border:2px solid {{ Palette::hex('line-soft') }}; border-radius:28px; color:{{ $ink }}; {{ $font }} font-size:18px; line-height:28px;">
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
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
