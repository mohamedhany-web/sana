@php
    $brand = config('app.name', 'math2go');
    $tr = fn (string $key) => str_replace(':brand', $brand, __('m2g_home.'.$key));
    $p = fn (string $key) => str_replace(':brand', $brand, __('m2g_pricing.'.$key));
    $v2 = __('m2g_pricing.v2');
    $planMarketing = __('m2g_pricing.plan_marketing');
    $comparisonFeatures = __('m2g_pricing.comparison_features');
    $pricingFaq = __('m2g_pricing.pricing_faq');
    $whyUpgrade = __('m2g_pricing.why_upgrade');
    $currency = __('public.currency');

    $fmtStat = function (int $n): string {
        if ($n >= 100000) {
            return round($n / 1000) . 'K+';
        }
        if ($n >= 1000) {
            return number_format($n / 1000, 1, '.', '') . 'K+';
        }

        return number_format($n);
    };

    $realStudents = (int) ($stats['students'] ?? 0);
    $realCourses = (int) ($stats['courses'] ?? 0);
    $realCerts = (int) ($stats['certificates'] ?? 0);
    $realCompleted = (int) ($stats['completed'] ?? 0);
    $realReviews = (int) ($stats['reviews_count'] ?? 0);
    $realRating = $stats['avg_rating'] ?? null;

    $hasTrustStats = \App\Support\PublicTrustMetrics::hasTrustStats($stats ?? []);

    $plansJson = collect($planKeys)->map(function (string $key) use ($plans, $planMarketing) {
        $plan = $plans[$key] ?? [];
        $marketing = $planMarketing[$key] ?? [];
        $contactForPricing = \App\Services\StudentSubscriptionPlansService::requiresContactForPricing($plan);
        $monthlyPrice = \App\Services\StudentSubscriptionPlansService::publicMonthlyPrice($plan);

        if ($contactForPricing || $monthlyPrice === null || $monthlyPrice <= 0) {
            $contactForPricing = true;
            $monthlyPrice = null;
        }

        return [
            'key' => $key,
            'label' => $plan['label'] ?? $key,
            'monthlyPrice' => $monthlyPrice ?? 0,
            'contactForPricing' => $contactForPricing,
            'priceHint' => $plan['card_price_hint'] ?? '',
            'subtitle' => $plan['card_subtitle'] ?? '',
            'hours' => (int) ($plan['limits']['tutor_lesson_hours'] ?? 0),
            'featured' => (bool) ($marketing['featured'] ?? false),
            'bestValue' => (bool) ($marketing['best_value'] ?? false),
            'featuredLabel' => $marketing['featured_label'] ?? '',
            'bestValueLabel' => $marketing['best_value_label'] ?? '',
        ];
    })->values();

    $showBillingToggle = collect($planKeys)->contains(function (string $key) use ($plans) {
        $plan = $plans[$key] ?? [];
        if (\App\Services\StudentSubscriptionPlansService::requiresContactForPricing($plan)) {
            return false;
        }
        $monthlyPrice = \App\Services\StudentSubscriptionPlansService::publicMonthlyPrice($plan);

        return $monthlyPrice !== null && $monthlyPrice > 0;
    });

    $contactUrl = route('public.contact');
    $localeTag = str_starts_with((string) app()->getLocale(), 'en') ? 'en-US' : 'ar-EG';
    $aboutMetrics = __('m2g_about.metrics');
@endphp
<!DOCTYPE html>
@php
    $htmlLang = $htmlLang ?? (str_starts_with((string) app()->getLocale(), 'en') ? 'en' : 'ar');
    $htmlDir = $htmlDir ?? ($htmlLang === 'en' ? 'ltr' : 'rtl');
@endphp
<html lang="{{ $htmlLang }}" dir="{{ $htmlDir }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <title>{{ $v2['hero_title'] ?? $p('meta_title') }} — {{ $brand }}</title>
    <meta name="description" content="{{ $p('meta_description') }}">
    <meta name="theme-color" content="#2A1050">
    <link rel="canonical" href="{{ url('/pricing') }}">
    @include('partials.favicon-links')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @include('partials.rtl-base')
    @include('landing.m2g.theme')
    @include('landing.m2g.pricing-theme')
</head>
<body class="m2g-pub-home m2g-pricing"
      x-data="m2gPricingPage({
          plans: @js($plansJson),
          currency: @js($currency),
          contactUrl: @js($contactUrl),
          showBillingToggle: @json($showBillingToggle),
          labels: @js([
              'perMonth' => $v2['per_month'],
              'perQuarter' => __('public.per_quarter_short'),
              'perYear' => __('public.per_year_short'),
              'billedQuarterly' => $v2['billed_quarterly'],
              'billedYearly' => $v2['billed_yearly'],
              'equivalentMonthly' => $v2['equivalent_monthly'],
              'contactPrice' => $v2['contact_price'],
              'contactSub' => $v2['contact_price_sub'],
              'contactCta' => $v2['contact_cta'],
              'pricingNote' => $v2['pricing_note'],
          ]),
          localeTag: @js($localeTag),
      })">

<div id="m2g-pub-scroll-progress"></div>
@include('landing.m2g.navbar')

<main class="m2g-pub-pricing-page">

{{-- §1 Masthead + path lanes --}}
<section class="m2g-pub-prx-hero">
    <div class="m2g-pub-container">
        <div class="m2g-pub-prx-hero__inner m2g-pub-reveal">
            <div class="m2g-pub-prx-hero__copy">
                <p class="m2g-pub-prx-hero__brand">{!! preg_replace('/2/u', '<span>2</span>', e($brand), 1) !!}</p>
                <span class="m2g-pub-prx-hero__eyebrow"><i class="fas fa-ticket"></i> {{ $v2['hero_eyebrow'] }}</span>
                <h1 class="m2g-pub-prx-hero__title">
                    {{ $v2['hero_title'] }}
                    <span class="hl">{{ $v2['hero_highlight'] }}</span>
                </h1>
                <p class="m2g-pub-prx-hero__sub">{{ $v2['hero_sub'] }}</p>
                <div class="m2g-pub-prx-hero__actions">
                    <a href="#plans" class="m2g-pub-btn m2g-pub-btn--yellow m2g-pub-btn--lg"><i class="fas fa-layer-group"></i> {{ $v2['hero_cta_primary'] }}</a>
                    <a href="{{ \App\Support\Math2goBrand::liveInstructorsUrl('one_to_one') }}" class="m2g-pub-btn m2g-pub-btn--outline-purple m2g-pub-btn--lg"><i class="fas fa-video"></i> {{ __('public.path_live_cta') }}</a>
                </div>
            </div>

            @if($hasTrustStats)
            <div class="m2g-pub-prx-trust">
                @if($realReviews > 0 && $realRating)
                <div class="m2g-pub-prx-trust__item">
                    <i class="fas fa-star"></i>
                    <strong>{{ $realRating }}/5</strong>
                    <span>{{ $v2['trust_rating'] }}</span>
                </div>
                @endif
                @if($realStudents > 0)
                <div class="m2g-pub-prx-trust__item">
                    <i class="fas fa-user-graduate"></i>
                    <strong data-m2g-pub-counter="{{ min($realStudents, 999999) }}" data-m2g-pub-suffix="+">{{ $fmtStat($realStudents) }}</strong>
                    <span>{{ $v2['trust_students'] }}</span>
                </div>
                @endif
                @if($realCerts > 0)
                <div class="m2g-pub-prx-trust__item">
                    <i class="fas fa-certificate"></i>
                    <strong data-m2g-pub-counter="{{ min($realCerts, 999999) }}" data-m2g-pub-suffix="+">{{ $fmtStat($realCerts) }}</strong>
                    <span>{{ $v2['trust_certificates'] }}</span>
                </div>
                @endif
            </div>
            @else
            <div class="m2g-pub-prx-trust">
                <div class="m2g-pub-prx-trust__item">
                    <i class="fas fa-comments"></i>
                    <strong>{{ $v2['launch_trust_pricing'] }}</strong>
                    <span>{{ $v2['launch_trust_sub'] }}</span>
                </div>
                <div class="m2g-pub-prx-trust__item">
                    <i class="fas fa-layer-group"></i>
                    <strong>{{ $v2['launch_trust_flexible'] }}</strong>
                    <span>{{ $brand }}</span>
                </div>
                <div class="m2g-pub-prx-trust__item">
                    <i class="fas fa-chalkboard-user"></i>
                    <strong>{{ $v2['launch_trust_tutors'] }}</strong>
                    <span>{{ $brand }}</span>
                </div>
            </div>
            @endif
        </div>

        <div class="m2g-prx-lanes m2g-pub-reveal" aria-label="{{ __('public.catalog_path_switcher_aria') }}">
            <a href="{{ route('public.courses') }}" class="m2g-prx-lane m2g-prx-lane--rec">
                <span class="m2g-prx-lane__icon" aria-hidden="true"><i class="fas fa-play"></i></span>
                <span>
                    <strong>{{ __('public.catalog_path_recorded') }}</strong>
                    <small>{{ __('public.catalog_path_recorded_hint') }}</small>
                </span>
            </a>
            <a href="{{ \App\Support\Math2goBrand::liveInstructorsUrl('one_to_one') }}" class="m2g-prx-lane m2g-prx-lane--one">
                <span class="m2g-prx-lane__icon" aria-hidden="true"><i class="fas fa-user"></i></span>
                <span>
                    <strong>{{ __('public.catalog_path_live_1to1') }}</strong>
                    <small>{{ __('public.catalog_path_live_1to1_hint') }}</small>
                </span>
            </a>
            <a href="{{ \App\Support\Math2goBrand::liveInstructorsUrl('small_group') }}" class="m2g-prx-lane m2g-prx-lane--group">
                <span class="m2g-prx-lane__icon" aria-hidden="true"><i class="fas fa-users"></i></span>
                <span>
                    <strong>{{ __('public.catalog_path_live_group') }}</strong>
                    <small>{{ __('public.catalog_path_live_group_hint') }}</small>
                </span>
            </a>
        </div>
    </div>
</section>

{{-- §2 Toggle + §3 Cards --}}
<section class="m2g-prx-board" id="plans">
    <div class="m2g-pub-container">
        <div class="m2g-pub-head m2g-pub-head--center m2g-pub-reveal" style="margin-bottom:32px">
            <span class="m2g-pub-head__eyebrow">{{ $brand }}</span>
            <h2 class="m2g-pub-head__title">{{ $v2['plans_title'] }} <span class="hl">{{ $v2['plans_highlight'] }}</span></h2>
            <span class="m2g-pub-head__line"></span>
            <p class="m2g-pub-head__sub">{{ $v2['plans_sub'] }}</p>
            @unless($showBillingToggle)
            <p class="m2g-pub-prx-pricing-note m2g-pub-reveal">{{ $v2['pricing_note'] }}</p>
            @endunless
        </div>

        @if($showBillingToggle)
        <div class="m2g-pub-prx-billing m2g-pub-reveal">
            <div class="m2g-pub-prx-billing__save" x-show="billing === 'yearly'" x-cloak>
                <i class="fas fa-bolt"></i>
                <span>{{ $v2['billing_save_yearly'] }} — {{ $v2['billing_yearly_hint'] }}</span>
            </div>
            <div class="m2g-pub-prx-billing__save" x-show="billing === 'quarterly'" x-cloak style="background:linear-gradient(135deg,rgba(109,40,217,0.12),rgba(109,40,217,0.05));border-color:rgba(109,40,217,0.25);color:var(--p-dark)">
                <i class="fas fa-percent"></i>
                <span>{{ $v2['billing_save_quarterly'] }}</span>
            </div>
            <div class="m2g-pub-prx-toggle" role="group" aria-label="{{ $v2['billing_title'] }}">
                <button type="button" :class="{ 'is-active': billing === 'monthly' }" @click="billing = 'monthly'">{{ $v2['billing_monthly'] }}</button>
                <button type="button" :class="{ 'is-active': billing === 'quarterly' }" @click="billing = 'quarterly'">
                    {{ $v2['billing_quarterly'] }}
                    <small>{{ $v2['billing_save_quarterly'] }}</small>
                </button>
                <button type="button" :class="{ 'is-active': billing === 'yearly' }" @click="billing = 'yearly'">
                    {{ $v2['billing_yearly'] }}
                    <small>{{ $v2['billing_save_yearly'] }}</small>
                </button>
            </div>
        </div>
        @endif

        <div class="m2g-pub-prx-plans">
            @foreach($planKeys as $key)
            @php
                $plan = $plans[$key] ?? [];
                $marketing = $planMarketing[$key] ?? [];
                $isFeatured = !empty($marketing['featured']);
                $isBestValue = !empty($marketing['best_value']);
                $contactPlan = \App\Services\StudentSubscriptionPlansService::requiresContactForPricing($plan)
                    || \App\Services\StudentSubscriptionPlansService::publicMonthlyPrice($plan) === null
                    || (float) ($plan['price'] ?? 0) <= 0;
            @endphp
            <article class="m2g-pub-prx-plan m2g-pub-reveal {{ $isFeatured ? 'is-featured' : '' }}"
                     :data-plan="{{ json_encode($key) }}">
                @if($isFeatured)
                    <span class="m2g-pub-prx-plan__ribbon">{{ $marketing['featured_label'] ?? __('m2g_pricing.default_featured_label') }}</span>
                @elseif($isBestValue)
                    <span class="m2g-pub-prx-plan__ribbon m2g-pub-prx-plan__ribbon--value">{{ $marketing['best_value_label'] ?? __('m2g_pricing.default_best_value_label') }}</span>
                @endif
                <div class="m2g-pub-prx-plan__head">
                    <div class="m2g-pub-prx-plan__icon"><i class="fas {{ $marketing['icon'] ?? 'fa-layer-group' }}"></i></div>
                    <p class="m2g-pub-prx-plan__tagline">{{ $marketing['tagline'] ?? '' }}</p>
                    <h3 class="m2g-pub-prx-plan__name">{{ $plan['label'] ?? $key }}</h3>
                    <p class="m2g-pub-prx-plan__desc">{{ $marketing['description'] ?? ($plan['card_subtitle'] ?? '') }}</p>
                </div>
                <div class="m2g-pub-prx-plan__price-block">
                    <div class="m2g-pub-prx-plan__price">
                        <strong class="{{ $contactPlan ? 'is-contact-price' : '' }}" x-text="formatPrice('{{ $key }}')">{{ $contactPlan ? $v2['contact_price'] : '—' }}</strong>
                        <span x-show="!isContactPlan('{{ $key }}')" x-cloak x-text="periodSuffix()">{{ $v2['per_month'] }}</span>
                    </div>
                    <p class="m2g-pub-prx-plan__contact-sub" x-show="isContactPlan('{{ $key }}')" x-cloak>{{ $v2['contact_price_sub'] }}</p>
                    @if(!empty($plan['card_price_hint']))
                    <p class="m2g-pub-prx-plan__hint">{{ $plan['card_price_hint'] }}</p>
                    @endif
                    <p class="m2g-pub-prx-plan__equiv" x-show="billing !== 'monthly' && !isContactPlan('{{ $key }}')" x-cloak x-text="equivalentText('{{ $key }}')"></p>
                    <p class="m2g-pub-prx-plan__period" x-show="!isContactPlan('{{ $key }}')" x-cloak x-text="billingNote()"></p>
                </div>
                <div class="m2g-pub-prx-plan__body">
                    <ul class="m2g-pub-prx-plan__benefits">
                        @foreach($marketing['benefits'] ?? [] as $benefit)
                        <li><i class="fas fa-check"></i><span>{{ $benefit }}</span></li>
                        @endforeach
                    </ul>
                    @if($contactPlan)
                    <a href="{{ route('public.contact') }}?subject={{ urlencode(str_replace(':plan', $plan['label'] ?? $key, $v2['package_inquiry_subject'])) }}"
                       class="m2g-pub-btn {{ $isFeatured ? 'm2g-pub-btn--yellow' : 'm2g-pub-btn--purple' }} m2g-pub-prx-plan__cta">
                        {{ $v2['contact_cta'] }}
                        <i class="fas fa-comments"></i>
                    </a>
                    @else
                    <a href="{{ route('register') }}?plan={{ $key }}"
                       class="m2g-pub-btn {{ $isFeatured ? 'm2g-pub-btn--yellow' : 'm2g-pub-btn--purple' }} m2g-pub-prx-plan__cta">
                        {{ $marketing['cta'] ?? __('public.pricing_buy_now') }}
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    @endif
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>

{{-- §4 Feature comparison --}}
<section class="m2g-pub-section m2g-pub-section--soft" id="compare">
    <div class="m2g-pub-container m2g-pub-reveal">
        <div class="m2g-pub-head m2g-pub-head--center" style="margin-bottom:32px">
            <h2 class="m2g-pub-head__title">{{ $v2['compare_title'] }} <span class="hl">{{ $v2['compare_highlight'] }}</span></h2>
            <span class="m2g-pub-head__line"></span>
            <p class="m2g-pub-head__sub">{{ $v2['compare_sub'] }}</p>
        </div>
        <div class="m2g-pub-prx-compare-wrap">
            <table class="m2g-pub-prx-compare">
                <thead>
                    <tr>
                        <th>{{ __('public.compare_feature_col') }}</th>
                        @foreach($planKeys as $key)
                        @php $isFeatured = !empty($planMarketing[$key]['featured']); @endphp
                        <th class="{{ $isFeatured ? 'is-featured-col' : '' }}">{{ $plans[$key]['label'] ?? $key }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($comparisonFeatures as $row)
                    <tr>
                        <td>
                            <span class="feat-label">
                                <i class="fas {{ $row['icon'] }}"></i>
                                {{ $row['label'] }}
                            </span>
                        </td>
                        @foreach($planKeys as $key)
                        @php
                            $val = $row['plans'][$key] ?? false;
                            $isFeatured = !empty($planMarketing[$key]['featured']);
                        @endphp
                        <td class="{{ $isFeatured ? 'is-featured-col' : '' }}">
                            @if($val === true)
                                <i class="fas fa-check-circle cell-yes" aria-label="{{ __('public.available_yes') }}"></i>
                            @elseif($val === false)
                                <i class="fas fa-minus cell-no" aria-label="{{ __('public.available_no') }}"></i>
                            @else
                                <span class="cell-text">{{ $val }}</span>
                            @endif
                        </td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>

{{-- §5 Why upgrade --}}
<section class="m2g-pub-section">
    <div class="m2g-pub-container">
        <div class="m2g-pub-head m2g-pub-head--center m2g-pub-reveal" style="margin-bottom:36px">
            <h2 class="m2g-pub-head__title">{{ $v2['why_title'] }} <span class="hl">{{ $v2['why_highlight'] }}</span></h2>
            <span class="m2g-pub-head__line"></span>
            <p class="m2g-pub-head__sub">{{ $v2['why_sub'] }}</p>
        </div>
        <div class="m2g-pub-prx-why">
            @foreach($whyUpgrade as $item)
            <div class="m2g-pub-prx-why__card m2g-pub-reveal">
                <div class="m2g-pub-prx-why__icon"><i class="fas {{ $item['icon'] }}"></i></div>
                <strong>{{ $item['title'] }}</strong>
                <p>{{ $item['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- §6 Success metrics (real data only) --}}
@if($hasTrustStats)
<section class="m2g-pub-section m2g-pub-section--soft">
    <div class="m2g-pub-container">
        <div class="m2g-pub-head m2g-pub-head--center m2g-pub-reveal" style="margin-bottom:36px">
            <h2 class="m2g-pub-head__title">{{ $v2['metrics_title'] }} <span class="hl">{{ $v2['metrics_highlight'] }}</span></h2>
            <span class="m2g-pub-head__line"></span>
            <p class="m2g-pub-head__sub">{{ $v2['metrics_sub'] }}</p>
        </div>
        <div class="m2g-pub-prx-metrics">
            @if($realStudents > 0)
            <div class="m2g-pub-prx-metric m2g-pub-reveal">
                <i class="fas fa-user-graduate"></i>
                <strong data-m2g-pub-counter="{{ min($realStudents, 999999) }}" data-m2g-pub-suffix="+">{{ $fmtStat($realStudents) }}</strong>
                <span>{{ $aboutMetrics['students'] }}</span>
            </div>
            @endif
            @if($realCompleted > 0)
            <div class="m2g-pub-prx-metric m2g-pub-reveal">
                <i class="fas fa-book-open"></i>
                <strong data-m2g-pub-counter="{{ min($realCompleted, 999999) }}" data-m2g-pub-suffix="+">{{ $fmtStat($realCompleted) }}</strong>
                <span>{{ $aboutMetrics['completed'] }}</span>
            </div>
            @endif
            @if($realCerts > 0)
            <div class="m2g-pub-prx-metric m2g-pub-reveal">
                <i class="fas fa-certificate"></i>
                <strong data-m2g-pub-counter="{{ min($realCerts, 999999) }}" data-m2g-pub-suffix="+">{{ $fmtStat($realCerts) }}</strong>
                <span>{{ $aboutMetrics['certificates'] }}</span>
            </div>
            @endif
        </div>
    </div>
</section>
@endif

{{-- §7 Testimonials --}}
@if($testimonials->isNotEmpty())
<section class="m2g-pub-section" id="testimonials">
    <div class="m2g-pub-container">
        <div class="m2g-pub-head m2g-pub-head--center m2g-pub-reveal" style="margin-bottom:36px">
            <h2 class="m2g-pub-head__title">{{ $v2['testimonials_title'] }} <span class="hl">{{ $v2['testimonials_highlight'] }}</span></h2>
            <span class="m2g-pub-head__line"></span>
            <p class="m2g-pub-head__sub">{{ $v2['testimonials_sub'] }}</p>
        </div>
        <div class="m2g-pub-test-m">
            @foreach($testimonials as $t)
            <article class="m2g-pub-test-m__card m2g-pub-reveal">
                <div class="quote"><i class="fas fa-quote-right"></i></div>
                <p>«{{ Str::limit(strip_tags($t->body ?? ''), 180) }}»</p>
                <div class="stars">@for($s = 0; $s < 5; $s++)<i class="fas fa-star"></i>@endfor</div>
                <div class="author">
                    @if($t->isImageType() && $t->publicImageUrl())
                        <img src="{{ $t->publicImageUrl() }}" alt="">
                    @else
                        <span class="av">{{ $t->author_name ? mb_substr($t->author_name, 0, 1) : '?' }}</span>
                    @endif
                    <div>
                        <strong>{{ $t->author_name ?? __('public.client_fallback') }}</strong>
                        @if($t->role_label)<small>{{ $t->role_label }}</small>@endif
                    </div>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ملخص سياسة الإلغاء والاسترداد قبل قرار الشراء --}}
<section class="m2g-pub-section" id="policy-summary">
    <div class="m2g-pub-container">
        <div class="m2g-pub-reveal" style="max-width:820px;margin:0 auto;border:1px solid var(--line);border-radius:18px;background:var(--soft);padding:22px 24px">
            <h2 style="font-size:1.1rem;font-weight:800;margin:0 0 8px;color:var(--ink)"><i class="fas fa-circle-info" style="color:var(--teal)"></i> {{ __('m2g_pricing.policy_summary.title') }}</h2>
            <p style="margin:0 0 12px;line-height:1.9;color:var(--muted);font-size:.95rem">{{ __('m2g_pricing.policy_summary.body') }}</p>
            <div style="display:flex;flex-wrap:wrap;gap:14px;font-size:.9rem;font-weight:800">
                <a href="{{ route('public.refund') }}" style="color:var(--ink)">{{ __('m2g_pricing.policy_summary.refund_link') }} <i class="fas fa-arrow-left"></i></a>
                <a href="{{ route('public.terms') }}#attendance" style="color:var(--ink)">{{ __('m2g_pricing.policy_summary.terms_link') }} <i class="fas fa-arrow-left"></i></a>
            </div>
        </div>
    </div>
</section>

{{-- §8 FAQ --}}
<section class="m2g-pub-section m2g-pub-section--soft" id="faq">
    <div class="m2g-pub-container">
        <div class="m2g-pub-head m2g-pub-head--center m2g-pub-reveal" style="margin-bottom:32px">
            <h2 class="m2g-pub-head__title">{{ $v2['faq_title'] }} <span class="hl">{{ $v2['faq_highlight'] }}</span></h2>
            <span class="m2g-pub-head__line"></span>
            <p class="m2g-pub-head__sub">{{ $v2['faq_sub'] }}</p>
        </div>
        <div class="m2g-pub-faq-m m2g-pub-reveal">
            <div class="m2g-pub-faq" id="m2g-pub-faq">
                @foreach($pricingFaq as $i => $faq)
                <div class="m2g-pub-faq-item {{ $i === 0 ? 'is-open' : '' }}">
                    <button type="button" class="m2g-pub-faq-q" aria-expanded="{{ $i === 0 ? 'true' : 'false' }}">
                        {{ $faq['q'] }} <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="m2g-pub-faq-a">{{ $faq['a'] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- §9 Final CTA --}}
<section class="m2g-pub-prx-final">
    <div class="m2g-pub-container m2g-pub-reveal">
        <div class="m2g-pub-prx-final__box">
            <h2>{{ $v2['final_title'] }}</h2>
            <p>{{ str_replace(':brand', $brand, $v2['final_sub']) }}</p>
            <div class="m2g-pub-prx-final__actions">
                <a href="{{ route('register') }}" class="m2g-pub-btn m2g-pub-btn--yellow m2g-pub-btn--lg">
                    {{ $v2['final_cta'] }} <i class="fas fa-arrow-left"></i>
                </a>
                <a href="{{ route('public.contact') }}" class="m2g-pub-btn m2g-pub-btn--ghost-light m2g-pub-btn--lg">
                    {{ $v2['final_secondary'] }} <i class="fas fa-comments"></i>
                </a>
            </div>
        </div>
    </div>
</section>

</main>

@include('landing.m2g.footer')

<script>
function m2gPricingPage(config) {
    var planMap = {};
    (config.plans || []).forEach(function (p) { planMap[p.key] = p; });
    var localeTag = config.localeTag || 'en-US';

    return {
        billing: 'monthly',
        currency: config.currency || '',
        labels: config.labels || {},

        planPrice(key) {
            if (this.isContactPlan(key)) return 0;
            var plan = planMap[key];
            var m = plan.monthlyPrice || 0;
            if (this.billing === 'monthly') return m;
            if (this.billing === 'quarterly') return Math.round(m * 3 * 0.9);
            return Math.round(m * 12 * 0.8);
        },

        isContactPlan(key) {
            var plan = planMap[key];
            if (!plan) return true;
            if (plan.contactForPricing) return true;
            return !plan.monthlyPrice || plan.monthlyPrice <= 0;
        },

        monthlyEquivalent(key) {
            if (this.isContactPlan(key)) return 0;
            var plan = planMap[key];
            var m = plan.monthlyPrice || 0;
            if (this.billing === 'quarterly') return Math.round(m * 0.9);
            if (this.billing === 'yearly') return Math.round(m * 0.8);
            return m;
        },

        formatPrice(key) {
            if (this.isContactPlan(key)) {
                return this.labels.contactPrice || '';
            }
            return this.planPrice(key).toLocaleString(localeTag) + ' ' + this.currency;
        },

        periodSuffix() {
            if (this.billing === 'monthly') return this.labels.perMonth || '';
            if (this.billing === 'quarterly') return this.labels.perQuarter || '';
            return this.labels.perYear || '';
        },

        billingNote() {
            if (this.billing === 'quarterly') return this.labels.billedQuarterly || '';
            if (this.billing === 'yearly') return this.labels.billedYearly || '';
            return '';
        },

        equivalentText(key) {
            var eq = this.monthlyEquivalent(key);
            var tpl = this.labels.equivalentMonthly || '';
            return tpl.replace(':amount', eq.toLocaleString(localeTag));
        },
    };
}
</script>

@include('landing.m2g.scripts')
@include('partials.pwa-service-worker')
<style>[x-cloak]{display:none!important}</style>
</body>
</html>
