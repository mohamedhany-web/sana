@php
    $cta = $cta ?? \App\Support\PublicSiteCta::payload();
    $size = $size ?? 'lg';
    $hero = !empty($hero);
    $primaryLabel = $hero ? $cta['primary_label_hero'] : $cta['primary_label'];
    $sizeClass = $size === 'lg' ? ' m2g-pub-btn--lg' : '';
    $waExternal = $cta['has_whatsapp'];
@endphp
<div class="m2g-pub-site-cta {{ $class ?? '' }}">
    <a href="{{ $cta['assessment_url'] }}" class="m2g-pub-btn m2g-pub-btn--yellow{{ $sizeClass }}">
        <i class="fas fa-clipboard-check"></i> {{ $primaryLabel }}
    </a>
    <a href="{{ $cta['whatsapp_url'] }}" @if($waExternal) target="_blank" rel="noopener noreferrer" @endif class="m2g-pub-btn m2g-pub-btn--wa{{ $sizeClass }}">
        <i class="fab fa-whatsapp"></i> {{ $cta['secondary_label'] }}
    </a>
</div>
