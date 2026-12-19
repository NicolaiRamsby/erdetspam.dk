@use('App\Design\Palette')
@if ($reasons !== [])
    <h2 style="margin:0 0 14px 0; font-size:24px; line-height:32px; color:{{ Palette::hex('ink') }};">Derfor vurderer vi sådan</h2>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 14px 0;">
        @foreach ($reasons as $reason)
            <tr>
                <td width="28" valign="top" style="padding:0 0 14px 0; color:{{ Palette::hex('ink') }}; font-family:Arial, Helvetica, sans-serif; font-size:20px; line-height:32px; font-weight:bold;">&bull;</td>
                <td valign="top" style="padding:0 0 14px 0; color:{{ Palette::hex('ink') }}; font-family:Arial, Helvetica, sans-serif; font-size:20px; line-height:32px;">{{ $reason }}</td>
            </tr>
        @endforeach
    </table>
@endif
