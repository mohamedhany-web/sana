@php
    $canEnrollPublicly = $canEnrollPublicly ?? true;
    $contactSupport = $course->usesContactSupportPricing();
    $isPaid = ! $contactSupport && $course->effectivePurchasePrice() > 0 && !($course->is_free ?? false);
    $blockClass = ($block ?? false) ? 'm2g-pub-course-cta m2g-pub-course-cta--block' : 'm2g-pub-course-cta';
    $variant = $variant ?? 'primary';
@endphp

@if(! $canEnrollPublicly && !($isEnrolled ?? false))
    <a href="{{ route('public.instructors.index') }}" class="{{ $blockClass }} {{ $class ?? '' }}">
        <i class="fas fa-calendar-check"></i>
        <span>{{ __('public.courses_launch_cta_book') }}</span>
    </a>
@elseif($contactSupport)
    <a href="{{ $course->supportWhatsAppUrl() }}" target="_blank" rel="noopener noreferrer" class="{{ $blockClass }} m2g-pub-course-cta--whatsapp {{ $class ?? '' }}">
        <i class="fab fa-whatsapp"></i>
        <span>{{ __('public.course_contact_support') }}</span>
    </a>
@else
    @auth
        @if($isEnrolled ?? false)
            <a href="{{ route('my-courses.show', $course) }}" class="{{ $blockClass }} {{ $class ?? '' }}">
                <i class="fas fa-play-circle"></i>
                <span>{{ __('public.start_learning_now') }}</span>
            </a>
        @elseif($isPaid)
            <a href="{{ route('public.course.checkout', $course->id) }}" class="{{ $blockClass }} {{ $class ?? '' }}">
                <i class="fas fa-graduation-cap"></i>
                <span>{{ __('public.buy_now') }}</span>
            </a>
        @else
            <form action="{{ route('public.course.enroll.free', $course->id) }}" method="POST" @if($block ?? false) class="w-full" @endif>
                @csrf
                <button type="submit" class="{{ $blockClass }} m2g-pub-course-cta--free {{ $class ?? '' }}">
                    <i class="fas fa-gift"></i>
                    <span>{{ __('public.register_free') }}</span>
                </button>
            </form>
        @endif
    @else
        @if($isPaid)
            <a href="{{ route('register', ['redirect' => route('public.course.checkout', $course->id)]) }}" class="{{ $blockClass }} {{ $class ?? '' }}">
                <i class="fas fa-graduation-cap"></i>
                <span>{{ __('public.buy_now') }}</span>
            </a>
        @else
            <a href="{{ route('register', ['redirect' => route('public.course.show', $course->id)]) }}" class="{{ $blockClass }} m2g-pub-course-cta--free {{ $class ?? '' }}">
                <i class="fas fa-gift"></i>
                <span>{{ __('public.register_free') }}</span>
            </a>
        @endif
    @endguest
@endif
