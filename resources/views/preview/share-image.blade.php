@php
    $color = fn (string $name): string => config("design.colors.$name.hex");
    $image = config('seo.share_image');
@endphp

<!DOCTYPE html>
<html lang="da">
<head>
    <meta charset="utf-8">
    <title>Delingsbillede</title>
    @fonts
</head>
{{-- Fixed pixel sizes on purpose: the page is photographed at exactly this size, never read on a screen. --}}
<body style="margin:0; width:{{ $image['width'] }}px; height:{{ $image['height'] }}px; overflow:hidden; position:relative; background:{{ $color('page') }}; color:{{ $color('ink') }}; font-family:'Atkinson Hyperlegible', sans-serif;">
    <div style="position:absolute; right:-150px; top:-60px; width:560px; height:560px; border-radius:50%; background:{{ $color('brand-wash') }};"></div>
    <div style="position:absolute; right:60px; top:150px; width:300px; height:300px; border-radius:50%; background:{{ $color('brand') }}; color:{{ $color('white') }}; display:flex; align-items:center; justify-content:center;">
        <x-ui.icon name="mail-question" style="width:168px; height:168px;" />
    </div>

    <div style="position:absolute; left:88px; top:0; bottom:0; width:640px; display:flex; flex-direction:column; justify-content:center;">
        <p style="margin:0 0 28px; font-size:40px; font-weight:700; letter-spacing:-0.01em;">erdetspam.dk</p>
        <h1 style="margin:0; font-size:92px; line-height:1.04; font-weight:700; letter-spacing:-0.02em;">Er du i tvivl om en mail?</h1>
    </div>
</body>
</html>
