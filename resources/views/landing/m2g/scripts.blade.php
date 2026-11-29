<script>
(function () {
    var nav = document.getElementById('m2g-pub-nav');
    var progress = document.getElementById('m2g-pub-scroll-progress');
    var toggle = document.getElementById('m2g-pub-mobile-toggle');
    var menu = document.getElementById('m2g-pub-mobile-menu');
    var backdrop = document.getElementById('m2g-pub-mobile-backdrop');

    function onScroll() {
        var y = window.scrollY || document.documentElement.scrollTop;
        var solidChrome = document.body.classList.contains('m2g-pub-courses-page')
            || document.body.classList.contains('m2g-pricing')
            || document.body.classList.contains('m2g-contact')
            || document.body.classList.contains('m2g-v2')
            || document.body.classList.contains('m2g-home');
        if (nav) {
            nav.classList.toggle('is-scrolled', y > 20);
            if (solidChrome) {
                // Light product chrome — never flip to transparent hero nav
                nav.classList.add('is-solid');
                nav.classList.remove('m2g-pub-nav--hero');
            } else {
                nav.classList.toggle('is-solid', y > 60);
                nav.classList.toggle('m2g-pub-nav--hero', y <= 60);
            }
        }
        var h = document.documentElement.scrollHeight - window.innerHeight;
        if (progress) progress.style.width = (h > 0 ? (y / h) * 100 : 0) + '%';
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    function setMenuOpen(open) {
        if (!menu || !toggle) return;
        menu.classList.toggle('is-open', open);
        menu.setAttribute('aria-hidden', open ? 'false' : 'true');
        nav?.classList.toggle('is-menu-open', open);
        document.body.classList.toggle('m2g-pub-menu-open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggle.setAttribute('aria-label', open ? @json(__('public.nav_close_menu')) : @json(__('public.nav_open_menu')));
        var icon = toggle.querySelector('i');
        if (icon) icon.className = open ? 'fas fa-times' : 'fas fa-bars';
        if (backdrop) backdrop.classList.toggle('is-visible', open);
    }

    if (toggle && menu) {
        toggle.addEventListener('click', function () {
            setMenuOpen(!menu.classList.contains('is-open'));
        });
        menu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () { setMenuOpen(false); });
        });
        backdrop?.addEventListener('click', function () { setMenuOpen(false); });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') setMenuOpen(false);
        });
        window.addEventListener('resize', function () {
            if (window.innerWidth >= 992) setMenuOpen(false);
        });
    }

    document.querySelectorAll('.m2g-pub-reveal').forEach(function (el) {
        if ('IntersectionObserver' in window) {
            new IntersectionObserver(function (entries, io) {
                entries.forEach(function (e) {
                    if (e.isIntersecting) { e.target.classList.add('is-visible'); io.unobserve(e.target); }
                });
            }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' }).observe(el);
        } else {
            el.classList.add('is-visible');
        }
    });

    document.querySelectorAll('[data-m2g-pub-counter]').forEach(function (el) {
        var target = parseInt(el.getAttribute('data-m2g-pub-counter'), 10) || 0;
        var suffix = el.getAttribute('data-m2g-pub-suffix') || '';
        var started = false;
        function animate() {
            if (started) return;
            started = true;
            var start = 0, dur = 1400, t0 = null;
            function step(ts) {
                if (!t0) t0 = ts;
                var p = Math.min((ts - t0) / dur, 1);
                var ease = 1 - Math.pow(1 - p, 3);
                el.textContent = Math.floor(start + (target - start) * ease).toLocaleString('ar-EG') + suffix;
                if (p < 1) requestAnimationFrame(step);
            }
            requestAnimationFrame(step);
        }
        if ('IntersectionObserver' in window) {
            new IntersectionObserver(function (entries, io) {
                if (entries[0].isIntersecting) { animate(); io.disconnect(); }
            }, { threshold: 0.3 }).observe(el);
        } else { animate(); }
    });

    document.getElementById('m2g-pub-faq')?.addEventListener('click', function (e) {
        var btn = e.target.closest('.m2g-pub-faq-q');
        if (!btn) return;
        var item = btn.closest('.m2g-pub-faq-item');
        var open = item.classList.contains('is-open');
        document.querySelectorAll('.m2g-pub-faq-item').forEach(function (i) {
            i.classList.remove('is-open');
            i.querySelector('.m2g-pub-faq-q')?.setAttribute('aria-expanded', 'false');
        });
        if (!open) {
            item.classList.add('is-open');
            btn.setAttribute('aria-expanded', 'true');
        }
    });

    /* math2go homepage motion + search */
    if (document.body.classList.contains('m2g-home')) {
        var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function markIn(el) { el.classList.add('is-in'); }

        if (reduceMotion) {
            document.querySelectorAll('.m2g-anim, .m2g-reveal, .m2g-reveal-stagger').forEach(markIn);
        } else {
            requestAnimationFrame(function () {
                document.querySelectorAll('.m2g-hero .m2g-anim').forEach(markIn);
            });

            var revealNodes = document.querySelectorAll('.m2g-reveal, .m2g-reveal-stagger');
            if ('IntersectionObserver' in window) {
                var io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (!entry.isIntersecting) return;
                        markIn(entry.target);
                        if (entry.target.classList.contains('m2g-reveal-stagger')) {
                            entry.target.querySelectorAll('.m2g-reveal').forEach(markIn);
                        }
                        io.unobserve(entry.target);
                    });
                }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });
                revealNodes.forEach(function (el) { io.observe(el); });
            } else {
                revealNodes.forEach(markIn);
            }
            /* لو الصفحة اتعرضت بدون تمرير (معاينة/لقطة شاشة) نظهر كل المحتوى بعد ثانيتين */
            setTimeout(function () {
                document.querySelectorAll('.m2g-reveal:not(.is-in), .m2g-reveal-stagger:not(.is-in), .m2g-anim:not(.is-in)').forEach(markIn);
            }, 2000);
        }

        var searchForm = document.getElementById('m2g-home-search');
        if (searchForm) {
            var modes = searchForm.querySelectorAll('.m2g-search__mode');
            var coursesAction = searchForm.getAttribute('data-courses-action');
            var teachersAction = searchForm.getAttribute('data-teachers-action');
            modes.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    modes.forEach(function (b) {
                        b.classList.remove('is-active');
                        b.setAttribute('aria-pressed', 'false');
                    });
                    btn.classList.add('is-active');
                    btn.setAttribute('aria-pressed', 'true');
                    searchForm.action = btn.getAttribute('data-mode') === 'teachers'
                        ? teachersAction
                        : coursesAction;
                });
            });
        }

        document.querySelectorAll('[data-m2g-testimonials]').forEach(function (root) {
            var track = root.querySelector('[data-m2g-track]');
            if (!track) return;
            var rtl = document.documentElement.getAttribute('dir') === 'rtl';
            var step = function () {
                var card = track.querySelector('.m2g-tcard');
                if (!card) return 320;
                var styles = window.getComputedStyle(track);
                var gap = parseFloat(styles.columnGap || styles.gap || '16') || 16;
                return card.getBoundingClientRect().width + gap;
            };
            var nudge = function (dir) {
                root.classList.add('is-paused');
                var dist = step() * dir * (rtl ? -1 : 1);
                var current = new DOMMatrixReadOnly(window.getComputedStyle(track).transform);
                var x = current.m41 + dist;
                track.style.animation = 'none';
                track.style.transform = 'translate3d(' + x + 'px,0,0)';
                window.requestAnimationFrame(function () {
                    track.style.transition = 'transform .55s cubic-bezier(.22,1,.36,1)';
                    track.style.transform = 'translate3d(' + (x - dist) + 'px,0,0)';
                });
                window.setTimeout(function () {
                    track.style.transition = '';
                    track.style.transform = '';
                    track.style.animation = '';
                    root.classList.remove('is-paused');
                }, 600);
            };
            root.querySelector('.m2g-tcar__nav--prev')?.addEventListener('click', function () { nudge(-1); });
            root.querySelector('.m2g-tcar__nav--next')?.addEventListener('click', function () { nudge(1); });
            root.addEventListener('focusin', function () { root.classList.add('is-paused'); });
            root.addEventListener('focusout', function () { root.classList.remove('is-paused'); });
        });
    }
})();
</script>
