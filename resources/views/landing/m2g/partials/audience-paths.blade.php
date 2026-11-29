{{-- Paths merged into path-gate hero (v2 UX). Keep partial for compact embeds. --}}
@php
    $compact = !empty($compact);
    $coursesUrl = Route::has('public.courses') ? route('public.courses') : url('/courses');
    $contactUrl = Route::has('public.contact') ? route('public.contact') : url('/contact');
@endphp
@if($compact)
<div class="m2g-gate__panels" style="min-height:auto;padding:0">
    <a href="{{ $coursesUrl }}" class="m2g-gate__panel m2g-gate__panel--rec" style="min-height:200px">
        <h2>{{ __('public.path_recorded_title') }}</h2>
        <p>{{ __('public.path_recorded_desc') }}</p>
    </a>
    <a href="{{ $contactUrl }}" class="m2g-gate__panel m2g-gate__panel--live" style="min-height:200px">
        <h2>{{ __('public.path_live_title') }}</h2>
        <p>{{ __('public.path_live_desc') }}</p>
    </a>
</div>
@endif
