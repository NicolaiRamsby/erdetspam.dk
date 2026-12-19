@props(['title', 'description'])

@php
    $image = config('seo.share_image');
@endphp

<link rel="canonical" href="{{ url()->current() }}">

<meta property="og:type" content="website">
<meta property="og:site_name" content="erdetspam.dk">
<meta property="og:locale" content="da_DK">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ url($image['path']) }}">
<meta property="og:image:width" content="{{ $image['width'] }}">
<meta property="og:image:height" content="{{ $image['height'] }}">
<meta property="og:image:alt" content="{{ $image['alt'] }}">
<meta name="twitter:card" content="summary_large_image">

<link rel="icon" href="{{ url('favicon.ico') }}" sizes="32x32">
<link rel="icon" href="{{ url('favicon.svg') }}" type="image/svg+xml">
<link rel="apple-touch-icon" href="{{ url('apple-touch-icon.png') }}">
