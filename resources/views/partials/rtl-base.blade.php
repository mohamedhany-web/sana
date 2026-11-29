{{-- اتجاه الواجهة + خط Thmanyah --}}
@include('partials.thmanyah-fonts')
<style>
    html[dir="rtl"], html[dir="rtl"] body {
        direction: rtl;
        text-align: right;
        font-family: var(--font-thmanyah-sans);
        font-synthesis: none;
        letter-spacing: 0;
    }
    html[dir="ltr"], html[dir="ltr"] body {
        direction: ltr;
        text-align: left;
        font-family: var(--font-thmanyah-sans);
        font-synthesis: none;
        letter-spacing: 0;
    }
    html[dir="ltr"] input:not([dir="rtl"]),
    html[dir="ltr"] textarea:not([dir="rtl"]),
    html[dir="ltr"] select:not([dir="rtl"]) {
        text-align: left;
    }
    html[dir="rtl"] input:not([dir="ltr"]),
    html[dir="rtl"] textarea:not([dir="ltr"]),
    html[dir="rtl"] select:not([dir="ltr"]) {
        text-align: right;
    }
</style>
