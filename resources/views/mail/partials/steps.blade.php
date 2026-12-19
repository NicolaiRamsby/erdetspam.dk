@use('App\Design\Palette')
{{-- A table instead of <ol>: Outlook drops or misaligns list numbers. --}}
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 12px 0;">
    @foreach ($steps as $step)
        <tr>
            <td width="46" valign="top" style="padding:0 0 14px 0;">
                @include('mail.partials.dot', ['size' => 32, 'color' => Palette::hex('brand'), 'text' => $loop->iteration, 'fontSize' => 18])
            </td>
            <td valign="top" style="padding:2px 0 14px 0; color:{{ Palette::hex('ink') }}; font-family:Arial, Helvetica, sans-serif; font-size:18px; line-height:28px;">{{ $step }}</td>
        </tr>
    @endforeach
</table>
