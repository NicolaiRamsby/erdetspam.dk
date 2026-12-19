{{--
    Written for readers who are unsure about mail and may see poorly: large type, one dark
    text colour, and the verdict as words (never colour alone). Nothing from the suspicious
    mail may be clickable here. No images and no web font: both would make the reader's mail
    program fetch something, and we tell people not to load things from mails.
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
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:{{ $page }};">
    <tr>
        <td align="center" style="padding:24px 12px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:640px;">
                <tr>
                    <td style="padding:0 12px 16px 12px; color:{{ Palette::hex('brand') }}; {{ $font }} font-size:22px; line-height:30px; font-weight:bold;">
                        erdetspam.dk
                    </td>
                </tr>
                <tr>
                    <td style="padding:30px 26px; background-color:#FFFFFF; border:2px solid {{ Palette::hex('line-soft') }}; border-radius:28px; color:{{ $ink }}; {{ $font }} font-size:20px; line-height:32px;">
                        @include('mail.partials.verdict', ['advice' => $advice, 'tone' => $tone])

                        <p style="margin:22px 0 24px 0;">{{ $advice->summary }}</p>

                        @include('mail.partials.about', ['subject' => $aboutSubject, 'sender' => $aboutSender])

                        <h2 style="margin:0 0 14px 0; font-size:24px; line-height:32px; color:{{ $ink }};">Det skal du gøre nu</h2>
                        @include('mail.partials.steps', ['steps' => $advice->steps])

                        @if ($advice->ifAlreadyActed)
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 28px 0;">
                                <tr>
                                    <td style="padding:18px 22px; background-color:{{ Palette::hex('brand-wash') }}; border-radius:20px; color:{{ $ink }}; {{ $font }} font-size:20px; line-height:32px; font-weight:bold;">
                                        {{ $advice->ifAlreadyActed }}
                                    </td>
                                </tr>
                            </table>
                        @endif

                        @include('mail.partials.reasons', ['reasons' => $reasons])

                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                            <tr>
                                <td style="padding:22px 0 0 0; border-top:2px solid {{ Palette::hex('line-soft') }}; color:{{ $ink }}; {{ $font }} font-size:20px; line-height:32px;">
                                    @if ($advice->isVerdict())
                                        <p style="margin:0 0 14px 0;">Vi kan tage fejl. Svaret er en hjælp, ikke en garanti.</p>
                                    @endif
                                    <p style="margin:0 0 14px 0;">Vi beder dig aldrig om kodeord, kortoplysninger eller MitID.</p>
                                    <p style="margin:0;">Dette er et automatisk svar fra erdetspam.dk. Tjenesten er gratis.</p>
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
