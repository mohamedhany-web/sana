{{-- SEO Meta Tags Component — math2go --}}
@php
    $title       = $title       ?? 'math2go — منصة تأهيل المعلمين للعمل أونلاين باحتراف';
    $description = $description ?? 'math2go منصة عربية متخصصة في تأهيل وتطوير المعلمين للعمل أونلاين — تدريب تطبيقي، أدوات AI للتحضير، مناهج جاهزة، وبناء بروفايل يفتح فرص عمل حقيقية.';
    $keywords    = $keywords    ?? 'تأهيل المعلمين, تدريب المعلمين أونلاين, أدوات AI للمعلم, مولد خطة الدرس, بناء بروفايل المعلم, توظيف المعلمين, دبلومات تعليمية, مناهج تفاعلية, math2go';
    $image       = $image       ?? public_static_url('images/og-image.jpg');
    $imageAlt    = $imageAlt    ?? $title;
    $url         = $url         ?? url()->current();
    $type        = $type        ?? 'website';
    $locale      = app()->getLocale();
    $ogLocale    = in_array($locale, ['ar', 'ar_SA'], true) ? 'ar_SA' : 'en_US';
    $ogLocaleAlt = in_array($locale, ['ar', 'ar_SA'], true) ? 'en_US' : 'ar_SA';
    $langCode    = in_array($locale, ['ar', 'ar_SA'], true) ? 'Arabic' : 'English';
@endphp

<!-- ═══ Primary Meta Tags ═══ -->
<title>{{ $title }}</title>
<meta name="title"          content="{{ $title }}">
<meta name="description"    content="{{ $description }}">
<meta name="keywords"       content="{{ $keywords }}">
<meta name="author"         content="math2go">
<meta name="robots"         content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
<meta name="language"       content="{{ $langCode }}">
<meta name="revisit-after"  content="7 days">
<meta name="rating"         content="general">

<!-- ═══ Canonical URL ═══ -->
<link rel="canonical" href="{{ $url }}">

<!-- ═══ Open Graph / Facebook ═══ -->
<meta property="og:type"              content="{{ $type }}">
<meta property="og:url"               content="{{ $url }}">
<meta property="og:title"             content="{{ $title }}">
<meta property="og:description"       content="{{ $description }}">
<meta property="og:image"             content="{{ $image }}">
<meta property="og:image:alt"         content="{{ $imageAlt }}">
<meta property="og:image:width"       content="1200">
<meta property="og:image:height"      content="630">
<meta property="og:locale"            content="{{ $ogLocale }}">
<meta property="og:locale:alternate"  content="{{ $ogLocaleAlt }}">
<meta property="og:site_name"         content="math2go">

<!-- ═══ Twitter / X Card ═══ -->
<meta name="twitter:card"        content="summary_large_image">
<meta name="twitter:site"        content="@math2go">
<meta name="twitter:creator"     content="@math2go">
<meta name="twitter:url"         content="{{ $url }}">
<meta name="twitter:title"       content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image"       content="{{ $image }}">
<meta name="twitter:image:alt"   content="{{ $imageAlt }}">
