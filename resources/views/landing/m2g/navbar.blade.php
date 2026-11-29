@php
    $brand = config('app.name');
    $logoHeader = \App\Support\Math2goBrand::picture('logo_header_webp', 'logo_header_png');
    $cta = \App\Support\PublicSiteCta::payload();
    $onContact = request()->routeIs('public.contact', 'public.contact.*');
    $onHowItWorks = request()->routeIs('public.how_it_works');
    $onHome = request()->routeIs('home');
    $familiesActive = ! $onHome && ! $onContact && ! $onHowItWorks && request()->routeIs(
        'public.courses',
        'public.courses.*',
        'public.pricing',
        'public.instructors.index',
        'public.instructors.show',
        'public.certificates',
    );
@endphp
<header id="m2g-pub-nav" class="m2g-pub-nav is-solid">
    <div class="m2g-pub-container">
        <div class="m2g-pub-nav__inner">
            <a href="{{ route('home') }}" class="m2g-pub-nav__brand" aria-label="{{ $brand }}">
                <picture class="m2g-pub-nav__logo-picture">
                    @if(!empty($logoHeader['webp']))
                        <source type="image/webp" srcset="{{ $logoHeader['webp'] }}">
                    @endif
                    <img
                        src="{{ $logoHeader['png'] ?? \App\Support\Math2goBrand::assetUrl('favicon_master') }}"
                        alt="{{ $brand }}"
                        class="m2g-pub-nav__logo-img m2g-pub-nav__logo-img--header"
                        width="2070"
                        height="760"
                        decoding="async"
                    >
                </picture>
            </a>

            <nav class="m2g-pub-nav__links" aria-label="{{ __('landing.nav.mobile_menu') }}">
                <a href="{{ route('home') }}" class="{{ $onHome ? 'is-active' : '' }}">{{ __('public.home') }}</a>
                <a href="{{ route('public.courses') }}" class="{{ request()->routeIs('public.courses', 'public.courses.*') ? 'is-active' : '' }}">{{ __('public.footer_courses') }}</a>
                <a href="{{ \App\Support\Math2goBrand::liveInstructorsUrl('one_to_one') }}" class="{{ request()->routeIs('public.instructors.*') ? 'is-active' : '' }}">{{ __('public.footer_instructors') }}</a>
                <a href="{{ route('public.pricing') }}" class="{{ request()->routeIs('public.pricing') ? 'is-active' : '' }}">{{ __('public.footer_pricing') }}</a>
                <a href="{{ route('public.contact') }}" class="{{ $onContact ? 'is-active' : '' }}">{{ __('public.contact_page_title') }}</a>
            </nav>

            <div class="m2g-pub-nav__actions">
                @include('landing.m2g.partials.lang-toggle')
                @auth
                    <a href="{{ url('/dashboard') }}" class="m2g-pub-nav__login">{{ __('landing.nav.dashboard') }}</a>
                @else
                    <a href="{{ route('login') }}" class="m2g-pub-nav__login">{{ __('landing.nav.login') }}</a>
                    <a href="{{ $cta['assessment_url'] }}" class="m2g-pub-nav__signup">{{ $cta['primary_label'] }}</a>
                @endauth
            </div>

            <div class="m2g-pub-nav__mobile-tools">
                @include('landing.m2g.partials.lang-toggle', ['compact' => true])
                <button type="button" id="m2g-pub-mobile-toggle" class="m2g-pub-nav__burger" aria-expanded="false" aria-controls="m2g-pub-mobile-menu" aria-label="{{ __('public.nav_open_menu') }}">
                    <i class="fas fa-bars" aria-hidden="true"></i>
                </button>
            </div>
        </div>
        <div id="m2g-pub-mobile-menu" class="m2g-pub-nav__mobile" aria-hidden="true">
            <a href="{{ route('home') }}" class="{{ $onHome ? 'is-active' : '' }}">{{ __('public.home') }}</a>
            <a href="{{ route('public.courses') }}" class="{{ request()->routeIs('public.courses', 'public.courses.*') ? 'is-active' : '' }}">{{ __('public.footer_courses') }}</a>
            <a href="{{ \App\Support\Math2goBrand::liveInstructorsUrl('one_to_one') }}" class="{{ request()->routeIs('public.instructors.*') ? 'is-active' : '' }}">{{ __('public.footer_instructors') }}</a>
            <a href="{{ route('public.pricing') }}" class="{{ request()->routeIs('public.pricing') ? 'is-active' : '' }}">{{ __('public.footer_pricing') }}</a>
            <a href="{{ route('public.contact') }}" class="{{ $onContact ? 'is-active' : '' }}">{{ __('public.contact_page_title') }}</a>
            @guest
                <a href="{{ route('login') }}">{{ __('landing.nav.login') }}</a>
                <a href="{{ $cta['assessment_url'] }}" class="m2g-pub-nav__signup m2g-pub-nav__signup--block">{{ $cta['primary_label'] }}</a>
                <a href="{{ $cta['whatsapp_url'] }}" @if($cta['has_whatsapp']) target="_blank" rel="noopener noreferrer" @endif class="m2g-pub-nav__signup m2g-pub-nav__signup--block m2g-pub-nav__signup--wa">{{ $cta['secondary_label'] }}</a>
            @else
                <a href="{{ url('/dashboard') }}">{{ __('landing.nav.dashboard') }}</a>
            @endguest
        </div>
    </div>
</header>
<div id="m2g-pub-mobile-backdrop" class="m2g-pub-nav__backdrop" aria-hidden="true"></div>
