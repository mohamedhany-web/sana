@if(!empty($curriculum))
<div class="m2g-pub-cd-curriculum" x-data="{ openModules: @js(collect($curriculum)->pluck('id')->map(fn ($id) => (string) $id)->values()->all()) }">
    @foreach($curriculum as $module)
        @include('landing.m2g.partials.course-curriculum-module', ['module' => $module, 'depth' => 0])
    @endforeach
</div>
@else
<p class="m2g-pub-cd-section__sub">{{ __('public.curriculum_empty') }}</p>
@endif
