{{--
    The frame every mail of ours shares: the page colour, the logo as a character in a circle and
    one white card. No images and no web font: both would make the reader's mail program fetch
    something, and we tell people not to load things from mails. One dark text colour throughout.
--}}
@use('App\Design\Palette')
@php
    $ink = Palette::hex('ink');
    $page = Palette::hex('page');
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
    <title>@yield('title')</title>
</head>
<body style="margin:0; padding:0; background-color:{{ $page }};">
{{-- Shown next to the subject in the inbox, hidden in the mail itself. Without it the inbox shows the logo and the label. --}}
<div aria-hidden="true" style="display:none; max-height:0; max-width:0; overflow:hidden; mso-hide:all; font-size:1px; line-height:1px; color:#FFFFFF; opacity:0;">@yield('preheader')</div>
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
                        @yield('content')
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
