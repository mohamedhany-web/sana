@extends('layouts.app')

@section('title', __('student.play.activities_title'))

@push('styles')
@include('dashboard.partials.m2g-app-theme')
@endpush

@section('content')
<div class="m2g-app-dash">

    <header class="m2g-app-page-head">
        <div>
            <h1 class="m2g-app-page-head__title">{{ __('student.play.activities_title') }}</h1>
            <p class="m2g-app-page-head__sub">{{ __('student.play.activities_sub') }}</p>
        </div>
        <div class="m2g-app-page-head__actions">
            <a href="{{ route('dashboard') }}" class="m2g-app-page-head__btn m2g-app-page-head__btn--ghost">
                <i class="fas fa-home"></i>
                {{ __('student.play.back_dashboard') }}
            </a>
        </div>
    </header>

    @if(empty($tiles))
        <div class="m2g-app-empty">
            <div class="m2g-app-empty__icon"><i class="fas fa-gamepad"></i></div>
            <h3>{{ __('student.play.activities_empty') }}</h3>
        </div>
    @else
        <div class="m2g-app-hub-grid">
            @foreach($tiles as $tile)
                <a href="{{ $tile['url'] }}" class="m2g-app-hub-tile">
                    <span class="m2g-app-hub-tile__emoji">{{ $tile['emoji'] }}</span>
                    <span class="m2g-app-hub-tile__label">{{ $tile['label'] }}</span>
                    <span class="m2g-app-hub-tile__hint">{{ $tile['hint'] }}</span>
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection
