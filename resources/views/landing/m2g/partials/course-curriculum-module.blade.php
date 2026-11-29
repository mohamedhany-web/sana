@php
    $moduleId = is_string($module['id'] ?? null) ? $module['id'] : (string) ($module['id'] ?? uniqid());
    $itemCount = count($module['items'] ?? []);
    $padding = ($depth ?? 0) > 0 ? 'margin-inline-start:16px' : '';
@endphp
<div class="m2g-pub-cd-module" style="{{ $padding }}"
     :class="openModules.includes('{{ $moduleId }}') && 'is-open'">
    <button type="button" class="m2g-pub-cd-module__toggle"
            @click="openModules.includes('{{ $moduleId }}') ? openModules = openModules.filter(id => id !== '{{ $moduleId }}') : openModules.push('{{ $moduleId }}')">
        <div>
            <strong>{{ $module['title'] ?? __('public.curriculum_module_fallback') }}</strong>
            @if(!empty($module['description']))
                <span style="display:block;font-size:0.75rem;color:var(--muted);font-weight:600;margin-top:4px">{{ Str::limit($module['description'], 80) }}</span>
            @endif
        </div>
        <span>
            {{ __('public.curriculum_items_count', ['count' => $itemCount]) }}
            <i class="fas fa-chevron-down chevron"></i>
        </span>
    </button>
    <div class="m2g-pub-cd-module__body">
        @foreach($module['items'] ?? [] as $item)
            <div class="m2g-pub-cd-lesson">
                <span class="m2g-pub-cd-lesson__icon"><i class="fas {{ $item['icon'] ?? 'fa-play-circle' }}"></i></span>
                <span>{{ $item['title'] ?? '' }}</span>
                <span class="m2g-pub-cd-lesson__meta">{{ $item['type_label'] ?? '' }}@if(!empty($item['duration'])) · {{ __('public.curriculum_minutes_short', ['n' => $item['duration']]) }}@endif</span>
            </div>
        @endforeach
        @foreach($module['children'] ?? [] as $child)
            @include('landing.m2g.partials.course-curriculum-module', ['module' => $child, 'depth' => ($depth ?? 0) + 1])
        @endforeach
    </div>
</div>
