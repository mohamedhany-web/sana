{{-- Math2go tab icons from brand pack --}}
@php
    $fav32 = \App\Support\Math2goBrand::assetUrl('favicon_32') ?? asset('favicon-32x32.png');
    $fav16 = \App\Support\Math2goBrand::assetUrl('favicon_16') ?? $fav32;
    $apple = \App\Support\Math2goBrand::assetUrl('apple_touch') ?? asset('apple-touch-icon.png');
    $master = \App\Support\Math2goBrand::assetUrl('favicon_master') ?? $fav32;
@endphp
<link rel="icon" type="image/png" sizes="32x32" href="{{ $fav32 }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ $fav16 }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ $apple }}">
<link rel="shortcut icon" href="{{ $master }}">
<meta name="theme-color" content="{{ config('brand.colors.purple_dark', '#2A1050') }}">
