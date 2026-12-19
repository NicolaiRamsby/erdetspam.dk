{{-- The answer as a badge in the same colours and words as on the site. Without a tone it is a plain headline. --}}
@if ($tone)
    <div style="padding:0 0 10px 0; font-size:18px; line-height:28px; font-weight:bold;">Vores vurdering</div>
    <table role="presentation" cellpadding="0" cellspacing="0" border="0">
        <tr>
            <td style="padding:12px 26px; background-color:{{ $tone['wash'] }}; border:2px solid {{ $tone['ink'] }}; border-radius:32px;">
                <h1 style="margin:0; color:{{ $tone['ink'] }}; font-family:Arial, Helvetica, sans-serif; font-size:26px; line-height:34px; font-weight:bold;">{{ $advice->headline }}</h1>
            </td>
        </tr>
    </table>
@else
    <h1 style="margin:0; font-family:Arial, Helvetica, sans-serif; font-size:30px; line-height:38px; font-weight:bold;">{{ $advice->headline }}</h1>
@endif
