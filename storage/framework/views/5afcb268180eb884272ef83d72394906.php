
<script>
(function () {
    if (window.__adminShellNavBound) return;
    window.__adminShellNavBound = true;

    var reduceMotion = false;
    try {
        reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    } catch (e) {}

    var loaderRoot = null;
    var loaderBar = null;
    var visible = false;
    var navGen = 0;
    var creepTimer = null;
    var targetLink = null;

    function els() {
        if (!loaderRoot) loaderRoot = document.getElementById('admin-nav-loader');
        if (!loaderBar) loaderBar = document.getElementById('admin-nav-loader-bar');
        return loaderRoot && loaderBar;
    }

    function clearNavTarget() {
        if (targetLink) {
            targetLink.classList.remove('is-nav-target');
            targetLink = null;
        }
        document.querySelectorAll('.is-nav-target').forEach(function (el) {
            el.classList.remove('is-nav-target');
        });
    }

    function markNavTarget(anchor) {
        clearNavTarget();
        if (!anchor) return;
        var mark = anchor.closest('.sidebar-link, .sidebar-sub-link') || anchor;
        mark.classList.add('is-nav-target');
        targetLink = mark;
    }

    function setPending(active) {
        document.documentElement.classList.toggle('admin-nav-pending', active);
        if (!active) clearNavTarget();
    }

    function clearCreep() {
        if (creepTimer) {
            window.clearTimeout(creepTimer);
            creepTimer = null;
        }
    }

    function showLoader() {
        if (reduceMotion) {
            setPending(true);
            return;
        }
        if (!els()) {
            setPending(true);
            return;
        }
        if (visible) return;

        visible = true;
        navGen += 1;
        var gen = navGen;
        clearCreep();
        setPending(true);

        loaderBar.style.transition = 'none';
        loaderBar.style.transform = 'scaleX(0.08)';
        loaderRoot.classList.add('is-visible');

        requestAnimationFrame(function () {
            if (gen !== navGen || !visible) return;
            loaderBar.style.transition = 'transform 0.32s cubic-bezier(0.16, 1, 0.3, 1)';
            loaderBar.style.transform = 'scaleX(0.58)';
        });

        creepTimer = window.setTimeout(function () {
            if (gen !== navGen || !visible) return;
            loaderBar.style.transition = 'transform 14s cubic-bezier(0.05, 0.7, 0.1, 1)';
            loaderBar.style.transform = 'scaleX(0.9)';
        }, 360);
    }

    function hideLoader() {
        navGen += 1;
        var gen = navGen;
        clearCreep();
        setPending(false);

        if (!els()) return;

        if (!visible) {
            loaderRoot.classList.remove('is-visible');
            loaderBar.style.transition = 'none';
            loaderBar.style.transform = 'scaleX(0)';
            return;
        }

        loaderBar.style.transition = 'transform 0.2s ease-in';
        loaderBar.style.transform = 'scaleX(1)';

        window.setTimeout(function () {
            if (gen !== navGen) return;
            loaderRoot.classList.remove('is-visible');
            loaderBar.style.transition = 'opacity 0.15s ease, transform 0s';
            loaderBar.style.transform = 'scaleX(0)';
            visible = false;
        }, 200);
    }

    function shouldNavigateLink(anchor) {
        if (!anchor || anchor.tagName !== 'A') return false;
        if (anchor.hasAttribute('download')) return false;
        if (anchor.dataset && (anchor.dataset.turbo === 'false' || anchor.dataset.noNavLoader === 'true')) return false;
        if (anchor.target && anchor.target !== '_self') return false;
        var href = anchor.getAttribute('href');
        if (!href || href === '#' || href.indexOf('javascript:') === 0) return false;
        try {
            var url = new URL(anchor.href, window.location.origin);
            if (url.origin !== window.location.origin) return false;
            if (url.pathname === window.location.pathname && url.search === window.location.search && !url.hash) return false;
            if (url.pathname === window.location.pathname && url.search === window.location.search && url.hash) return false;
        } catch (e) {
            return false;
        }
        return true;
    }

    function shouldNavigateForm(form) {
        if (!form || form.tagName !== 'FORM') return false;
        if (form.dataset && (form.dataset.turbo === 'false' || form.dataset.noNavLoader === 'true')) return false;
        if (form.target && form.target !== '' && form.target !== '_self') return false;
        var method = (form.getAttribute('method') || 'get').toLowerCase();
        return method === 'get' || method === 'post';
    }

    document.addEventListener('click', function (event) {
        var anchor = event.target.closest('a');
        if (!shouldNavigateLink(anchor)) return;
        if (event.defaultPrevented) return;
        if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        markNavTarget(anchor);
        showLoader();
    }, true);

    document.addEventListener('submit', function (event) {
        var form = event.target.closest('form');
        if (!shouldNavigateForm(form)) return;
        if (event.defaultPrevented) return;
        showLoader();
    });

    window.addEventListener('pageshow', function () {
        hideLoader();
    });

    window.addEventListener('pagehide', function () {
        /* يبقي حالة الخروج ظاهرة حتى الصفحة التالية */
    });

    document.addEventListener('DOMContentLoaded', function () {
        hideLoader();
    });
})();
</script>
<?php /**PATH /Users/cityphone/Documents/math2go/resources/views/partials/admin-shell-nav.blade.php ENDPATH**/ ?>