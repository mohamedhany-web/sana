@php
    $brand = config('app.name', 'math2go');
    $tr = fn (string $key) => str_replace(':brand', $brand, __('m2g_home.'.$key));
    $c = fn (string $key) => str_replace(':brand', $brand, __('m2g_contact.'.$key));
    $hero = __('m2g_contact.hero');
    $heroTrust = __('m2g_contact.hero_trust');
    $channelsCopy = __('m2g_contact.channels');
    $categories = __('m2g_contact.categories');
    $faqItems = __('m2g_contact.faq');
    $fields = __('m2g_contact.fields');
    $contact = $contact ?? \App\Support\PublicContactInfo::payload();
    $responseCards = $responseCards ?? \App\Support\PublicContactInfo::responseExpectations();
    $address = trim((string) ($contact['address'] ?? '')) ?: trim(__('m2g_contact.address'));
    $addressNote = trim(__('m2g_contact.address_note'));
    $serviceScope = trim((string) ($contact['service_scope'] ?? ''));
    $mapEmbed = trim(__('m2g_contact.map_embed'));
    $supportEmail = $supportEmail ?? $contact['email'];
    $supportPhone = $supportPhone ?? $contact['phone'];
    $whatsappUrl = $whatsappUrl ?? $contact['whatsapp_url'];
    $socials = $socials ?? $contact['socials'];
    $phoneTel = $supportPhone !== '' ? preg_replace('/\s+/', '', $supportPhone) : '';
    $hasPhone = $supportPhone !== '';
    $hasEmail = $supportEmail !== '';
    $hasWhatsapp = $whatsappUrl !== '';
    $hasSocials = !empty($socials);
    $supportChip = __('m2g_contact.support_chip');
    $categorySubjects = collect($categories)->keyBy('key');
    $prefillCategory = old('category', request('topic') === 'assessment' ? 'assessment' : 'general');
    $prefillSubject = old('subject', request('topic') === 'assessment'
        ? ($categorySubjects->get('assessment')['subject'] ?? '')
        : ($categorySubjects->get('general')['subject'] ?? ''));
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
    <title>{{ $c('meta_title') }} — {{ $brand }}</title>
    <meta name="description" content="{{ $c('meta_description') }}">
    <meta name="theme-color" content="#2A1050">
    <link rel="canonical" href="{{ url('/contact') }}">
    <meta property="og:title" content="{{ $c('meta_title') }} — {{ $brand }}">
    <meta property="og:description" content="{{ $c('meta_description') }}">
    @include('partials.favicon-links')
    @include('partials.seo-jsonld', ['jsonldType' => 'website'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @include('partials.rtl-base')
    @include('landing.m2g.theme')
    @include('landing.m2g.contact-theme')
    <style>[x-cloak]{display:none!important}</style>
</head>
<body class="m2g-pub-home m2g-contact" x-data="{ category: '{{ $prefillCategory }}' }">

<div id="m2g-pub-scroll-progress"></div>
@include('landing.m2g.navbar')

<main class="m2g-pub-contact-page">

{{-- §1 Masthead --}}
<section class="m2g-pub-ct-hero">
    <div class="m2g-pub-container">
        <div class="m2g-pub-ct-hero__grid m2g-pub-reveal">
            <div class="m2g-pub-ct-hero__content">
                <p class="m2g-pub-ct-hero__brand">{!! preg_replace('/2/u', '<span>2</span>', e($brand), 1) !!}</p>
                <span class="m2g-pub-ct-hero__eyebrow"><i class="fas fa-headset"></i> {{ $hero['eyebrow'] }}</span>
                <h1 class="m2g-pub-ct-hero__title">
                    {{ $hero['title'] }}
                    <span class="hl">{{ $hero['highlight'] }}</span>
                </h1>
                <p class="m2g-pub-ct-hero__sub">{{ str_replace(':brand', $brand, $hero['sub']) }}</p>
                <div class="m2g-pub-ct-hero__actions">
                    <a href="#contact-form" class="m2g-pub-btn m2g-pub-btn--yellow m2g-pub-btn--lg">
                        <i class="fas fa-paper-plane"></i> {{ $hero['cta_form'] }}
                    </a>
                    @if($hasWhatsapp)
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="m2g-pub-btn m2g-pub-btn--wa m2g-pub-btn--lg">
                        <i class="fab fa-whatsapp"></i> {{ $hero['cta_whatsapp'] }}
                    </a>
                    @endif
                </div>
                <div class="m2g-pub-ct-hero__trust">
                    <span><i class="fas fa-bolt"></i> {{ $heroTrust['response'] }}</span>
                    <span><i class="fas fa-shield-halved"></i> {{ $heroTrust['privacy'] }}</span>
                    <span><i class="fas fa-globe-americas"></i> {{ $heroTrust['regions'] }}</span>
                </div>
            </div>
            <aside class="m2g-pub-ct-hero__visual" aria-label="{{ $supportChip }}">
                <div class="m2g-ct-aside-card m2g-ct-aside-card--go">
                    <strong>{{ $heroTrust['response'] }}</strong>
                    <p>{{ $supportChip }}</p>
                </div>
                <div class="m2g-ct-aside-card m2g-ct-aside-card--live">
                    <strong>{{ $heroTrust['privacy'] }}</strong>
                    <p>{{ __('m2g_contact.form_sub') }}</p>
                </div>
                <div class="m2g-ct-aside-card m2g-ct-aside-card--gold">
                    <strong>{{ $heroTrust['regions'] }}</strong>
                    <p>{{ $contact['support_hours_full'] ?? '' }} @if(!empty($contact['timezone_label'])) · {{ $contact['timezone_label'] }} @endif</p>
                </div>
            </aside>
        </div>
    </div>
</section>

{{-- §2 Contact options --}}
<section class="m2g-pub-section">
    <div class="m2g-pub-container">
        <div class="m2g-pub-head m2g-pub-reveal" style="margin-bottom:24px;text-align:start">
            <span class="m2g-pub-head__eyebrow">{{ $brand }}</span>
            <h2 class="m2g-pub-head__title">{{ __('m2g_contact.channels_title') }} <span class="hl">{{ __('m2g_contact.channels_highlight') }}</span></h2>
            <span class="m2g-pub-head__line"></span>
            <p class="m2g-pub-head__sub" style="margin-inline:0">{{ __('m2g_contact.channels_sub') }}</p>
        </div>
        @if($serviceScope !== '')
        <p class="m2g-pub-ct-scope m2g-pub-reveal" role="note">
            <i class="fas fa-globe-americas"></i>
            <span>{{ $serviceScope }}</span>
        </p>
        @endif
        @if($hasEmail)
        <p class="m2g-pub-ct-official-email m2g-pub-reveal" role="note">
            <i class="fas fa-envelope-circle-check"></i>
            <span>{{ __('m2g_contact.official_email_note') }} <strong dir="ltr">{{ $supportEmail }}</strong></span>
        </p>
        @endif
        @if(!$hasPhone && !$hasWhatsapp)
        <p class="m2g-pub-ct-channels-empty m2g-pub-reveal">{{ __('public.contact_channels_empty_hint') }}</p>
        @endif
        <div class="m2g-pub-ct-channels" id="social-links">
            @if($hasPhone)
            <a href="tel:{{ $phoneTel }}" class="m2g-pub-ct-channel m2g-pub-reveal">
                <span class="m2g-pub-ct-channel__icon m2g-pub-ct-channel__icon--phone"><i class="fas fa-phone"></i></span>
                <strong>{{ $channelsCopy['phone']['title'] }}</strong>
                <p>{{ $channelsCopy['phone']['desc'] }}</p>
                <span class="m2g-pub-ct-channel__info" dir="ltr">{{ $supportPhone }}</span>
                <span class="m2g-pub-ct-channel__btn">{{ $channelsCopy['phone']['action'] }} <i class="fas fa-arrow-left"></i></span>
            </a>
            @endif

            @if($hasWhatsapp)
            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="m2g-pub-ct-channel m2g-pub-reveal">
                <span class="m2g-pub-ct-channel__icon m2g-pub-ct-channel__icon--wa"><i class="fab fa-whatsapp"></i></span>
                <strong>{{ $channelsCopy['whatsapp']['title'] }}</strong>
                <p>{{ $channelsCopy['whatsapp']['desc'] }}</p>
                <span class="m2g-pub-ct-channel__btn">{{ $channelsCopy['whatsapp']['action'] }} <i class="fas fa-arrow-left"></i></span>
            </a>
            @endif

            @if($hasEmail)
            <a href="mailto:{{ $supportEmail }}" class="m2g-pub-ct-channel m2g-pub-reveal">
                <span class="m2g-pub-ct-channel__icon m2g-pub-ct-channel__icon--email"><i class="fas fa-envelope"></i></span>
                <strong>{{ $channelsCopy['email']['title'] }}</strong>
                <p>{{ $channelsCopy['email']['desc'] }}</p>
                <span class="m2g-pub-ct-channel__info">{{ $supportEmail }}</span>
                <span class="m2g-pub-ct-channel__btn">{{ $channelsCopy['email']['action'] }} <i class="fas fa-arrow-left"></i></span>
            </a>
            @endif

            <a href="{{ $hasWhatsapp ? $whatsappUrl : '#contact-form' }}" @if($hasWhatsapp) target="_blank" rel="noopener noreferrer" @endif class="m2g-pub-ct-channel m2g-pub-reveal">
                <span class="m2g-pub-ct-channel__icon m2g-pub-ct-channel__icon--chat"><i class="fas fa-comments"></i></span>
                <strong>{{ $channelsCopy['chat']['title'] }}</strong>
                <p>{{ $channelsCopy['chat']['desc'] }}</p>
                <span class="m2g-pub-ct-channel__btn">{{ $channelsCopy['chat']['action'] }} <i class="fas fa-arrow-left"></i></span>
            </a>

            <div class="m2g-pub-ct-channel m2g-pub-reveal {{ !$hasSocials ? 'is-disabled' : '' }}">
                <span class="m2g-pub-ct-channel__icon m2g-pub-ct-channel__icon--social"><i class="fas fa-share-nodes"></i></span>
                <strong>{{ $channelsCopy['social']['title'] }}</strong>
                <p>{{ $channelsCopy['social']['desc'] }}</p>
                @if($hasSocials)
                <div class="m2g-pub-ct-socials">
                    @foreach($socials as $social)
                    <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $social['label'] }}">
                        <i class="{{ $social['icon'] }}"></i>
                    </a>
                    @endforeach
                </div>
                @endif
                <span class="m2g-pub-ct-channel__btn">{{ $channelsCopy['social']['action'] }}</span>
            </div>

            <a href="{{ route('public.help') }}" class="m2g-pub-ct-channel m2g-pub-reveal">
                <span class="m2g-pub-ct-channel__icon m2g-pub-ct-channel__icon--help"><i class="fas fa-circle-question"></i></span>
                <strong>{{ $channelsCopy['help']['title'] }}</strong>
                <p>{{ $channelsCopy['help']['desc'] }}</p>
                <span class="m2g-pub-ct-channel__btn">{{ $channelsCopy['help']['action'] }} <i class="fas fa-arrow-left"></i></span>
            </a>
        </div>
    </div>
</section>

{{-- §3 Form + §4 Categories --}}
<section class="m2g-pub-section m2g-pub-section--soft" id="contact-form">
    <div class="m2g-pub-container">
        <div class="m2g-pub-ct-form-wrap">
            <div class="m2g-pub-reveal">
                <span class="m2g-pub-head__eyebrow">{{ $brand }}</span>
                <h2 class="m2g-pub-head__title" style="text-align:start;margin-bottom:8px">
                    {{ __('m2g_contact.categories_title') }} <span class="hl">{{ __('m2g_contact.categories_highlight') }}</span>
                </h2>
                <p class="m2g-pub-head__sub" style="margin:0 0 20px;text-align:start;max-width:none">{{ __('m2g_contact.categories_sub') }}</p>
                <div class="m2g-pub-ct-categories">
                    @foreach($categories as $cat)
                    <button type="button"
                            class="m2g-pub-ct-cat"
                            :class="{ 'is-active': category === '{{ $cat['key'] }}' }"
                            @click="category = '{{ $cat['key'] }}'; document.getElementById('subject').value = '{{ $cat['subject'] }}'">
                        <i class="fas {{ $cat['icon'] }}"></i>
                        <span>{{ $cat['label'] }}</span>
                    </button>
                    @endforeach
                </div>
            </div>

            <div class="m2g-pub-ct-form-card m2g-pub-reveal">
                <div class="m2g-pub-head" style="margin-bottom:20px;text-align:start">
                    <h2 class="m2g-pub-head__title" style="font-size:1.25rem">
                        {{ __('m2g_contact.form_title') }} <span class="hl">{{ __('m2g_contact.form_highlight') }}</span>
                    </h2>
                    <p class="m2g-pub-head__sub" style="margin:8px 0 0;text-align:start;max-width:none">{{ __('m2g_contact.form_sub') }}</p>
                </div>

                @if(session('success'))
                <div class="m2g-pub-ct-alert" role="status">
                    <i class="fas fa-circle-check"></i>
                    <span>{{ session('success') }}</span>
                </div>
                @endif

                <form method="post" action="{{ route('public.contact.store') }}" novalidate>
                    @csrf
                    {{-- Honeypot — مخفي عن المستخدمين، يملؤه السبام الآلي --}}
                    <div style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden" aria-hidden="true">
                        <label for="website">الموقع</label>
                        <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
                        <label for="company_url">الشركة</label>
                        <input type="text" name="company_url" id="company_url" tabindex="-1" autocomplete="off">
                    </div>
                    <div class="m2g-pub-ct-field">
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required maxlength="255" placeholder=" " class="@error('name') is-error @enderror" autocomplete="name">
                        <label for="name">{{ $fields['name'] }} *</label>
                        @error('name')<p class="m2g-pub-ct-field__err">{{ $message }}</p>@enderror
                    </div>
                    <div class="m2g-pub-ct-form-row">
                        <div class="m2g-pub-ct-field">
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required maxlength="255" placeholder=" " dir="ltr" class="@error('email') is-error @enderror" autocomplete="email">
                            <label for="email">{{ $fields['email'] }} *</label>
                            @error('email')<p class="m2g-pub-ct-field__err">{{ $message }}</p>@enderror
                        </div>
                        <div class="m2g-pub-ct-field">
                            <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" maxlength="20" placeholder=" " dir="ltr" class="@error('phone') is-error @enderror" autocomplete="tel">
                            <label for="phone">{{ $fields['phone'] }} {{ $fields['phone_optional'] }}</label>
                            @error('phone')<p class="m2g-pub-ct-field__err">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div class="m2g-pub-ct-field">
                        <input type="text" name="subject" id="subject" value="{{ $prefillSubject }}" required maxlength="255" placeholder=" " class="@error('subject') is-error @enderror">
                        <label for="subject">{{ $fields['subject'] }} *</label>
                        @error('subject')<p class="m2g-pub-ct-field__err">{{ $message }}</p>@enderror
                    </div>
                    <div class="m2g-pub-ct-field">
                        <textarea name="message" id="message" required maxlength="5000" placeholder=" " class="@error('message') is-error @enderror">{{ old('message') }}</textarea>
                        <label for="message">{{ $fields['message'] }} *</label>
                        @error('message')<p class="m2g-pub-ct-field__err">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="m2g-pub-btn m2g-pub-btn--purple m2g-pub-ct-submit">
                        <i class="fas fa-paper-plane"></i> {{ __('m2g_contact.form_submit') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

{{-- §5 Response expectations --}}
<section class="m2g-pub-section">
    <div class="m2g-pub-container">
        <div class="m2g-pub-head m2g-pub-head--center m2g-pub-reveal" style="margin-bottom:32px">
            <h2 class="m2g-pub-head__title">{{ __('m2g_contact.response_title') }} <span class="hl">{{ __('m2g_contact.response_highlight') }}</span></h2>
            <span class="m2g-pub-head__line"></span>
            <p class="m2g-pub-head__sub">{{ __('m2g_contact.response_sub') }}</p>
        </div>
        <div class="m2g-pub-ct-response">
            @foreach($responseCards as $card)
            <div class="m2g-pub-ct-response__card m2g-pub-reveal">
                <i class="fas {{ $card['icon'] }}"></i>
                <strong>{{ $card['title'] }}</strong>
                <em>{{ $card['value'] }}</em>
                <span>{{ $card['desc'] }}</span>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- §6 FAQ --}}
<section class="m2g-pub-section m2g-pub-section--soft" id="faq">
    <div class="m2g-pub-container">
        <div class="m2g-pub-head m2g-pub-head--center m2g-pub-reveal" style="margin-bottom:28px">
            <h2 class="m2g-pub-head__title">{{ __('m2g_contact.faq_title') }} <span class="hl">{{ __('m2g_contact.faq_highlight') }}</span></h2>
            <span class="m2g-pub-head__line"></span>
            <p class="m2g-pub-head__sub">{{ __('m2g_contact.faq_sub') }}</p>
        </div>
        <div class="m2g-pub-faq m2g-pub-reveal" id="m2g-pub-faq" style="max-width:720px;margin-inline:auto">
            @foreach($faqItems as $i => $faq)
            <div class="m2g-pub-faq-item {{ $i === 0 ? 'is-open' : '' }}">
                <button type="button" class="m2g-pub-faq-q" aria-expanded="{{ $i === 0 ? 'true' : 'false' }}">
                    {{ $faq['q'] }} <i class="fas fa-chevron-down"></i>
                </button>
                <div class="m2g-pub-faq-a">{{ $faq['a'] }}</div>
            </div>
            @endforeach
        </div>
        <p class="text-center m2g-pub-reveal" style="margin-top:24px">
            <a href="{{ route('public.faq') }}" class="m2g-pub-btn m2g-pub-btn--outline-purple" style="display:inline-flex">
                <i class="fas fa-circle-question"></i> {{ __('public.faq_page_title') }}
            </a>
        </p>
    </div>
</section>

{{-- §7 Location (optional) --}}
@if($address !== '')
<section class="m2g-pub-section">
    <div class="m2g-pub-container">
        <div class="m2g-pub-head m2g-pub-head--center m2g-pub-reveal" style="margin-bottom:32px">
            <h2 class="m2g-pub-head__title">{{ __('m2g_contact.location_title') }} <span class="hl">{{ __('m2g_contact.location_highlight') }}</span></h2>
            <span class="m2g-pub-head__line"></span>
            <p class="m2g-pub-head__sub">{{ __('m2g_contact.location_sub') }}</p>
        </div>
        <div class="m2g-pub-ct-location m2g-pub-reveal">
            <div class="m2g-pub-ct-location__info">
                <h3><i class="fas fa-building" style="color:var(--p)"></i> {{ $brand }}</h3>
                <div class="m2g-pub-ct-location__row">
                    <i class="fas fa-location-dot"></i>
                    <span>{{ $address }}</span>
                </div>
                @if($addressNote !== '')
                <div class="m2g-pub-ct-location__row m2g-pub-ct-location__row--note">
                    <i class="fas fa-circle-info"></i>
                    <span>{{ $addressNote }}</span>
                </div>
                @endif
                <div class="m2g-pub-ct-location__row">
                    <i class="fas fa-clock"></i>
                    <span>{{ $contact['support_hours_full'] }} ({{ $contact['timezone_label'] }})</span>
                </div>
                @if($hasPhone)
                <div class="m2g-pub-ct-location__row">
                    <i class="fas fa-phone"></i>
                    <div>
                        <a href="tel:{{ $phoneTel }}" dir="ltr" style="color:var(--p);font-weight:800;text-decoration:none">{{ $supportPhone }}</a>
                        <small class="m2g-pub-ct-location__hint">{{ __('m2g_contact.service_scope_phone') }}</small>
                    </div>
                </div>
                @endif
                @if($hasEmail)
                <div class="m2g-pub-ct-location__row">
                    <i class="fas fa-envelope"></i>
                    <a href="mailto:{{ $supportEmail }}" style="color:var(--p);font-weight:800;text-decoration:none">{{ $supportEmail }}</a>
                </div>
                @endif
            </div>
            @if($mapEmbed !== '')
            <div class="m2g-pub-ct-location__map">
                <iframe src="{{ $mapEmbed }}" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="{{ __('public.contact_map_title', ['brand' => $brand]) }}"></iframe>
            </div>
            @endif
        </div>
    </div>
</section>
@endif

{{-- §8 Final CTA --}}
<section class="m2g-pub-ct-final">
    <div class="m2g-pub-container m2g-pub-reveal">
        <div class="m2g-pub-ct-final__box">
            <h2>{{ __('m2g_contact.final_title') }}</h2>
            <p>{{ __('m2g_contact.final_sub') }}</p>
            <div class="m2g-pub-ct-final__actions">
                @if($hasWhatsapp)
                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="m2g-pub-btn m2g-pub-btn--wa m2g-pub-btn--lg">
                    <i class="fab fa-whatsapp"></i> {{ __('m2g_contact.final_whatsapp') }}
                </a>
                @endif
                <a href="#contact-form" class="m2g-pub-btn m2g-pub-btn--yellow m2g-pub-btn--lg">
                    <i class="fas fa-paper-plane"></i> {{ __('m2g_contact.final_form') }}
                </a>
            </div>
        </div>
    </div>
</section>

</main>

@include('landing.m2g.footer')
@include('landing.m2g.scripts')
@include('partials.pwa-service-worker')
</body>
</html>
