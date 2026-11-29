@php
    $presets = \App\Services\SiteTestimonialImageStorage::PRESETS;
    $inputName = $inputName ?? 'image';
    $required = $required ?? false;
    $existingUrl = $existingUrl ?? null;
@endphp
<div
    class="m2g-admin-crop"
    x-data="m2gTestimonialCropper({
        presets: @js($presets),
        initialPreset: @js(old('image_preset', 'card')),
        existingUrl: @js($existingUrl)
    })"
>
    <div class="admin-field">
        <label>مقاس الصورة النهائي <span class="text-rose-500">*</span></label>
        <div class="m2g-admin-crop__presets">
            @foreach($presets as $key => $preset)
                <label class="m2g-admin-crop__preset" :class="preset === '{{ $key }}' ? 'is-on' : ''">
                    <input type="radio" name="image_preset" value="{{ $key }}" x-model="preset" class="sr-only" @change="applyPreset()">
                    <strong>{{ $preset['label'] }}</strong>
                    <span>{{ $preset['w'] }}×{{ $preset['h'] }}</span>
                </label>
            @endforeach
        </div>
        <p class="admin-field-hint">الصورة هتتقص تلقائيًا على المقاس المختار قبل الحفظ — حرّك نقطة التركيز لو محتاج.</p>
    </div>

    <div class="admin-field">
        <label>رفع الصورة @if($required)<span class="text-rose-500">*</span>@endif</label>
        <input
            type="file"
            name="{{ $inputName }}"
            accept="image/jpeg,image/png,image/webp,image/gif"
            class="admin-file-input"
            @change="onFile($event)"
            @if($required) x-bind:required="!hasExisting" @endif
        >
        @error($inputName)<p class="text-rose-600 text-xs mt-1.5 font-medium">{{ $message }}</p>@enderror
    </div>

    <input type="hidden" name="crop_focus_x" :value="focusX.toFixed(3)">
    <input type="hidden" name="crop_focus_y" :value="focusY.toFixed(3)">
    <input type="hidden" name="crop_width" :value="width">
    <input type="hidden" name="crop_height" :value="height">

    <div class="m2g-admin-crop__stage" x-show="previewUrl || hasExisting" x-cloak>
        <div class="m2g-admin-crop__frame" :style="frameStyle" @pointerdown="startDrag($event)" @pointermove="onDrag($event)" @pointerup="endDrag()" @pointerleave="endDrag()">
            <img :src="previewUrl || existingUrl" alt="" draggable="false" :style="imgStyle">
            <div class="m2g-admin-crop__mask" aria-hidden="true"></div>
            <div class="m2g-admin-crop__focus" :style="focusStyle" aria-hidden="true"></div>
        </div>
        <div class="m2g-admin-crop__meta">
            <span x-text="'المقاس: ' + width + '×' + height"></span>
            <span x-show="dragging">حرّك الصورة لتحديد الجزء المهم</span>
            <button type="button" class="admin-btn admin-btn--ghost text-xs" @click="resetFocus()" x-show="previewUrl">إعادة توسيط</button>
        </div>
    </div>

    <p class="admin-field-hint mt-2" x-show="hasExisting && !previewUrl">الصورة الحالية هتفضل لو ما رفعتش صورة جديدة.</p>
</div>

@once
@push('scripts')
<script>
function m2gTestimonialCropper(cfg) {
    const presets = cfg.presets || {};
    const initial = cfg.initialPreset || 'card';
    const p0 = presets[initial] || Object.values(presets)[0] || { w: 960, h: 720 };
    return {
        presets,
        preset: initial,
        width: p0.w,
        height: p0.h,
        focusX: 0.5,
        focusY: 0.5,
        previewUrl: '',
        existingUrl: cfg.existingUrl || '',
        hasExisting: !!cfg.existingUrl,
        naturalW: 0,
        naturalH: 0,
        dragging: false,
        lastX: 0,
        lastY: 0,
        get frameStyle() {
            const maxW = 420;
            const scale = Math.min(1, maxW / this.width);
            return {
                width: Math.round(this.width * scale) + 'px',
                height: Math.round(this.height * scale) + 'px',
                aspectRatio: this.width + ' / ' + this.height,
            };
        },
        get imgStyle() {
            if (!this.naturalW || !this.naturalH) {
                return { width: '100%', height: '100%', objectFit: 'cover', objectPosition: (this.focusX * 100) + '% ' + (this.focusY * 100) + '%' };
            }
            const srcRatio = this.naturalW / this.naturalH;
            const dstRatio = this.width / this.height;
            let wPct, hPct;
            if (srcRatio > dstRatio) {
                hPct = 100;
                wPct = (srcRatio / dstRatio) * 100;
            } else {
                wPct = 100;
                hPct = (dstRatio / srcRatio) * 100;
            }
            const left = -((wPct - 100) * this.focusX);
            const top = -((hPct - 100) * this.focusY);
            return {
                width: wPct + '%',
                height: hPct + '%',
                maxWidth: 'none',
                position: 'absolute',
                left: left + '%',
                top: top + '%',
                userSelect: 'none',
                pointerEvents: 'none',
            };
        },
        get focusStyle() {
            return { left: (this.focusX * 100) + '%', top: (this.focusY * 100) + '%' };
        },
        applyPreset() {
            const p = this.presets[this.preset] || { w: 960, h: 720 };
            this.width = p.w;
            this.height = p.h;
        },
        onFile(e) {
            const file = e.target.files && e.target.files[0];
            if (!file) return;
            if (this.previewUrl) URL.revokeObjectURL(this.previewUrl);
            this.previewUrl = URL.createObjectURL(file);
            const img = new Image();
            img.onload = () => {
                this.naturalW = img.naturalWidth;
                this.naturalH = img.naturalHeight;
                this.resetFocus();
            };
            img.src = this.previewUrl;
        },
        resetFocus() { this.focusX = 0.5; this.focusY = 0.5; },
        startDrag(e) {
            this.dragging = true;
            this.lastX = e.clientX;
            this.lastY = e.clientY;
            e.currentTarget.setPointerCapture?.(e.pointerId);
        },
        onDrag(e) {
            if (!this.dragging) return;
            const dx = e.clientX - this.lastX;
            const dy = e.clientY - this.lastY;
            this.lastX = e.clientX;
            this.lastY = e.clientY;
            const rect = e.currentTarget.getBoundingClientRect();
            this.focusX = Math.min(1, Math.max(0, this.focusX - dx / Math.max(1, rect.width)));
            this.focusY = Math.min(1, Math.max(0, this.focusY - dy / Math.max(1, rect.height)));
        },
        endDrag() { this.dragging = false; },
    };
}
</script>
@endpush
@push('styles')
<style>
.m2g-admin-crop__presets { display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 8px; margin-top: 6px; }
.m2g-admin-crop__preset {
  display: grid; gap: 2px; padding: 10px 12px; border: 2px solid #e2e8f0; border-radius: 12px;
  background: #fff; cursor: pointer; text-align: center;
}
.m2g-admin-crop__preset strong { font-size: .82rem; color: #0f172a; }
.m2g-admin-crop__preset span { font-size: .72rem; color: #64748b; }
.m2g-admin-crop__preset.is-on { border-color: var(--admin-primary, #6B2D9B); background: rgba(107,45,155,.05); }
.m2g-admin-crop__stage { margin-top: 12px; }
.m2g-admin-crop__frame {
  position: relative; overflow: hidden; border-radius: 16px; border: 1px solid #e2e8f0;
  background: #0f172a; margin-inline: auto; touch-action: none; cursor: grab;
}
.m2g-admin-crop__frame:active { cursor: grabbing; }
.m2g-admin-crop__mask {
  position: absolute; inset: 0; box-shadow: inset 0 0 0 2px rgba(255,255,255,.55);
  pointer-events: none; border-radius: inherit;
}
.m2g-admin-crop__focus {
  position: absolute; width: 14px; height: 14px; border-radius: 50%;
  background: #3EC4FF; border: 2px solid #fff; transform: translate(-50%, -50%);
  pointer-events: none; box-shadow: 0 0 0 4px rgba(62,196,255,.25);
}
.m2g-admin-crop__meta {
  display: flex; flex-wrap: wrap; gap: 10px; align-items: center; justify-content: space-between;
  margin-top: 8px; font-size: .78rem; color: #64748b;
}
</style>
@endpush
@endonce
