{{--
    The answer as a badge in the same colours and words as on the site, with a character in a
    circle where the site has an icon. Without a tone it is a plain headline. Full width and
    only slightly rounded: as a pill it looked like a button, and nothing happens when it is pressed.
--}}
@if ($tone)
    <div style="padding:0 0 10px 0; font-size:18px; line-height:28px; font-weight:bold;">Vores vurdering</div>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
        <tr>
            <td style="padding:12px 16px 12px 12px; background-color:{{ $tone['wash'] }}; border:2px solid {{ $tone['ink'] }}; border-radius:20px;">
                <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                    <tr>
                        <td valign="middle" style="padding:0 14px 0 0;">
                            @include('mail.partials.dot', ['size' => 38, 'color' => $tone['ink'], 'text' => $tone['glyph'], 'fontSize' => 26])
                        </td>
                        <td valign="middle">
                            <h1 style="margin:0; color:{{ $tone['ink'] }}; font-family:Arial, Helvetica, sans-serif; font-size:26px; line-height:34px; font-weight:bold;">{{ $advice->headline }}</h1>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
@else
    <h1 style="margin:0; font-family:Arial, Helvetica, sans-serif; font-size:26px; line-height:34px; font-weight:bold;">{{ $advice->headline }}</h1>
@endif
