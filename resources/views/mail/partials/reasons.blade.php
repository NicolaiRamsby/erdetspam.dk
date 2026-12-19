@use('App\Design\Palette')
@php
    $text = 'color:'.Palette::hex('ink').'; font-family:Arial, Helvetica, sans-serif; font-size:18px; line-height:28px;';
@endphp
@if ($reasons !== [])
    <h2 style="margin:0 0 14px 0; font-size:22px; line-height:30px; color:{{ Palette::hex('ink') }};">Derfor vurderer vi sådan</h2>
    @if (count($reasons) === 1)
        {{-- A single reason is a sentence, not a list. --}}
        <p style="margin:0 0 {{ $sourceNote ? 14 : 26 }}px 0; {{ $text }}">{{ $reasons[0] }}</p>
    @else
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 {{ $sourceNote ? 2 : 14 }}px 0;">
            @foreach ($reasons as $reason)
                <tr>
                    <td width="24" valign="top" style="padding:0 0 12px 0; {{ $text }} font-weight:bold;">&bull;</td>
                    <td valign="top" style="padding:0 0 12px 0; {{ $text }}">{{ $reason }}</td>
                </tr>
            @endforeach
        </table>
    @endif
    @if ($sourceNote)
        {{-- Same size and colour as the reasons: the list's owner requires that it is easy to see. --}}
        <p style="margin:0 0 26px 0; {{ $text }}">{{ $sourceNote }}</p>
    @endif
@endif
