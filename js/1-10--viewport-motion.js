(function () {
    'use strict';

    var settings = window.neo332_viewport_motion?.settings || {};
    var mode = ['auto', 'manual', 'both'].indexOf(settings.mode) !== -1
        ? settings.mode
        : 'both';

    var duration = parseInt(settings.duration, 10);

    if (isNaN(duration)) {
        duration = 600;
    }

    duration = Math.max(200, Math.min(1500, duration));

    if (
        window.matchMedia &&
        window.matchMedia('(prefers-reduced-motion: reduce)').matches
    ) {
        return;
    }

    if (!('IntersectionObserver' in window)) {
        return;
    }

    var selectors = [
        'h1',
        'h2',
        'h3',
        '.wp-block-image',
        '.wp-block-columns',
        '.wp-block-cover',
        '.wp-block-media-text',
        '.wp-block-buttons'
    ];

    var targets = new Set();

    if (mode === 'auto' || mode === 'both') {
        var roots = document.querySelectorAll(
            '.entry-content, .wp-block-post-content, .wp-site-blocks main'
        );

        roots.forEach(function (root) {
            root.querySelectorAll(selectors.join(', ')).forEach(function (element) {
                var parent = element.parentElement;
                var nestedTarget = false;

                while (parent && parent !== root) {
                    if (parent.matches(selectors.join(', '))) {
                        nestedTarget = true;
                        break;
                    }

                    parent = parent.parentElement;
                }

                if (!nestedTarget) {
                    targets.add(element);
                }
            });
        });
    }

    if (mode === 'manual' || mode === 'both') {
        document.querySelectorAll('.sr-reveal').forEach(function (element) {
            targets.add(element);
        });
    }

    if (!targets.size) {
        return;
    }

    document.documentElement.classList.add('sr-lite-ready');

    targets.forEach(function (element) {
        element.classList.add('sr-lite-target');
        element.style.setProperty('--sr-lite-duration', duration + 'ms');
    });

    var observer = new IntersectionObserver(function (entries, observer) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.15,
        rootMargin: '0px 0px -30px 0px'
    });

    targets.forEach(function (element) {
        observer.observe(element);
    });
})();

