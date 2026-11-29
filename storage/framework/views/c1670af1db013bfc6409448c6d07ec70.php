
<?php
    $thmanyah = [
        'sans-300' => 'fonts/thmanyah/sans/thmanyah-sans-Light.ttf',
        'sans-400' => 'fonts/thmanyah/sans/thmanyah-sans-Regular.ttf',
        'sans-500' => 'fonts/thmanyah/sans/thmanyah-sans-Medium.ttf',
        'sans-700' => 'fonts/thmanyah/sans/thmanyah-sans-Bold.ttf',
        'sans-900' => 'fonts/thmanyah/sans/thmanyah-sans-Black.ttf',
        'display-300' => 'fonts/thmanyah/serif-display/thmanyah-serif-display-Light.ttf',
        'display-400' => 'fonts/thmanyah/serif-display/thmanyah-serif-display-Regular.ttf',
        'display-500' => 'fonts/thmanyah/serif-display/thmanyah-serif-display-Medium.ttf',
        'display-700' => 'fonts/thmanyah/serif-display/thmanyah-serif-display-Bold.ttf',
        'display-900' => 'fonts/thmanyah/serif-display/thmanyah-serif-display-Black.ttf',
        'text-300' => 'fonts/thmanyah/serif-text/thmanyah-serif-text-Light.ttf',
        'text-400' => 'fonts/thmanyah/serif-text/thmanyah-serif-text-Regular.ttf',
        'text-500' => 'fonts/thmanyah/serif-text/thmanyah-serif-text-Medium.ttf',
        'text-700' => 'fonts/thmanyah/serif-text/thmanyah-serif-text-Bold.ttf',
        'text-900' => 'fonts/thmanyah/serif-text/thmanyah-serif-text-Black.ttf',
    ];
?>
<link rel="preload" href="<?php echo e(asset($thmanyah['sans-500'])); ?>" as="font" type="font/ttf" crossorigin>
<link rel="preload" href="<?php echo e(asset($thmanyah['sans-700'])); ?>" as="font" type="font/ttf" crossorigin>
<link rel="preload" href="<?php echo e(asset($thmanyah['text-500'])); ?>" as="font" type="font/ttf" crossorigin>
<link rel="preload" href="<?php echo e(asset($thmanyah['display-700'])); ?>" as="font" type="font/ttf" crossorigin>
<style>
/* Thmanyah Sans */
@font-face { font-family: "Thmanyah Sans"; src: url("<?php echo e(asset($thmanyah['sans-300'])); ?>") format("truetype"); font-weight: 300; font-style: normal; font-display: swap; }
@font-face { font-family: "Thmanyah Sans"; src: url("<?php echo e(asset($thmanyah['sans-400'])); ?>") format("truetype"); font-weight: 400; font-style: normal; font-display: swap; }
@font-face { font-family: "Thmanyah Sans"; src: url("<?php echo e(asset($thmanyah['sans-500'])); ?>") format("truetype"); font-weight: 500; font-style: normal; font-display: swap; }
@font-face { font-family: "Thmanyah Sans"; src: url("<?php echo e(asset($thmanyah['sans-500'])); ?>") format("truetype"); font-weight: 600; font-style: normal; font-display: swap; }
@font-face { font-family: "Thmanyah Sans"; src: url("<?php echo e(asset($thmanyah['sans-700'])); ?>") format("truetype"); font-weight: 700; font-style: normal; font-display: swap; }
@font-face { font-family: "Thmanyah Sans"; src: url("<?php echo e(asset($thmanyah['sans-700'])); ?>") format("truetype"); font-weight: 800; font-style: normal; font-display: swap; }
@font-face { font-family: "Thmanyah Sans"; src: url("<?php echo e(asset($thmanyah['sans-900'])); ?>") format("truetype"); font-weight: 900; font-style: normal; font-display: swap; }

/* Thmanyah Display (serif-display) — titles */
@font-face { font-family: "Thmanyah Display"; src: url("<?php echo e(asset($thmanyah['display-300'])); ?>") format("truetype"); font-weight: 300; font-style: normal; font-display: swap; }
@font-face { font-family: "Thmanyah Display"; src: url("<?php echo e(asset($thmanyah['display-400'])); ?>") format("truetype"); font-weight: 400; font-style: normal; font-display: swap; }
@font-face { font-family: "Thmanyah Display"; src: url("<?php echo e(asset($thmanyah['display-500'])); ?>") format("truetype"); font-weight: 500; font-style: normal; font-display: swap; }
@font-face { font-family: "Thmanyah Display"; src: url("<?php echo e(asset($thmanyah['display-500'])); ?>") format("truetype"); font-weight: 600; font-style: normal; font-display: swap; }
@font-face { font-family: "Thmanyah Display"; src: url("<?php echo e(asset($thmanyah['display-700'])); ?>") format("truetype"); font-weight: 700; font-style: normal; font-display: swap; }
@font-face { font-family: "Thmanyah Display"; src: url("<?php echo e(asset($thmanyah['display-700'])); ?>") format("truetype"); font-weight: 800; font-style: normal; font-display: swap; }
@font-face { font-family: "Thmanyah Display"; src: url("<?php echo e(asset($thmanyah['display-900'])); ?>") format("truetype"); font-weight: 900; font-style: normal; font-display: swap; }

/* Thmanyah Text (serif-text) — body on screen */
@font-face { font-family: "Thmanyah Text"; src: url("<?php echo e(asset($thmanyah['text-300'])); ?>") format("truetype"); font-weight: 300; font-style: normal; font-display: swap; }
@font-face { font-family: "Thmanyah Text"; src: url("<?php echo e(asset($thmanyah['text-400'])); ?>") format("truetype"); font-weight: 400; font-style: normal; font-display: swap; }
@font-face { font-family: "Thmanyah Text"; src: url("<?php echo e(asset($thmanyah['text-500'])); ?>") format("truetype"); font-weight: 500; font-style: normal; font-display: swap; }
@font-face { font-family: "Thmanyah Text"; src: url("<?php echo e(asset($thmanyah['text-500'])); ?>") format("truetype"); font-weight: 600; font-style: normal; font-display: swap; }
@font-face { font-family: "Thmanyah Text"; src: url("<?php echo e(asset($thmanyah['text-700'])); ?>") format("truetype"); font-weight: 700; font-style: normal; font-display: swap; }
@font-face { font-family: "Thmanyah Text"; src: url("<?php echo e(asset($thmanyah['text-700'])); ?>") format("truetype"); font-weight: 800; font-style: normal; font-display: swap; }
@font-face { font-family: "Thmanyah Text"; src: url("<?php echo e(asset($thmanyah['text-900'])); ?>") format("truetype"); font-weight: 900; font-style: normal; font-display: swap; }

:root {
  --font-thmanyah-sans: "Thmanyah Sans", "Segoe UI", Tahoma, sans-serif;
  --font-thmanyah-display: "Thmanyah Display", "Thmanyah Sans", serif;
  --font-thmanyah-text: "Thmanyah Text", "Thmanyah Sans", serif;
  --font: var(--font-thmanyah-sans);
  --font-display: var(--font-thmanyah-display);
  --font-brand: var(--font-thmanyah-sans);
}

html {
  -webkit-text-size-adjust: 100%;
  text-size-adjust: 100%;
}

html, body {
  font-family: var(--font-thmanyah-sans);
  font-weight: 500;
  font-synthesis: none;
  font-kerning: normal;
  font-optical-sizing: auto;
  text-rendering: optimizeLegibility;
  -webkit-font-smoothing: auto;
  -moz-osx-font-smoothing: auto;
  letter-spacing: 0;
  word-spacing: normal;
}

/* UI chrome / captions → Sans */
button, input, select, textarea,
.m2g-pub-nav, .m2g-pub-nav__links a, .m2g-pub-nav__login, .m2g-pub-nav__signup,
.m2g-pub-btn, .m2g-btn, .m2g-link, .m2g-search, .m2g-chooser__label,
.m2g-chooser__cta, .m2g-card__tag, .m2g-pub-lang__opt {
  font-family: var(--font-thmanyah-sans) !important;
  font-synthesis: none;
  letter-spacing: 0 !important;
}

/* Titles → Display Bold */
h1, h2, h3, h4,
.m2g-pub-head__title, .m2g-pub-hero__title,
.m2g-hero__title, .m2g-sec__head h2, .m2g-final h2 {
  font-family: var(--font-thmanyah-display) !important;
  font-weight: 700;
  font-synthesis: none;
  letter-spacing: 0 !important;
  line-height: 1.35;
  text-wrap: balance;
}

/* Body copy on screen → Text Medium */
p, li, .m2g-hero__lead, .m2g-sec__head p, .m2g-chooser__desc,
.m2g-step p, .m2g-card__body p, .m2g-faq p, .m2g-teacher p,
.m2g-pub-head__sub, .m2g-pub-hero__lead {
  font-family: var(--font-thmanyah-text) !important;
  font-weight: 500;
  font-synthesis: none;
  letter-spacing: 0 !important;
  line-height: 1.75;
}

/* Clearer default sizes for Arabic UI */
body.m2g-pub-home,
body.m2g-home {
  font-size: 16.5px;
  line-height: 1.7;
}

.m2g-pub-nav__links a {
  font-size: 0.95rem !important;
  font-weight: 700 !important;
  letter-spacing: 0 !important;
}

.m2g-pub-nav__login,
.m2g-pub-nav__signup,
.m2g-pub-btn,
.m2g-btn,
.m2g-search__submit,
.m2g-chooser__cta {
  font-weight: 700 !important;
  letter-spacing: 0 !important;
}

.m2g-hero__title {
  font-size: clamp(1.65rem, 3.4vw, 2.35rem) !important;
  font-weight: 700 !important;
  line-height: 1.35 !important;
}

.m2g-hero__lead {
  font-size: 1.08rem !important;
  line-height: 1.8 !important;
}

.m2g-sec__head h2 {
  font-size: clamp(1.45rem, 3vw, 1.95rem) !important;
  font-weight: 700 !important;
}

.m2g-chooser__label,
.m2g-step h3,
.m2g-card__body h3,
.m2g-teacher h3 {
  font-family: var(--font-thmanyah-sans) !important;
  font-weight: 700 !important;
  letter-spacing: 0 !important;
}
</style>
<?php /**PATH /Users/cityphone/Documents/math2go/resources/views/partials/thmanyah-fonts.blade.php ENDPATH**/ ?>