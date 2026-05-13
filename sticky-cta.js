/**
 * Sticky Bottom CTA controller.
 *
 * - Watches `BHTStickyCTA.watchSelector` (default: #ecom-booking-btn) with
 *   IntersectionObserver. The bar is shown ONLY while that element is NOT
 *   visible in the viewport.
 * - Clicking the sticky button forwards a click to
 *   `BHTStickyCTA.clickTarget` (default: same #ecom-booking-btn) so the
 *   reservation popup opens exactly like the inline button.
 *
 * If the watch element doesn't exist on the current page, the bar stays
 * hidden (fail-safe).
 */
(function () {
    'use strict';

    function init() {
        var config = (typeof window.BHTStickyCTA === 'object' && window.BHTStickyCTA) || {};
        var watchSelector = config.watchSelector || '#ecom-booking-btn';
        var clickTarget   = config.clickTarget   || '#ecom-booking-btn';

        var bar = document.getElementById('sticky-bottom-cta');
        if (!bar) {
            return;
        }

        var triggerBtn = bar.querySelector('[data-sticky-cta-trigger]');
        if (triggerBtn) {
            triggerBtn.addEventListener('click', function (e) {
                var target = document.querySelector(clickTarget);
                if (target) {
                    e.preventDefault();
                    target.click();
                }
            });
        }

        var watchEl = document.querySelector(watchSelector);
        if (!watchEl || typeof window.IntersectionObserver !== 'function') {
            // No element to watch (or no IO support) → keep bar hidden.
            return;
        }

        function show() {
            bar.classList.remove('sticky-cta--hidden');
            bar.classList.add('sticky-cta--visible');
        }

        function hide() {
            bar.classList.remove('sticky-cta--visible');
            bar.classList.add('sticky-cta--hidden');
        }

        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    // Watch element is in viewport → hide.
                    hide();
                    return;
                }

                // Out of viewport. Distinguish "scrolled past" (above viewport)
                // from "not yet reached" (below viewport). Bar should appear
                // ONLY in the first case.
                var rootTop = entry.rootBounds ? entry.rootBounds.top : 0;
                if (entry.boundingClientRect.bottom <= rootTop) {
                    show();
                } else {
                    hide();
                }
            });
        }, {
            // Treat element as "visible" as soon as any pixel enters viewport.
            threshold: 0
        });

        observer.observe(watchEl);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
