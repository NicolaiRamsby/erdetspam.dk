@use('App\Design\Palette')
@if ($subject || $sender)
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 26px 0;">
        <tr>
            <td style="padding:14px 20px; background-color:{{ Palette::hex('page') }}; border-radius:20px; color:{{ Palette::hex('ink') }}; font-family:Arial, Helvetica, sans-serif; font-size:18px; line-height:28px; word-break:break-word; overflow-wrap:anywhere;">
                <div style="font-weight:bold;">Mailen, vi har kigget på:</div>
                @if ($subject)
                    <div>Emne: "{{ $subject }}"</div>
                @endif
                @if ($sender)
                    <div>Afsender: {{ $sender }}</div>
                @endif
            </td>
        </tr>
    </table>
@endif
