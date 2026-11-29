{{-- About hero — shapes & SVG illustrations only (no 3D photo) --}}
<div class="m2g-pub-ab-scene" aria-hidden="true">
    <div class="m2g-pub-ab-scene__deco">
        <span class="m2g-pub-ab-scene__glow"></span>
        <span class="m2g-pub-ab-scene__ring m2g-pub-ab-scene__ring--1"></span>
        <span class="m2g-pub-ab-scene__ring m2g-pub-ab-scene__ring--2"></span>
        <span class="m2g-pub-ab-scene__blob m2g-pub-ab-scene__blob--1"></span>
        <span class="m2g-pub-ab-scene__blob m2g-pub-ab-scene__blob--2"></span>
        <span class="m2g-pub-ab-scene__dot m2g-pub-ab-scene__dot--1"></span>
        <span class="m2g-pub-ab-scene__dot m2g-pub-ab-scene__dot--2"></span>
        <span class="m2g-pub-ab-scene__dot m2g-pub-ab-scene__dot--3"></span>
        <span class="m2g-pub-ab-scene__spark m2g-pub-ab-scene__spark--1">✦</span>
        <span class="m2g-pub-ab-scene__spark m2g-pub-ab-scene__spark--2">✦</span>
        <span class="m2g-pub-ab-scene__cross"></span>
        <span class="m2g-pub-ab-scene__shape m2g-pub-ab-scene__shape--sq"></span>
        <span class="m2g-pub-ab-scene__shape m2g-pub-ab-scene__shape--tri"></span>
    </div>

    {{-- Main illustration — learning journey --}}
    <svg class="m2g-pub-ab-scene__main" viewBox="0 0 420 380" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="abGradPurple" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#8B5CF6"/>
                <stop offset="100%" stop-color="#5B21B6"/>
            </linearGradient>
            <linearGradient id="abGradGold" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#FCD34D"/>
                <stop offset="100%" stop-color="#F59E0B"/>
            </linearGradient>
            <filter id="abSoftShadow" x="-20%" y="-20%" width="140%" height="140%">
                <feDropShadow dx="0" dy="8" stdDeviation="12" flood-color="#4C1D95" flood-opacity="0.25"/>
            </filter>
        </defs>

        {{-- Orbit path --}}
        <ellipse cx="210" cy="190" rx="165" ry="58" stroke="rgba(255,255,255,0.12)" stroke-width="1.5" stroke-dasharray="8 10" transform="rotate(-12 210 190)"/>

        {{-- Platform base --}}
        <ellipse cx="210" cy="318" rx="120" ry="18" fill="rgba(0,0,0,0.12)"/>

        {{-- Open book --}}
        <g filter="url(#abSoftShadow)" transform="translate(210 248)">
            <path d="M-72 -8 C-72 -28 -8 -36 0 -36 C8 -36 72 -28 72 -8 V36 C8 28 -8 28 -72 36 Z" fill="rgba(255,255,255,0.95)"/>
            <path d="M0 -36 V36" stroke="#EDE9FE" stroke-width="2"/>
            <path d="M-56 -4 C-28 -12 0 -12 0 -12 C0 -12 28 -12 56 -4" stroke="#A78BFA" stroke-width="2" fill="none"/>
            <path d="M-48 8 H-12 M12 8 H48" stroke="#C4B5FD" stroke-width="2" stroke-linecap="round"/>
            <path d="M-48 20 H-20 M20 20 H48" stroke="#DDD6FE" stroke-width="2" stroke-linecap="round"/>
        </g>

        {{-- Stacked cards behind --}}
        <rect x="118" y="148" width="88" height="108" rx="16" fill="rgba(255,255,255,0.08)" stroke="rgba(255,255,255,0.18)" stroke-width="1.5" transform="rotate(-8 162 202)"/>
        <rect x="214" y="138" width="88" height="108" rx="16" fill="rgba(255,255,255,0.1)" stroke="rgba(255,255,255,0.22)" stroke-width="1.5" transform="rotate(6 258 192)"/>

        {{-- Center card — graduation cap --}}
        <g filter="url(#abSoftShadow)" transform="translate(210 168)">
            <rect x="-64" y="-52" width="128" height="128" rx="28" fill="url(#abGradPurple)"/>
            <path d="M-36 -8 L0 -24 L36 -8 L0 6 Z" fill="rgba(255,255,255,0.92)"/>
            <path d="M-20 4 V20 C-8 26 8 26 20 20 V4" stroke="rgba(255,255,255,0.75)" stroke-width="2.5" fill="none"/>
            <circle cx="36" cy="-20" r="10" fill="url(#abGradGold)"/>
            <path d="M32 -20 L36 -24 L40 -20 L36 -16 Z" fill="#92400E"/>
        </g>

        {{-- Floating nodes --}}
        <g class="m2g-pub-ab-scene__node m2g-pub-ab-scene__node--1">
            <circle cx="72" cy="118" r="28" fill="rgba(255,255,255,0.12)" stroke="rgba(255,255,255,0.25)" stroke-width="1.5"/>
            <path d="M62 118 L68 124 L82 110" stroke="#FBBF24" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
        </g>
        <g class="m2g-pub-ab-scene__node m2g-pub-ab-scene__node--2">
            <circle cx="348" cy="132" r="26" fill="rgba(251,191,36,0.15)" stroke="rgba(251,191,36,0.35)" stroke-width="1.5"/>
            <path d="M340 128 H356 M348 120 V136" stroke="#FBBF24" stroke-width="2.5" stroke-linecap="round"/>
        </g>
        <g class="m2g-pub-ab-scene__node m2g-pub-ab-scene__node--3">
            <circle cx="338" cy="248" r="24" fill="rgba(255,255,255,0.1)" stroke="rgba(255,255,255,0.2)" stroke-width="1.5"/>
            <path d="M328 248 H348 M338 238 V258" stroke="rgba(255,255,255,0.6)" stroke-width="2" stroke-linecap="round"/>
        </g>

        {{-- Connection lines --}}
        <path d="M100 118 Q155 90 146 116" stroke="rgba(255,255,255,0.2)" stroke-width="1.5" stroke-dasharray="4 6"/>
        <path d="M322 132 Q260 100 274 116" stroke="rgba(255,255,255,0.2)" stroke-width="1.5" stroke-dasharray="4 6"/>
        <path d="M314 248 Q260 210 246 200" stroke="rgba(255,255,255,0.15)" stroke-width="1.5" stroke-dasharray="4 6"/>

        {{-- Stars --}}
        <path d="M54 68 L56 74 L62 74 L57 78 L59 84 L54 80 L49 84 L51 78 L46 74 L52 74 Z" fill="#FBBF24" opacity="0.85"/>
        <path d="M368 88 L370 93 L375 93 L371 96 L373 101 L368 98 L363 101 L365 96 L361 93 L366 93 Z" fill="rgba(255,255,255,0.7)"/>
        <path d="M380 200 L381.5 204 L386 204 L382.5 206.5 L384 210 L380 207.5 L376 210 L377.5 206.5 L374 204 L378.5 204 Z" fill="#FBBF24" opacity="0.6"/>

        {{-- Pencil --}}
        <g transform="translate(88 268) rotate(-35)">
            <rect x="0" y="0" width="56" height="14" rx="4" fill="url(#abGradGold)"/>
            <polygon points="56,0 68,7 56,14" fill="#F59E0B"/>
            <rect x="8" y="3" width="36" height="8" rx="2" fill="rgba(255,255,255,0.35)"/>
        </g>

        {{-- Lightbulb --}}
        <g transform="translate(330 290)">
            <circle cx="0" cy="0" r="18" fill="rgba(251,191,36,0.2)" stroke="#FBBF24" stroke-width="1.5"/>
            <path d="M-8 -6 C-8 -14 8 -14 8 -6 C8 2 4 6 4 10 H-4 C-4 6 -8 2 -8 -6" fill="#FDE68A" stroke="#F59E0B" stroke-width="1.5"/>
            <rect x="-5" y="10" width="10" height="4" rx="2" fill="#D97706"/>
        </g>
    </svg>

    {{-- Floating mini cards --}}
    <div class="m2g-pub-ab-scene__chip m2g-pub-ab-scene__chip--1">
        <i class="fas fa-book-open"></i>
        <span>{{ __('public.about_scene_interactive') }}</span>
    </div>
    <div class="m2g-pub-ab-scene__chip m2g-pub-ab-scene__chip--2">
        <i class="fas fa-certificate"></i>
        <span>{{ __('public.about_scene_certs') }}</span>
    </div>
    <div class="m2g-pub-ab-scene__chip m2g-pub-ab-scene__chip--3">
        <i class="fas fa-chart-line"></i>
        <span>{{ __('public.about_scene_followup') }}</span>
    </div>
</div>
