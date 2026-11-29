@php
    $list = ($homeInstructors ?? collect())->take(8);
    $arrow = str_starts_with((string) app()->getLocale(), 'en') ? 'right' : 'left';
@endphp
@if($list->isNotEmpty())
<section class="m2g-sec m2g-sec--white m2g-reveal" id="instructors">
    <div class="m2g-wrap">
        <div class="m2g-sec__row m2g-reveal">
            <div class="m2g-sec__head">
                <h2>{{ __('public.home_teachers_block_title') }}</h2>
                <p>{{ __('public.home_teachers_block_sub') }}</p>
            </div>
            <a class="m2g-link" href="{{ \App\Support\Math2goBrand::liveInstructorsUrl('one_to_one') }}">
                {{ __('public.view_all') }} <i class="fas fa-arrow-{{ $arrow }}"></i>
            </a>
        </div>

        <div class="m2g-rail m2g-reveal-stagger">
                @foreach($list as $p)
                    @php
                        $name = $p->user->name ?? __('public.home_teacher_fallback');
                        $headline = $p->headline ?? __('public.home_teacher_headline_fallback');
                        $photo = $p->photo_path ? $p->photo_url : null;
                    @endphp
                    <a href="{{ route('public.instructors.show', $p->user) }}" class="m2g-teacher m2g-reveal">
                        <div class="m2g-teacher__av">
                            @if($photo)
                                <img src="{{ $photo }}" alt="{{ $name }}" loading="lazy">
                            @else
                                {{ mb_substr($name, 0, 1) }}
                            @endif
                        </div>
                        <h3>{{ $name }}</h3>
                        <p>{{ Str::limit($headline, 32) }}</p>
                    </a>
                @endforeach
            </div>
    </div>
</section>
@endif
