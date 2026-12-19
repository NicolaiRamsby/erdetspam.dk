@use('App\Design\Palette')
{{-- A table instead of <ol>: Outlook drops or misaligns list numbers. --}}
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 14px 0;">
    @foreach ($steps as $step)
        <tr>
            <td width="54" valign="top" style="padding:0 0 16px 0;">
                <div style="width:40px; height:40px; border-radius:20px; background-color:{{ Palette::hex('brand') }}; color:#FFFFFF; font-family:Arial, Helvetica, sans-serif; font-size:20px; line-height:40px; font-weight:bold; text-align:center;">{{ $loop->iteration }}</div>
            </td>
            <td valign="top" style="padding:4px 0 16px 0; color:{{ Palette::hex('ink') }}; font-family:Arial, Helvetica, sans-serif; font-size:20px; line-height:32px;">{{ $step }}</td>
        </tr>
    @endforeach
</table>
