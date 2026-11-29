@php
    $active = $active ?? 'recorded'; // recorded | live_1to1 | live_group
@endphp
<nav class="m2g-pathsw" aria-label="{{ __('public.catalog_path_switcher_aria') }}">
    <a
        href="{{ route('public.courses') }}"
        class="m2g-pathsw__item m2g-pathsw__item--rec{{ $active === 'recorded' ? ' is-active' : '' }}"
    >
        <span class="m2g-pathsw__icon" aria-hidden="true"><i class="fas fa-play"></i></span>
        <span class="m2g-pathsw__copy">
            <strong>{{ __('public.catalog_path_recorded') }}</strong>
            <small>{{ __('public.catalog_path_recorded_hint') }}</small>
        </span>
    </a>

    <a
        href="{{ \App\Support\Math2goBrand::liveInstructorsUrl('one_to_one') }}"
        class="m2g-pathsw__item m2g-pathsw__item--one{{ $active === 'live_1to1' ? ' is-active' : '' }}"
    >
        <span class="m2g-pathsw__icon" aria-hidden="true"><i class="fas fa-user"></i></span>
        <span class="m2g-pathsw__copy">
            <strong>{{ __('public.catalog_path_live_1to1') }}</strong>
            <small>{{ __('public.catalog_path_live_1to1_hint') }}</small>
        </span>
    </a>

    <a
        href="{{ \App\Support\Math2goBrand::liveInstructorsUrl('small_group') }}"
        class="m2g-pathsw__item m2g-pathsw__item--group{{ $active === 'live_group' ? ' is-active' : '' }}"
    >
        <span class="m2g-pathsw__icon" aria-hidden="true"><i class="fas fa-users"></i></span>
        <span class="m2g-pathsw__copy">
            <strong>{{ __('public.catalog_path_live_group') }}</strong>
            <small>{{ __('public.catalog_path_live_group_hint') }}</small>
        </span>
    </a>
</nav>
