@php($c = config('brand.colors'))
    :root {
        /* أزرق — اللون الرئيسي (أزرار، روابط، شريط التقدّم) */
        --edu-primary: {{ $c['blue'] }};
        --edu-primary-dark: {{ $c['blue_dark'] }};
        --edu-primary-light: {{ $c['blue_light'] }};
        --edu-primary-rgb: {{ $c['blue_rgb'] }};

        /* بنفسجي — تمييز وثانوي */
        --edu-purple: {{ $c['purple'] }};
        --edu-purple-dark: {{ $c['purple_dark'] }};
        --edu-purple-light: {{ $c['purple_light'] }};
        --edu-purple-rgb: {{ $c['purple_rgb'] }};

        /* أصفر — تمييز وشارات */
        --edu-accent: {{ $c['yellow'] }};
        --edu-accent-dark: {{ $c['yellow_dark'] }};
        --edu-accent-light: {{ $c['yellow_light'] }};
        --edu-accent-rgb: {{ $c['yellow_rgb'] }};

        --edu-navy: #111827;
        --edu-text: #111827;
        --edu-muted: #6B7280;
        --edu-bg: #FAFBFC;
        --edu-radius: 24px;
        --edu-radius-sm: 14px;
        --edu-shadow: 0 12px 40px -12px rgba(17, 24, 39, 0.22);
        --edu-font: 'Rubik', system-ui, sans-serif;
        --edu-gradient-cta: linear-gradient(135deg, #111827 0%, #030712 100%);
        --edu-gradient-auth: linear-gradient(145deg, #FAFBFC 0%, #FFFFFF 100%);
    }
