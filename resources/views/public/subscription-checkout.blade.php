@php
    $locale = app()->getLocale();
    $isRtl = $locale === 'ar';
    $wallets = $wallets ?? collect();
    $planPrice = (float) ($plan['price'] ?? 0);
@endphp
<!DOCTYPE html>
<html lang="{{ $htmlLang ?? 'ar' }}" dir="{{ $htmlDir ?? 'rtl' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5, user-scalable=yes">
    <title>{{ __('دفع اشتراك الباقة') }} - {{ $plan['label'] ?? __('الباقة') }} - {{ config('app.name') }}</title>
    <meta name="theme-color" content="#283593">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('partials.favicon-links')
    @include('partials.thmanyah-fonts')

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    mx: { navy:'#283593', indigo:'#1F2A7A', orange:'#FB5607', rose:'#FFE5F7', gold:'#FFE569', soft:'#F7F8FF' }
                },
                fontFamily: {
                    heading: ['Cairo','Tajawal','IBM Plex Sans Arabic','sans-serif'],
                    body: ['Cairo','IBM Plex Sans Arabic','Tajawal','sans-serif'],
                }
            }
        }
    }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&family=Tajawal:wght@400;500;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *{font-family:'Cairo','IBM Plex Sans Arabic','Tajawal',system-ui,sans-serif}
        h1,h2,h3,.font-heading{font-family:'Cairo','Tajawal','IBM Plex Sans Arabic',sans-serif}
        .container-1200{max-width:1200px;margin-inline:auto;padding-inline:24px}
        @media (max-width:768px){.container-1200{padding-inline:16px}}
        .card-hover{transition:all .3s ease}
        .card-hover:hover{transform:translateY(-3px);box-shadow:0 16px 32px -18px rgba(15,23,42,.28)}
        [x-cloak]{display:none!important}
    </style>
</head>
<body class="bg-white text-slate-900 antialiased" x-data="{ isSubmitting: false }">
    @include('components.unified-navbar')
    <style>.navbar-spacer{display:block}</style>

    <main class="flex-1">
        <section class="pt-10 sm:pt-14 lg:pt-16 pb-10 sm:pb-12 overflow-hidden relative"
                 style="background:radial-gradient(circle at 12% 80%,rgba(255,229,247,.65),transparent 28%),radial-gradient(circle at 88% 20%,rgba(40,53,147,.10),transparent 30%),linear-gradient(180deg,#f4f6ff 0%,#fbfbff 55%,#ffffff 100%)">
            <div class="container-1200 relative z-10 text-center">
                <nav class="text-sm text-slate-500 mb-6 flex items-center justify-center gap-2 flex-wrap">
                    <a href="{{ url('/') }}" class="hover:text-mx-indigo transition-colors">{{ __('الرئيسية') }}</a>
                    <span>/</span>
                    <a href="{{ route('public.pricing') }}" class="hover:text-mx-indigo transition-colors">{{ __('الأسعار والباقات') }}</a>
                    <span>/</span>
                    <span class="text-mx-indigo font-semibold">{{ __('دفع الاشتراك') }}</span>
                </nav>
                <div class="inline-flex items-center gap-2.5 px-5 py-2 rounded-full text-sm font-medium mb-6" style="background:#FFE5F7;color:#283593;border:1px solid #f5c7e8">
                    <span class="w-2 h-2 rounded-full bg-[#FB5607] animate-pulse"></span>
                    {{ __('دفع يدوي بالكامل — تحويل ثم رفع الإيصال') }}
                </div>
                <h1 class="font-heading text-3xl sm:text-4xl md:text-5xl font-black leading-tight text-mx-indigo mb-4">
                    {{ __('دفع اشتراك الباقة') }}
                    <br>
                    <span style="color:#FB5607">{{ $plan['label'] ?? __('باقة المعلم') }}</span>
                </h1>
                <p class="text-lg text-slate-600 max-w-2xl mx-auto">
                    {{ __('اختر حساب التحويل، حوّل') }}
                    <strong class="text-mx-indigo">{{ number_format($planPrice, 0) }} {{ __('public.currency') }}</strong>،
                    {{ __('ثم ارفع صورة الإيصال. بعد موافقة الإدارة تُنشأ الفاتورة ويُفعَّل اشتراكك فوراً.') }}
                </p>
            </div>
        </section>

        <section class="py-16 md:py-20 bg-white">
            <div class="container-1200">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-1 space-y-6">
                        <div class="bg-white rounded-3xl shadow-lg border border-slate-100 p-6 sticky top-24 card-hover">
                            <h3 class="font-heading text-xl font-black text-slate-900 mb-4 flex items-center gap-2">
                                <i class="fas fa-receipt text-[#FB5607]"></i>
                                {{ __('ملخص الدفع') }}
                            </h3>
                            <div class="rounded-2xl bg-amber-50 border border-amber-200 p-4 mb-4">
                                <p class="text-sm font-semibold text-amber-800 mb-1">{{ __('المبلغ المطلوب تحويله') }}</p>
                                <p class="text-3xl font-black text-amber-900">
                                    {{ number_format($planPrice, 0) }}
                                    <span class="text-lg font-bold text-amber-700">{{ __('public.currency') }}</span>
                                </p>
                            </div>
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 mb-4">
                                <label class="block text-sm font-bold text-slate-700 mb-2">{{ __('كوبون خصم (اختياري)') }}</label>
                                <input type="text" id="subscription_coupon_code" value="{{ old('coupon_code') }}"
                                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm uppercase font-mono"
                                       placeholder="{{ __('مثال: PRO20') }}" dir="ltr" autocomplete="off">
                                <p class="text-xs text-slate-500 mt-2">{{ __('يُطبَّق الكوبون عند إرسال الطلب إن كان صالحاً.') }}</p>
                            </div>
                            <p class="text-sm text-slate-600 mb-0">
                                <strong>{{ $plan['label'] ?? __('الباقة') }}</strong> · {{ $billingLabel }}
                            </p>
                        </div>
                    </div>

                    <div class="lg:col-span-2 space-y-6">
                        <input type="hidden" id="sub_checkout_upgrade" value="{{ !empty($upgrade) ? '1' : '0' }}">
                        <input type="hidden" id="sub_checkout_from" value="{{ $fromSubscriptionId ?? '' }}">

                        @if($wallets->isNotEmpty())
                            <div class="bg-white rounded-3xl shadow-lg border border-slate-100 overflow-hidden">
                                <div class="px-6 py-4 bg-slate-50 border-b border-slate-100">
                                    <h3 class="font-heading text-lg font-black text-slate-900 flex items-center gap-2">
                                        <i class="fas fa-university text-[#283593]"></i>
                                        {{ __('حسابات التحويل المتاحة') }}
                                    </h3>
                                    <p class="text-xs text-slate-600 mt-1">{{ __('حوّل إلى أحد الحسابات التالية ثم اختره في النموذج وارفع الإيصال.') }}</p>
                                </div>
                                <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    @foreach($wallets as $wallet)
                                        <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4">
                                            <p class="text-xs font-bold uppercase tracking-wide text-[#283593] mb-1">
                                                {{ \App\Models\Wallet::typeLabel($wallet->type) }}
                                            </p>
                                            <p class="font-bold text-slate-900">{{ $wallet->name ?: \App\Models\Wallet::typeLabel($wallet->type) }}</p>
                                            @if($wallet->account_number)
                                                <p class="font-mono text-base font-black text-slate-800 mt-2 dir-ltr text-left">{{ $wallet->account_number }}</p>
                                            @endif
                                            @if($wallet->bank_name)
                                                <p class="text-sm text-slate-600 mt-1">{{ $wallet->bank_name }}</p>
                                            @endif
                                            @if($wallet->account_holder)
                                                <p class="text-xs text-slate-500 mt-1">{{ __('باسم:') }} {{ $wallet->account_holder }}</p>
                                            @endif
                                            @if($wallet->notes)
                                                <p class="text-xs text-slate-500 mt-2">{{ $wallet->notes }}</p>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-amber-900 text-sm">
                                {{ __('لا توجد حسابات تحويل متاحة حالياً. تواصل مع الدعم لإتمام الدفع.') }}
                            </div>
                        @endif

                        <div class="bg-white rounded-3xl shadow-lg border border-slate-100 overflow-hidden card-hover">
                            <div class="px-6 py-4 bg-slate-50 border-b border-slate-100">
                                <h3 class="font-heading text-lg font-black text-slate-900 flex items-center gap-2">
                                    <i class="fas fa-file-invoice text-[#FB5607]"></i>
                                    {{ __('رفع إيصال التحويل') }}
                                </h3>
                                <p class="text-xs text-slate-600 mt-1">{{ __('سيصل الطلب للإدارة كطلب وارد. بعد الموافقة تُنشأ الفاتورة ويُفعَّل الاشتراك مباشرة.') }}</p>
                            </div>
                            <div class="p-6">
                                @if($errors->any())
                                    <div class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm space-y-1">
                                        @foreach($errors->all() as $error)
                                            <p class="m-0">{{ $error }}</p>
                                        @endforeach
                                    </div>
                                @endif

                                <form action="{{ route('public.subscription.checkout.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5"
                                      @submit="isSubmitting = true">
                                    @csrf
                                    <input type="hidden" name="plan" value="{{ $planKey }}">
                                    <input type="hidden" name="coupon_code" id="subscription_coupon_code_hidden" value="{{ old('coupon_code') }}">
                                    @if(!empty($upgrade))
                                        <input type="hidden" name="upgrade" value="1">
                                        <input type="hidden" name="from" value="{{ $fromSubscriptionId }}">
                                    @endif

                                    <div>
                                        <label class="block text-sm font-bold text-slate-700 mb-2">{{ __('طريقة الدفع') }} <span class="text-rose-500">*</span></label>
                                        <select name="payment_method" required class="w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-900 focus:ring-2 focus:ring-[#283593] focus:border-[#283593]">
                                            <option value="bank_transfer" @selected(old('payment_method', 'bank_transfer') === 'bank_transfer')>{{ __('تحويل بنكي / محفظة') }}</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-bold text-slate-700 mb-2">{{ __('الحساب الذي حوّلت إليه') }} <span class="text-rose-500">*</span></label>
                                        <select name="wallet_id" required class="w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-900 focus:ring-2 focus:ring-[#283593] focus:border-[#283593]" @disabled($wallets->isEmpty())>
                                            <option value="">{{ __('اختر الحساب') }}</option>
                                            @foreach($wallets as $wallet)
                                                <option value="{{ $wallet->id }}" @selected((string) old('wallet_id') === (string) $wallet->id)>
                                                    {{ $wallet->displayLabel() }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-bold text-slate-700 mb-2">{{ __('صورة إيصال الدفع') }} <span class="text-rose-500">*</span></label>
                                        <input type="file" name="payment_proof" accept="image/jpeg,image/png,image/jpg" required
                                               class="w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-900 focus:ring-2 focus:ring-[#283593] focus:border-[#283593] file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-[#FFE5F7] file:text-[#283593] file:font-semibold">
                                        <p class="text-xs text-slate-500 mt-1">{{ __('صيغ مقبولة: jpeg, png, jpg') }}</p>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-bold text-slate-700 mb-2">{{ __('ملاحظات (اختياري)') }}</label>
                                        <textarea name="notes" rows="2" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-900 focus:ring-2 focus:ring-[#283593] focus:border-[#283593]" placeholder="{{ __('أي ملاحظات إضافية...') }}">{{ old('notes') }}</textarea>
                                    </div>

                                    <button type="submit" :disabled="isSubmitting || {{ $wallets->isEmpty() ? 'true' : 'false' }}"
                                            class="w-full inline-flex items-center justify-center gap-2 px-6 py-4 rounded-xl bg-[#FB5607] hover:bg-[#e84d00] text-white font-bold text-base shadow-lg disabled:opacity-60">
                                        <i class="fas fa-paper-plane" x-show="!isSubmitting"></i>
                                        <i class="fas fa-spinner fa-spin" x-show="isSubmitting" x-cloak></i>
                                        <span x-text="isSubmitting ? @js(__('جاري الإرسال...')) : @js(__('إرسال إيصال الدفع'))"></span>
                                    </button>
                                </form>
                                <p class="text-xs text-slate-500 mt-4 text-center">
                                    {{ __('بعد الإرسال يظهر الطلب في لوحة الإدارة. عند الموافقة تُنشأ الفاتورة والمدفوعة ويُفعَّل الاشتراك فوراً.') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <a href="{{ route('public.pricing') }}" class="mt-8 inline-flex items-center gap-2 text-[#283593] hover:text-[#1f2a7a] font-semibold transition-colors">
                    <i class="fas fa-arrow-{{ $isRtl ? 'right' : 'left' }}"></i>
                    {{ __('العودة إلى الأسعار والباقات') }}
                </a>
            </div>
        </section>
    </main>

    @include('components.unified-footer')

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
    (function() {
        var couponInput = document.getElementById('subscription_coupon_code');
        var hiddenCoupon = document.getElementById('subscription_coupon_code_hidden');
        if (!couponInput || !hiddenCoupon) return;
        function sync() { hiddenCoupon.value = (couponInput.value || '').trim(); }
        couponInput.addEventListener('input', sync);
        couponInput.addEventListener('change', sync);
        sync();
    })();
    </script>
</body>
</html>
