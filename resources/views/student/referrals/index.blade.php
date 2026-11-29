@extends('layouts.app')

@section('title', __('student.referrals_title') . ' - ' . config('app.name', 'math2go'))

@push('styles')
@include('dashboard.partials.m2g-app-theme')
@endpush

@section('content')
<div class="m2g-app-dash">

    <header class="m2g-app-page-head">
        <div>
            <h1 class="m2g-app-page-head__title">{{ __('student.referrals_title') }}</h1>
            <p class="m2g-app-page-head__sub">{{ __('student.referrals_subtitle') }}</p>
        </div>
    </header>

    <div class="m2g-app-stats-row">
        <div class="m2g-app-stat-pill">
            <span class="m2g-app-stat-pill__icon m2g-app-stat-pill__icon--purple" aria-hidden="true">
                <i class="fas fa-user-friends"></i>
            </span>
            <div class="m2g-app-stat-pill__body">
                <strong>{{ number_format($stats['total_referrals']) }}</strong>
                <span>{{ __('student.total_referrals') }}</span>
            </div>
        </div>
        <div class="m2g-app-stat-pill">
            <span class="m2g-app-stat-pill__icon m2g-app-stat-pill__icon--green" aria-hidden="true">
                <i class="fas fa-check-circle"></i>
            </span>
            <div class="m2g-app-stat-pill__body">
                <strong>{{ number_format($stats['completed_referrals']) }}</strong>
                <span>{{ __('student.completed_referrals') }}</span>
            </div>
        </div>
        <div class="m2g-app-stat-pill">
            <span class="m2g-app-stat-pill__icon m2g-app-stat-pill__icon--amber" aria-hidden="true">
                <i class="fas fa-hourglass-half"></i>
            </span>
            <div class="m2g-app-stat-pill__body">
                <strong>{{ number_format($stats['pending_referrals']) }}</strong>
                <span>{{ __('student.pending_referrals') }}</span>
            </div>
        </div>
        <div class="m2g-app-stat-pill">
            <span class="m2g-app-stat-pill__icon m2g-app-stat-pill__icon--gold" aria-hidden="true">
                <i class="fas fa-gift"></i>
            </span>
            <div class="m2g-app-stat-pill__body">
                <strong>{{ number_format($stats['total_rewards'], 0) }}</strong>
                <span>{{ __('إجمالي المكافآت') }}</span>
            </div>
        </div>
    </div>

    @if($activeProgram)
        <div class="m2g-app-alert m2g-app-alert--info">
            <i class="fas fa-gift ml-2"></i>
            <strong>{{ __('برنامج:') }} {{ $activeProgram->name }}</strong>
            — خصم للصديق:
            @if($activeProgram->discount_type === 'percentage')
                {{ rtrim(rtrim(number_format($activeProgram->discount_value, 2), '0'), '.') }}%
            @else
                {{ number_format($activeProgram->discount_value, 2) }} {{ __('public.currency') }}
            @endif
            · مكافأتك عند اكتمال الطلب حسب قواعد البرنامج
        </div>
    @else
        <div class="m2g-app-alert m2g-app-alert--warning">
            <i class="fas fa-exclamation-triangle ml-2"></i>
            لا يوجد برنامج إحالات نشط حالياً. يمكنك نسخ رابطك، لكن لن تُسجَّل إحالات أو مكافآت حتى يفعّل المشرف برنامجاً.
        </div>
    @endif

    <div class="m2g-app-referral-banner">
        <h2 class="m2g-app-page-head__title" style="font-size:1.15rem;margin:0;">{{ __('كود الإحالة الخاص بك') }}</h2>
        <p class="m2g-app-page-head__sub" style="margin-top:6px;">{{ __('شارك الكود أو الرابط واحصل على مكافآت') }}</p>
        <div class="m2g-app-referral-banner__code">{{ $referralCode }}</div>
        <div class="m2g-app-referral-field">
            <button type="button" onclick="copyReferralCode('{{ $referralCode }}')" class="m2g-app-referral-btn">
                <i class="fas fa-copy"></i> نسخ الكود
            </button>
        </div>
        <p class="m2g-app-page-head__sub" style="margin-top:16px;margin-bottom:6px;">{{ __('رابط الإحالة') }}</p>
        <div class="m2g-app-referral-field">
            <input type="text" id="referralLink" value="{{ $referralLink }}" readonly>
            <button type="button" onclick="copyReferralLink()" class="m2g-app-referral-btn m2g-app-referral-btn--ghost">
                <i class="fas fa-copy"></i> نسخ
            </button>
            <a href="{{ \App\Support\PublicContactInfo::whatsappShareUrl('سجّل في المنصة عبر رابطي واحصل على خصم: ' . $referralLink) }}"
               target="_blank" rel="noopener" class="m2g-app-referral-btn m2g-app-referral-btn--wa">
                <i class="fab fa-whatsapp"></i> واتساب
            </a>
        </div>
    </div>

    <section class="m2g-app-section">
        <div class="m2g-app-panel">
            <div class="m2g-app-panel__head">
                <h3>{{ __('كيف يعمل برنامج الإحالات؟') }}</h3>
            </div>
            <div class="m2g-app-panel__body">
                <div class="m2g-app-steps-grid">
                    <div class="m2g-app-step-card">
                        <h4>1) شارك كود الإحالة</h4>
                        <p>{{ __('انسخ كود الإحالة أو الرابط وشاركه مع أصدقائك.') }}</p>
                    </div>
                    <div class="m2g-app-step-card">
                        <h4>2) صديقك يسجّل</h4>
                        <p>{{ __('يفتح') }} <code>/register?ref=كودك</code> {{ __('ويكمل التسجيل.') }}</p>
                    </div>
                    <div class="m2g-app-step-card">
                        <h4>3) اكتمال الإحالة</h4>
                        <p>{{ __('عند اعتماد أول طلب شراء للمدعو تُسجَّل الإحالة وتظهر مكافأتك.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="m2g-app-section">
        <div class="m2g-app-panel">
            <div class="m2g-app-panel__head">
                <h3><i class="fas fa-list ml-1"></i> {{ __('قائمة الإحالات') }}</h3>
            </div>

            @if($referrals->count() > 0)
                <div class="m2g-app-table-wrap">
                    <table class="m2g-app-table">
                        <thead>
                            <tr>
                                <th>{{ __('المستخدم المحال') }}</th>
                                <th>{{ __('التاريخ') }}</th>
                                <th>{{ __('الحالة') }}</th>
                                <th>{{ __('الخصم') }}</th>
                                <th>{{ __('المكافأة') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($referrals as $referral)
                                <tr>
                                    <td>
                                        <strong>{{ $referral->referred->name ?? __('غير معروف') }}</strong>
                                        <div class="text-xs text-slate-400">{{ $referral->referred->phone ?? '—' }}</div>
                                    </td>
                                    <td>{{ $referral->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="m2g-app-badge {{ $referral->status == 'completed' ? 'm2g-app-badge--approved' : ($referral->status == 'pending' ? 'm2g-app-badge--pending' : 'm2g-app-badge--rejected') }}">
                                            @if($referral->status == 'completed') {{ __('مكتملة') }}
                                            @elseif($referral->status == 'pending') {{ __('قيد الانتظار') }}
                                            @else {{ __('ملغاة') }}
                                            @endif
                                        </span>
                                    </td>
                                    <td>{{ number_format($referral->discount_amount ?? 0, 2) }} {{ __('public.currency') }}</td>
                                    <td style="color:#059669;font-weight:900;">{{ number_format($referral->reward_amount ?? 0, 2) }} {{ __('public.currency') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($referrals->hasPages())
                    <div class="m2g-app-pagination">{{ $referrals->links() }}</div>
                @endif
            @else
                <div class="m2g-app-empty" style="box-shadow:none;border:none;">
                    <div class="m2g-app-empty__icon"><i class="fas fa-user-friends"></i></div>
                    <h3>{{ __('لا توجد إحالات حتى الآن') }}</h3>
                    <p>{{ __('ابدأ بمشاركة كود الإحالة مع أصدقائك واحصل على مكافآت.') }}</p>
                </div>
            @endif
        </div>
    </section>
</div>

<div id="referral-toast" class="fixed top-4 left-4 rtl:left-auto rtl:right-4 z-[100] hidden px-4 py-3 rounded-xl bg-emerald-600 text-white text-sm font-semibold shadow-lg max-w-sm" role="status"></div>

<script>
function showReferralToast(msg) {
    var el = document.getElementById('referral-toast');
    if (!el) { alert(msg); return; }
    el.textContent = msg;
    el.classList.remove('hidden');
    clearTimeout(window._refToastT);
    window._refToastT = setTimeout(function() { el.classList.add('hidden'); }, 3200);
}
function copyReferralCode(code) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(code).then(function() {
            showReferralToast('تم نسخ كود الإحالة');
        }).catch(function() { showReferralToast('انسخ الكود يدوياً: ' + code); });
    } else {
        showReferralToast('انسخ الكود يدوياً: ' + code);
    }
}
function copyReferralLink() {
    var link = document.getElementById('referralLink').value;
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(link).then(function() {
            showReferralToast('تم نسخ رابط الإحالة');
        }).catch(function() { showReferralToast('انسخ الرابط يدوياً من الحقل'); });
    } else {
        showReferralToast('انسخ الرابط يدوياً من الحقل');
    }
}
</script>
@endsection
