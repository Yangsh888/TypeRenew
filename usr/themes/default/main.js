(function () {
    'use strict';

    var root = document.documentElement;
    var themeButton = document.getElementById('theme-switch');
    var navButton = document.getElementById('nav-toggle');
    var nav = document.getElementById('site-nav');
    var backTop = document.getElementById('back-top');
    var transitionTimer = null;

    function readStoredTheme() {
        try {
            return localStorage.getItem('theme');
        } catch (e) {
            return null;
        }
    }

    function applyTheme(theme) {
        root.classList.add('theme-transition');
        root.setAttribute('data-theme', theme);

        window.clearTimeout(transitionTimer);
        transitionTimer = window.setTimeout(function () {
            root.classList.remove('theme-transition');
        }, 300);
    }

    if (themeButton) {
        themeButton.addEventListener('click', function () {
            var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';

            try {
                localStorage.setItem('theme', next);
            } catch (e) {
            }

            applyTheme(next);
        });
    }

    if (window.matchMedia) {
        var scheme = window.matchMedia('(prefers-color-scheme: dark)');
        var onSchemeChange = function (event) {
            var stored = readStoredTheme();

            if (stored === 'dark' || stored === 'light') {
                return;
            }

            applyTheme(event.matches ? 'dark' : 'light');
        };

        if (typeof scheme.addEventListener === 'function') {
            scheme.addEventListener('change', onSchemeChange);
        } else if (typeof scheme.addListener === 'function') {
            scheme.addListener(onSchemeChange);
        }
    }

    if (navButton && nav) {
        navButton.addEventListener('click', function () {
            var open = nav.classList.toggle('is-open');
            navButton.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    if (backTop) {
        var toggleBackTop = function () {
            backTop.classList.toggle('is-visible', (window.pageYOffset || root.scrollTop) > 400);
        };

        window.addEventListener('scroll', toggleBackTop, { passive: true });
        toggleBackTop();

        backTop.addEventListener('click', function () {
            var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            window.scrollTo({ top: 0, behavior: reduced ? 'auto' : 'smooth' });
        });
    }
})();
