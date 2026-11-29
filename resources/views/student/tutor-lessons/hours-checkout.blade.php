@extends('layouts.app')

@section('title', __('شراء ساعات — ').$plan['label'])
@section('header', __('شراء ساعات'))

@include('student.tutor-lessons.partials.dashboard-styles')

@section('content')
@php
    $currency = __('public.currency');
@endphp

<div class="sd-page space-y-6 pb-8 w-full">
    <div class="sd-hero">
        <div class="sd-hero-main relative z-[1]">
            <p class="text-xs font-bold sd-tag mb-2">{{ __('إتمام الشراء') }}</p>
            <h1 class="font-heading text-2xl sm:text-3xl font-black text-slate-800 leading-tight">
                {{ $plan['label'] ?? __('باقة الساعات') }}
            </h1>
            <p class="text-slate-600 text-sm mt-2 max-w-2xl">
                {{ __('اختر حساب التحويل، حوّل المبلغ، وارفع صورة الإيصال. بعد موافقة الأدمن تُنشأ الفاتورة وتُضاف') }}
                <strong>{{ $hours }}</strong> {{ __('ساعة إلى رصيدك فوراً.') }}
            </p>
            <div class="flex flex-wrap gap-2 mt-4">
                <a href="{{ route('student.tutor-lessons.hours') }}" class="sd-btn-outline">
                    <i class="fas fa-arrow-right text-xs"></i> {{ __('العودة للساعات') }}
                </a>
            </div>
        </div>
        <div class="sd-motivation">
            <p class="font-bold text-sm">{{ __('المبلغ المطلوب') }}</p>
            <p class="text-3xl font-black tabular-nums">{{ number_format((float) ($plan['price'] ?? 0), 0) }} <span class="text-base">{{ $currency }}</span></p>
            <p class="text-xs text-white/85">{{ $hours }} ساعة · {{ $billingLabel }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <div class="xl:col-span-1 space-y-4">
            <div class="sd-panel">
                <div class="sd-panel-head"><h2 class="font-heading font-bold text-slate-800 m-0">{{ __('ملخص') }}</h2></div>
                <div class="sd-panel-body space-y-2 text-sm">
                    <p class="m-0 flex justify-between gap-2"><span class="text-slate-500">{{ __('الباقة') }}</span><strong>{{ $plan['label'] }}</strong></p>
                    <p class="m-0 flex justify-between gap-2"><span class="text-slate-500">{{ __('الساعات') }}</span><strong>{{ $hours }}</strong></p>
                    <p class="m-0 flex justify-between gap-2"><span class="text-slate-500">{{ __('السعر') }}</span><strong>{{ number_format((float) $plan['price'], 0) }} {{ $currency }}</strong></p>
                </div>
            </div>

            @if($wallets->isNotEmpty())
                <div class="sd-panel">
                    <div class="sd-panel-head"><h2 class="font-heading font-bold text-slate-800 m-0">{{ __('حسابات التحويل') }}</h2></div>
                    <div class="sd-panel-body space-y-3">
                        @foreach($wallets as $wallet)
                            <div class="rounded-xl border border-slate-200 p-3 text-sm">
                                <p class="text-xs font-bold text-sky-700 m-0">{{ \App\Models\Wallet::typeLabel($wallet->type) }}</p>
                                <p class="font-bold text-slate-800 m-0 mt-1">{{ $wallet->name ?: \App\Models\Wallet::typeLabel($wallet->type) }}</p>
                                @if($wallet->account_number)
                                    <p class="font-mono text-sm font-bold text-slate-900 mt-2 m-0 dir-ltr text-left">{{ $wallet->account_number }}</p>
                                @endif
                                @if($wallet->bank_name)
                                    <p class="text-xs text-slate-600 mt-1 m-0">{{ $wallet->bank_name }}</p>
                                @endif
                                @if($wallet->account_holder)
                                    <p class="text-xs text-slate-500 mt-1 m-0">{{ __('باسم:') }} {{ $wallet->account_holder }}</p>
                                @endif
                                @if($wallet->notes)
                                    <p class="text-xs text-slate-600 mt-2 m-0">{{ $wallet->notes }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="xl:col-span-2">
            <form method="post" action="{{ route('student.tutor-lessons.hours.purchase', $planKey) }}" enctype="multipart/form-data" class="sd-panel sd-form" data-turbo="false">
                <div class="sd-panel-head">
                    <h2 class="font-heading font-bold text-slate-800 m-0">{{ __('رفع إيصال الدفع') }}</h2>
                </div>
                <div class="sd-panel-body space-y-5">
                    @csrf

                    @if($errors->any())
                        <div class="sd-alert sd-alert-error space-y-1">
                            @foreach($errors->all() as $e)
                                <p class="m-0"><i class="fas fa-exclamation-circle"></i> {{ $e }}</p>
                            @endforeach
                        </div>
                    @endif

                    <div>
                        <label class="mb-2">{{ __('طريقة الدفع *') }}</label>
                        <select name="payment_method" required class="w-full">
                            <option value="bank_transfer" @selected(old('payment_method', 'bank_transfer') === 'bank_transfer')>{{ __('تحويل بنكي / محفظة') }}</option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-2">{{ __('الحساب الذي حوّلت إليه *') }}</label>
                        <select name="wallet_id" required class="w-full" @disabled($wallets->isEmpty())>
                            <option value="">{{ __('— اختر —') }}</option>
                            @foreach($wallets as $wallet)
                                <option value="{{ $wallet->id }}" @selected((string) old('wallet_id') === (string) $wallet->id)>
                                    {{ $wallet->displayLabel() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-2">{{ __('صورة إيصال التحويل *') }}</label>
                        <input type="file" name="payment_proof" accept="image/jpeg,image/png,image/jpg" required>
                        <p class="text-xs text-slate-500 mt-1">jpeg أو png</p>
                    </div>

                    <div>
                        <label class="mb-2">{{ __('ملاحظات (اختياري)') }}</label>
                        <textarea name="notes" rows="3" maxlength="1000" class="w-full">{{ old('notes') }}</textarea>
                    </div>

                    <button type="submit" class="sd-btn-primary w-full justify-center" @disabled($wallets->isEmpty())>
                        <i class="fas fa-paper-plane"></i>
                        {{ __('إرسال الطلب للمراجعة') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
