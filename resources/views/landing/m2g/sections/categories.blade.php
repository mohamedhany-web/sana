@php
    $cats = [];
    if (isset($homeSubjects) && $homeSubjects->isNotEmpty()) {
        $palette = [
            ['emoji' => '🔢', 'bg' => 'linear-gradient(145deg,#EDE9FE,#C4B5FD)'],
            ['emoji' => '🔬', 'bg' => 'linear-gradient(145deg,#D1FAE5,#6EE7B7)'],
            ['emoji' => '💻', 'bg' => 'linear-gradient(145deg,#DBEAFE,#93C5FD)'],
            ['emoji' => '🌍', 'bg' => 'linear-gradient(145deg,#FFEDD5,#FDBA74)'],
            ['emoji' => '🤖', 'bg' => 'linear-gradient(145deg,#F3E8FF,#D8B4FE)'],
            ['emoji' => '🦾', 'bg' => 'linear-gradient(145deg,#CCFBF1,#5EEAD4)'],
            ['emoji' => '📚', 'bg' => 'linear-gradient(145deg,#FCE7F3,#F9A8D4)'],
        ];
        $cats = $homeSubjects->take(7)->values()->map(function ($sub, $i) use ($palette) {
            $p = $palette[$i % count($palette)];

            return [
                'name' => $sub['name'],
                'emoji' => $p['emoji'],
                'bg' => $p['bg'],
                'url' => $sub['url'],
            ];
        })->all();
    }
@endphp
@if(count($cats) > 0)
<section class="m2g-pub-section" id="categories">
    <div class="m2g-pub-container">
        <div class="m2g-pub-head-row m2g-pub-reveal">
            <div class="m2g-pub-head">
                <h2 class="m2g-pub-head__title">{{ __('public.home_categories_title') }} <span class="hl">{{ __('public.home_categories_title_hl') }}</span></h2>
                <span class="m2g-pub-head__line"></span>
            </div>
            <a href="{{ route('public.courses') }}" class="m2g-pub-link-more">{{ __('public.view_all') }} <i class="fas fa-arrow-{{ app()->getLocale() === 'en' ? 'right' : 'left' }}"></i></a>
        </div>
        <div class="m2g-pub-cats-row m2g-pub-reveal">
            @foreach($cats as $cat)
            <a href="{{ $cat['url'] ?? route('public.courses') }}" class="m2g-pub-cat-m" style="background:{{ $cat['bg'] }}">
                <span class="m2g-pub-cat-m__emoji">{{ $cat['emoji'] }}</span>
                <span class="m2g-pub-cat-m__name">{{ $cat['name'] }}</span>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif
