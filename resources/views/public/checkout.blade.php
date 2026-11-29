@php
    $locale = app()->getLocale();
    $isRtl = ($htmlDir ?? 'rtl') === 'rtl';
    $brand = config('brand.name', config('app.name', 'math2go'));
    $tr = fn (string $key) => str_replace(':brand', $brand, __('m2g_home.'.$key));
    $itemTitle = isset($course) ? ($course->title ?? __('الكورس')) : (isset($learningPath) ? ($learningPath->name ?? __('الطلب')) : __('الطلب'));
    $thumbUrl = null;
    if (isset($course) && ($course->thumbnail ?? null)) {
        $thumbUrl = public_storage_url($course->thumbnail);
    }
    $platformLogoUrl = $platformLogoUrl ?? \App\Services\AdminPanelBranding::logoPublicUrl();
    $appName = $brand;
    $baseCoursePrice = isset($course) ? (float) $course->effectivePurchasePrice() : (float) (isset($learningPath) ? ($learningPath->price ?? 0) : 0);
    $studentBal = isset($studentWalletBalance) ? (float) $studentWalletBalance : 0;
    $checkoutHasWalletBalance = isset($course) && $studentBal > 0;
    $wallets = $wallets ?? collect();
    $backUrl = isset($course)
        ? route('public.course.show', $course->id)
        : (isset($learningPath) ? route('public.courses') : route('public.courses'));
    $formAction = isset($course)
        ? route('public.course.checkout.complete', $course->id)
        : (isset($learningPath) ? route('public.learning-path.checkout.complete', Str::slug($learningPath->name)) : '#');
@endphp
<!DOCTYPE html>
<html lang="{{ $htmlLang ?? 'ar' }}" dir="{{ $htmlDir ?? 'rtl' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <title>{{ __('public.checkout_page_label') }} - {{ $itemTitle }} - {{ $appName }}</title>
    <meta name="theme-color" content="#2A1050">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('partials.favicon-links')
    @include('partials.thmanyah-fonts')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @include('partials.rtl-base')
    @include('landing.m2g.theme')
    @include('landing.m2g.checkout-theme')
    <style>[x-cloak]{display:none!important}</style>
</head>
<body class="m2g-pub-home m2g-checkout"
      x-data="{
          isSubmitting: false,
          paymentMethod: 'bank_transfer',
          walletId: '{{ old('wallet_id', $wallets->first()->id ?? '') }}',
          proofName: ''
      }">

<div id="m2g-pub-scroll-progress"></div>
@include('landing.m2g.navbar')

<main class="m2g-ck">
    <div class="m2g-ck__wrap">
        <nav class="m2g-ck__crumb" aria-label="{{ __('public.breadcrumb_aria') }}">
            <a href="{{ route('home') }}">{{ $tr('nav.home') }}</a>
            <i class="fas fa-chevron-{{ $isRtl ? 'left' : 'right' }}"></i>
            <a href="{{ route('public.courses') }}">{{ __('public.courses') }}</a>
            @if(isset($course))
                <i class="fas fa-chevron-{{ $isRtl ? 'left' : 'right' }}"></i>
                <a href="{{ route('public.course.show', $course->id) }}">{{ Str::limit($course->title ?? '', 28) }}</a>
            @endif
            <i class="fas fa-chevron-{{ $isRtl ? 'left' : 'right' }}"></i>
            <span>{{ __('public.checkout_breadcrumb_current') }}</span>
        </nav>

        <header class="m2g-ck__head">
            <span class="m2g-ck__eyebrow"><i class="fas fa-shield-halved"></i> {{ __('دفع يدوي آمن') }}</span>
            <h1 class="m2g-ck__title">{{ __('إتمام الشراء') }}</h1>
            <p class="m2g-ck__sub">
                {{ __('حوّل المبلغ إلى أحد الحسابات، ارفع إيصال التحويل، وبعد موافقة الإدارة يُفعَّل وصولك مباشرة.') }}
                <strong>{{ $itemTitle }}</strong>
            </p>

            <div class="m2g-ck__steps" aria-label="{{ __('public.checkout_steps_label') }}">
                <div class="m2g-ck__step is-done">
                    <span class="m2g-ck__step-num"><i class="fas fa-check"></i></span>
                    <div>
                        <p>{{ __('public.checkout_step_1_title') }}</p>
                        <span>{{ __('public.checkout_step_1_desc') }}</span>
                    </div>
                </div>
                <div class="m2g-ck__step is-active">
                    <span class="m2g-ck__step-num">2</span>
                    <div>
                        <p>{{ __('public.checkout_step_2_title') }}</p>
                        <span>{{ __('رفع الإيصال') }}</span>
                    </div>
                </div>
                <div class="m2g-ck__step">
                    <span class="m2g-ck__step-num">3</span>
                    <div>
                        <p>{{ __('public.checkout_step_3_title') }}</p>
                        <span>{{ __('تفعيل بعد الموافقة') }}</span>
                    </div>
                </div>
            </div>
        </header>

        <div class="m2g-ck__grid">
            <section class="m2g-ck__panel">
                <div class="m2g-ck__panel-head">
                    <span class="m2g-ck__panel-icon"><i class="fas fa-university"></i></span>
                    <div>
                        <h2>{{ __('تفاصيل التحويل') }}</h2>
                        <p>{{ __('اختر حساب الاستلام، ثم ارفع صورة إيصال التحويل ليصل الطلب للإدارة.') }}</p>
                    </div>
                </div>

                @if(session('error'))
                    <div class="m2g-ck__alert m2g-ck__alert--error"><i class="fas fa-exclamation-circle"></i><p>{{ session('error') }}</p></div>
                @endif
                @if($errors->any())
                    <div class="m2g-ck__alert m2g-ck__alert--error">
                        <i class="fas fa-exclamation-circle"></i>
                        <ul class="m-0 ps-4 list-disc space-y-1">
                            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                        </ul>
                    </div>
                @endif
                @if(session('success'))
                    <div class="m2g-ck__alert m2g-ck__alert--success"><i class="fas fa-check-circle"></i><p>{{ session('success') }}</p></div>
                @endif
                @if(session('info'))
                    <div class="m2g-ck__alert m2g-ck__alert--info"><i class="fas fa-info-circle"></i><p>{{ session('info') }}</p></div>
                @endif

                @if(isset($course))
                    <div class="m2g-ck__discount"
                         id="checkout-discount-panel"
                         data-quote-url="{{ route('public.course.checkout.quote', $course->id) }}"
                         data-has-wallet="{{ $checkoutHasWalletBalance ? '1' : '0' }}">
                        <h3><i class="fas fa-tags"></i> {{ $checkoutHasWalletBalance ? __('كوبون ورصيد المحفظة') : __('كوبون الخصم') }}</h3>
                        <p>
                            @if($checkoutHasWalletBalance)
                                {{ __('أدخل كوبوناً صالحاً و/أو استخدم جزءاً من رصيد محفظتك، ثم اضغط تحديث السعر.') }}
                            @else
                                {{ __('إن كان لديك كوبون خصم، أدخله ثم حدّث السعر قبل إرسال الطلب.') }}
                            @endif
                        </p>
                        @if($checkoutHasWalletBalance)
                            <p style="margin:-4px 0 12px;font-size:.78rem;font-weight:800;color:#0B6E99">
                                {{ __('رصيدك الحالي:') }} {{ number_format($studentBal, 2) }} {{ __('public.currency') }}
                            </p>
                        @endif
                        <div class="m2g-ck__discount-grid {{ $checkoutHasWalletBalance ? 'is-split' : '' }}">
                            <div class="m2g-ck__field" style="margin:0">
                                <label class="m2g-ck__label" for="checkout_coupon_code">{{ __('كود الكوبون') }}</label>
                                <input type="text" id="checkout_coupon_code" dir="ltr" autocomplete="off"
                                       class="m2g-ck__input uppercase font-mono text-sm"
                                       placeholder="{{ __('مثال: SAVE10') }}">
                            </div>
                            @if($checkoutHasWalletBalance)
                                <div class="m2g-ck__field" style="margin:0">
                                    <label class="m2g-ck__label" for="checkout_wallet_credit">{{ __('مبلغ من المحفظة') }}</label>
                                    <input type="number" id="checkout_wallet_credit" step="0.01" min="0" value="0"
                                           max="{{ max(0, $studentBal) }}" class="m2g-ck__input">
                                </div>
                            @endif
                        </div>
                        <div class="m2g-ck__actions" style="margin-top:12px">
                            <button type="button" id="checkout_apply_pricing" class="m2g-ck__btn m2g-ck__btn--soft">
                                <i class="fas fa-rotate"></i> {{ __('تحديث السعر') }}
                            </button>
                            <span id="checkout_pricing_msg" class="m2g-ck-hide" style="align-self:center;font-size:.82rem;font-weight:700"></span>
                        </div>
                    </div>
                @endif

                <div class="m2g-ck__alert m2g-ck__alert--info">
                    <i class="fas fa-circle-info"></i>
                    <div>
                        <strong style="display:block;margin-bottom:2px">{{ __('الدفع يدوي بالكامل') }}</strong>
                        {{ __('بعد رفع الإيصال يظهر طلبك للإدارة. عند الموافقة تُنشأ الفاتورة ويُفعَّل الكورس فوراً.') }}
                    </div>
                </div>

                <form action="{{ $formAction }}" method="POST" enctype="multipart/form-data"
                      id="manual-checkout-form"
                      @submit="isSubmitting = true">
                    @csrf
                    @if(isset($course))
                        <input type="hidden" name="coupon_code" id="form_coupon_code" value="{{ old('coupon_code', '') }}">
                        <input type="hidden" name="wallet_credit" id="form_wallet_credit" value="{{ old('wallet_credit', '0') }}">
                    @endif

                    <div class="m2g-ck__field">
                        <label class="m2g-ck__label" for="payment_method">{{ __('طريقة الدفع') }}</label>
                        <select name="payment_method" id="payment_method" class="m2g-ck__select" x-model="paymentMethod" required>
                            <option value="bank_transfer">{{ __('تحويل بنكي / محفظة') }}</option>
                            <option value="cash">{{ __('دفع نقدي') }}</option>
                            <option value="other">{{ __('طريقة أخرى') }}</option>
                        </select>
                    </div>

                    <div x-show="paymentMethod === 'bank_transfer'" x-cloak>
                        <div class="m2g-ck__field">
                            <label class="m2g-ck__label">{{ __('اختر حساب التحويل') }}</label>
                            @if($wallets->isEmpty())
                                <div class="m2g-ck__alert m2g-ck__alert--error" style="margin:0">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    <p>{{ __('لا توجد حسابات تحويل مفعّلة حالياً. تواصل مع الدعم.') }}</p>
                                </div>
                            @else
                                <div class="m2g-ck__wallets" role="radiogroup" aria-label="{{ __('حسابات التحويل') }}">
                                    @foreach($wallets as $wallet)
                                        <label class="m2g-ck__wallet" :class="{ 'is-selected': walletId == '{{ $wallet->id }}' }">
                                            <input type="radio" name="wallet_id" value="{{ $wallet->id }}"
                                                   x-model="walletId"
                                                   :disabled="paymentMethod !== 'bank_transfer'"
                                                   @checked((string) old('wallet_id', $wallets->first()->id) === (string) $wallet->id)>
                                            <span class="m2g-ck__wallet-check"><i class="fas fa-check"></i></span>
                                            <p class="m2g-ck__wallet-type">{{ \App\Models\Wallet::typeLabel($wallet->type) }}</p>
                                            <p class="m2g-ck__wallet-name">{{ $wallet->name ?: \App\Models\Wallet::typeLabel($wallet->type) }}</p>
                                            @if($wallet->account_number)
                                                <p class="m2g-ck__wallet-acc">{{ $wallet->account_number }}</p>
                                            @endif
                                            @if($wallet->bank_name || $wallet->account_holder)
                                                <p class="m2g-ck__wallet-meta">
                                                    {{ collect([$wallet->bank_name, $wallet->account_holder ? __('باسم:').' '.$wallet->account_holder : null])->filter()->implode(' · ') }}
                                                </p>
                                            @endif
                                            @if($wallet->notes)
                                                <p class="m2g-ck__wallet-meta">{{ $wallet->notes }}</p>
                                            @endif
                                        </label>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="m2g-ck__field">
                        <label class="m2g-ck__label">{{ __('إيصال التحويل') }}</label>
                        <div class="m2g-ck__upload"
                             @dragover.prevent="$el.classList.add('is-drag')"
                             @dragleave.prevent="$el.classList.remove('is-drag')"
                             @drop.prevent="$el.classList.remove('is-drag')">
                            <input type="file" name="payment_proof" accept="image/jpeg,image/png,image/jpg" required
                                   @change="proofName = ($event.target.files[0] && $event.target.files[0].name) || ''">
                            <div class="m2g-ck__upload-icon"><i class="fas fa-cloud-arrow-up"></i></div>
                            <strong>{{ __('اسحب الصورة هنا أو اضغط للاختيار') }}</strong>
                            <span>{{ __('JPG أو PNG — حتى 40 ميجابايت') }}</span>
                            <div class="m2g-ck__upload-name" x-show="proofName" x-cloak x-text="proofName"></div>
                        </div>
                    </div>

                    <div class="m2g-ck__field">
                        <label class="m2g-ck__label" for="notes">{{ __('ملاحظات (اختياري)') }}</label>
                        <textarea name="notes" id="notes" class="m2g-ck__textarea" rows="3"
                                  placeholder="{{ __('رقم العملية، وقت التحويل، أو أي تفاصيل إضافية') }}">{{ old('notes') }}</textarea>
                    </div>

                    <div class="m2g-ck__actions">
                        <button type="submit" class="m2g-ck__btn m2g-ck__btn--primary"
                                :disabled="isSubmitting || (paymentMethod === 'bank_transfer' && !walletId)">
                            <i class="fas fa-paper-plane" x-show="!isSubmitting"></i>
                            <i class="fas fa-spinner fa-spin" x-show="isSubmitting" x-cloak></i>
                            <span x-text="isSubmitting ? @js(__('جاري إرسال الطلب...')) : @js(__('إرسال الطلب ورفع الإيصال'))"></span>
                        </button>
                        <a href="{{ $backUrl }}" class="m2g-ck__btn m2g-ck__btn--ghost"
                           :class="{ 'pointer-events-none opacity-50': isSubmitting }">
                            {{ __('رجوع') }}
                        </a>
                    </div>
                    <p class="m2g-ck__hint">
                        <i class="fas fa-shield-halved"></i>
                        {{ __('يُراجع الإيصال يدوياً ثم يُفعَّل الوصول مباشرة بعد الموافقة') }}
                    </p>
                </form>
            </section>

            <aside class="m2g-ck__aside">
                <div class="m2g-ck__summary">
                    <div class="m2g-ck__summary-top">
                        <p>{{ $appName }}</p>
                        <h3><i class="fas fa-receipt"></i> {{ __('ملخص الطلب') }}</h3>
                    </div>
                    <div class="m2g-ck__summary-body">
                        <div class="m2g-ck__course">
                            <div class="m2g-ck__course-thumb">
                                @if($thumbUrl)
                                    <img src="{{ $thumbUrl }}" alt="{{ $itemTitle }}">
                                @else
                                    <i class="fas fa-graduation-cap"></i>
                                @endif
                            </div>
                            <div>
                                <h4>{{ $itemTitle }}</h4>
                                <p>
                                    @if(isset($course))
                                        {{ $course->academicSubject->name ?? __('كورس تعليمي') }}
                                    @else
                                        {{ __('مسار تعليمي') }}
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div id="checkout-pricing-summary"
                             data-base-price="{{ $baseCoursePrice }}"
                             data-student-balance="{{ $studentBal }}"
                             data-has-course="{{ isset($course) ? '1' : '0' }}">
                            <div class="m2g-ck__price-row">
                                <span>{{ __('السعر الأساسي') }}</span>
                                <strong id="sum-original">{{ number_format($baseCoursePrice, 2) }} {{ __('public.currency') }}</strong>
                            </div>
                            <div class="m2g-ck__price-row m2g-ck-hide" id="sum-coupon-row" style="color:#047857">
                                <span>{{ __('خصم الكوبون') }}</span>
                                <strong id="sum-coupon">—</strong>
                            </div>
                            <div class="m2g-ck__price-row m2g-ck-hide" id="sum-wallet-row" style="color:#0B6E99">
                                <span>{{ __('رصيد المحفظة') }}</span>
                                <strong id="sum-wallet">—</strong>
                            </div>
                            <div class="m2g-ck__price-row m2g-ck__price-row--final">
                                <span>{{ __('المستحق الآن') }}</span>
                                <strong id="sum-final">{{ number_format($baseCoursePrice, 2) }} <span style="font-size:.85rem;font-weight:700;color:var(--muted)">{{ __('public.currency') }}</span></strong>
                            </div>
                        </div>

                        <ul class="m2g-ck__perks">
                            <li><i class="fas fa-check"></i> {{ __('تفعيل فوري بعد الموافقة') }}</li>
                            <li><i class="fas fa-check"></i> {{ __('وصول للمحتوى حسب الكورس') }}</li>
                            <li><i class="fas fa-check"></i> {{ __('مراجعة يدوية للإيصال') }}</li>
                        </ul>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</main>

@include('landing.m2g.footer')

@if(isset($course))
<script>
(function(){
    var panel = document.getElementById('checkout-discount-panel');
    var summary = document.getElementById('checkout-pricing-summary');
    if (!panel || !summary) return;
    var quoteUrl = panel.getAttribute('data-quote-url');
    var meta = document.querySelector('meta[name="csrf-token"]');
    var csrf = (meta && meta.getAttribute('content')) || '';
    var currency = @json(__('public.currency'));
    function el(id){ return document.getElementById(id); }
    function fmt(n){
        var x = parseFloat(n);
        if (isNaN(x)) x = 0;
        return x.toLocaleString('ar-EG', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }
    function setMsg(text, isErr) {
        var m = el('checkout_pricing_msg');
        if (!m) return;
        m.textContent = text || '';
        m.classList.toggle('m2g-ck-hide', !text);
        m.style.color = isErr ? '#BE123C' : '#047857';
    }
    function updateSummary(data) {
        var base = parseFloat(summary.getAttribute('data-base-price')) || 0;
        if (!data || !data.ok) {
            el('sum-original').textContent = fmt(base) + ' ' + currency;
            el('sum-final').innerHTML = fmt(base) + ' <span style="font-size:.85rem;font-weight:700;color:#6B5B80">' + currency + '</span>';
            el('sum-coupon-row').classList.add('m2g-ck-hide');
            el('sum-wallet-row').classList.add('m2g-ck-hide');
            return;
        }
        el('sum-original').textContent = fmt(data.original_amount) + ' ' + currency;
        if (data.discount_amount > 0) {
            el('sum-coupon-row').classList.remove('m2g-ck-hide');
            el('sum-coupon').textContent = '− ' + fmt(data.discount_amount) + ' ' + currency;
        } else {
            el('sum-coupon-row').classList.add('m2g-ck-hide');
        }
        if (data.wallet_credit_amount > 0) {
            el('sum-wallet-row').classList.remove('m2g-ck-hide');
            el('sum-wallet').textContent = '− ' + fmt(data.wallet_credit_amount) + ' ' + currency;
        } else {
            el('sum-wallet-row').classList.add('m2g-ck-hide');
        }
        el('sum-final').innerHTML = fmt(data.final_amount) + ' <span style="font-size:.85rem;font-weight:700;color:#6B5B80">' + currency + '</span>';
    }
    function quote() {
        setMsg('', false);
        var fd = new FormData();
        fd.append('_token', csrf);
        var c = el('checkout_coupon_code');
        var w = el('checkout_wallet_credit');
        fd.append('coupon_code', c ? (c.value || '').trim() : '');
        fd.append('wallet_credit', w && w.value !== '' ? w.value : '0');
        return fetch(quoteUrl, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: fd,
            credentials: 'same-origin'
        }).then(function(r){
            return r.json().then(function(j){ return { ok: r.ok, data: j }; });
        }).then(function(res){
            if (res.ok && res.data && res.data.ok) {
                updateSummary(res.data);
                setMsg(@json(__('تم تحديث السعر.')), false);
                if (el('form_coupon_code')) el('form_coupon_code').value = (el('checkout_coupon_code').value || '').trim();
                if (el('form_wallet_credit')) {
                    var wIn = el('checkout_wallet_credit');
                    el('form_wallet_credit').value = wIn && wIn.value !== '' ? wIn.value : '0';
                }
                return res.data;
            }
            setMsg((res.data && res.data.message) ? res.data.message : @json(__('تعذّر حساب السعر.')), true);
            updateSummary(null);
            return null;
        }).catch(function(){
            setMsg(@json(__('خطأ في الاتصال.')), true);
            updateSummary(null);
            return null;
        });
    }
    var btn = el('checkout_apply_pricing');
    if (btn) btn.addEventListener('click', function(e){ e.preventDefault(); quote(); });
    var form = el('manual-checkout-form');
    if (form) {
        form.addEventListener('submit', function(){
            var c = el('checkout_coupon_code');
            var w = el('checkout_wallet_credit');
            if (el('form_coupon_code')) el('form_coupon_code').value = c ? (c.value || '').trim() : '';
            if (el('form_wallet_credit')) el('form_wallet_credit').value = w && w.value !== '' ? w.value : '0';
        });
    }
    quote();
})();
</script>
@endif
</body>
</html>
