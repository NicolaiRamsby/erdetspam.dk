{{--
    A coloured circle with one character in it: the mail's stand-in for an icon. A table cell,
    because Outlook ignores width and height on a div (there it shows as a square).
--}}
<table role="presentation" cellpadding="0" cellspacing="0" border="0">
    <tr>
        <td width="{{ $size }}" height="{{ $size }}" align="center" valign="middle" bgcolor="{{ $color }}" style="width:{{ $size }}px; height:{{ $size }}px; border-radius:{{ $size / 2 }}px; background-color:{{ $color }}; color:#FFFFFF; font-family:Arial, Helvetica, sans-serif; font-size:{{ $fontSize }}px; line-height:{{ $size }}px; font-weight:bold; text-align:center;">{{ $text }}</td>
    </tr>
</table>
