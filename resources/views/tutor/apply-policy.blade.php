@php
    $brand = config('app.name');
    $tp = fn (string $key) => __('teacher_policy.'.$key);
@endphp
@extends('tutor.layouts.apply-m2g')

@section('title', $tp('page_title'))
@section('step', '2')

@section('content')
<span class="m2g-reg-card__eyebrow"><i class="fas fa-file-signature"></i> الخطوة ٢ — السياسة</span>
<h1>{{ $tp('page_title') }}</h1>
<p class="m2g-reg-card__lead">مرحباً {{ $user->name }}. {{ $tp('intro') }} {{ $tp('intro_commit') }}</p>

<div style="border:1px solid var(--line);border-radius:16px;padding:18px 20px;max-height:50vh;overflow-y:auto;margin:18px 0 20px;background:var(--soft)">
    @foreach($sections as $section)
        <div style="padding-bottom:14px;margin-bottom:14px;border-bottom:1px solid var(--line)">
            <h2 style="font-size:1rem;font-weight:800;margin:0 0 6px;color:var(--ink)">
                <i class="fas fa-{{ $section['icon'] ?? 'circle' }}" style="color:var(--teal);font-size:.85rem"></i>
                {{ $section['title'] }}
            </h2>
            @if(!empty($section['body']))
                <p style="font-size:.9rem;line-height:1.8;color:var(--muted);margin:0 0 6px">{{ $section['body'] }}</p>
            @endif
            @if(!empty($section['items']))
                <ul style="font-size:.88rem;line-height:1.8;color:var(--muted);margin:0 0 6px;padding-inline-start:1.2rem">
                    @foreach($section['items'] as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            @endif
            @if(!empty($section['footer']))
                <p style="font-size:.8rem;color:var(--muted);margin:6px 0 0">{{ $section['footer'] }}</p>
            @endif
        </div>
    @endforeach
</div>

<form method="POST" action="{{ route('tutor.apply.policy.accept') }}">
    @csrf
    <p style="font-size:.92rem;font-weight:800;color:var(--ink);margin:0 0 12px">{{ $tp('ack_body') }}</p>
    <label style="display:flex;align-items:flex-start;gap:10px;cursor:pointer;font-size:.9rem;line-height:1.7;color:var(--ink);margin-bottom:18px">
        <input type="hidden" name="policy_agreed" value="0">
        <input type="checkbox" name="policy_agreed" value="1" required style="margin-top:6px;accent-color:var(--ink)">
        <span>أقر أنني قرأت سياسة انضمام المعلمين على {{ $brand }} وأتعهد بالالتزام بجميع بنودها.</span>
    </label>
    <div class="m2g-reg-actions">
        <button type="submit" class="m2g-reg-submit">
            <span>أوافق وأكمل إعداد حسابي</span>
            <i class="fas fa-arrow-left"></i>
        </button>
    </div>
</form>

<p class="m2g-reg-foot">
    <a href="{{ route('tutor.policy') }}" target="_blank" rel="noopener">فتح السياسة في صفحة كاملة</a>
</p>
@endsection
