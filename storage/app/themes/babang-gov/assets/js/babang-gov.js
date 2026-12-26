/**
 * Tema Portal Resmi Desa Babang — Coastal Tropical Modern (v3.0.0)
 * Interaktivitas: Smooth Scroll Progress, Back-to-Top, Scroll Header Glass,
 * Mobile Drawer, Progressive Scroll-Reveal, rAF Eased Counters,
 * Bilingual ID/EN Switcher, Floating Visitor Counter, & Accessibility Panel
 */

document.addEventListener('DOMContentLoaded', function () {
    const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. Floating Header Glass + Smooth Scroll Progress Bar + Back-to-Top (rAF-throttled)
    const headerWrapper = document.getElementById('babangHeaderWrapper');
    const scrollProgressBar = document.getElementById('babangScrollProgress');
    const backToTopBtn = document.getElementById('babangBackToTop');
    let scrollTicking = false;

    const updateScrollUI = () => {
        scrollTicking = false;
        const scrollTop = window.scrollY || document.documentElement.scrollTop || 0;

        if (headerWrapper) {
            headerWrapper.classList.toggle('header-scrolled', scrollTop > 40);
        }

        if (scrollProgressBar) {
            const docHeight = Math.max(
                document.documentElement.scrollHeight - window.innerHeight,
                0
            );
            const ratio = docHeight > 0 ? Math.min(Math.max(scrollTop / docHeight, 0), 1) : 0;
            scrollProgressBar.style.transform = 'scaleX(' + ratio.toFixed(4) + ')';
            scrollProgressBar.parentElement && scrollProgressBar.parentElement.classList.toggle('is-active', scrollTop > 12);
        }

        if (backToTopBtn) {
            backToTopBtn.classList.toggle('is-visible', scrollTop > 380);
        }
    };

    const onScroll = () => {
        if (!scrollTicking) {
            scrollTicking = true;
            window.requestAnimationFrame(updateScrollUI);
        }
    };

    updateScrollUI();
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll, { passive: true });

    if (backToTopBtn) {
        backToTopBtn.addEventListener('click', function () {
            window.scrollTo({
                top: 0,
                behavior: prefersReducedMotion ? 'auto' : 'smooth',
            });
        });
    }

    // 2. Mobile Menu Drawer Toggle (Self-contained .is-open state)
    const mobileMenuBtn = document.getElementById('govMobileMenuBtn');
    const mobileDrawer = document.getElementById('govMobileDrawer');
    const mobileOverlay = document.getElementById('govMobileOverlay');
    const mobileCloseBtn = document.getElementById('govMobileCloseBtn');

    function openMobileMenu() {
        if (mobileDrawer && mobileOverlay) {
            mobileDrawer.classList.add('is-open');
            mobileOverlay.classList.add('is-open');
            document.body.style.overflow = 'hidden';
        }
    }

    function closeMobileMenu() {
        if (mobileDrawer && mobileOverlay) {
            mobileDrawer.classList.remove('is-open');
            mobileOverlay.classList.remove('is-open');
            document.body.style.overflow = '';
        }
    }

    if (mobileMenuBtn) mobileMenuBtn.addEventListener('click', openMobileMenu);
    if (mobileCloseBtn) mobileCloseBtn.addEventListener('click', closeMobileMenu);
    if (mobileOverlay) mobileOverlay.addEventListener('click', closeMobileMenu);
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeMobileMenu();
    });

    // 3. Progressive Smooth Scroll-Reveal Engine (GPU-composited, zero Leaflet interference)
    if (!prefersReducedMotion && 'IntersectionObserver' in window) {
        const revealGroups = [
            { selector: '.babang-stat-card', stagger: 45, maxDelay: 270 },
            { selector: '.babang-head-center, .babang-head-row', stagger: 0, maxDelay: 0 },
            { selector: '.babang-potensi-card', stagger: 70, maxDelay: 210 },
            { selector: '.babang-service-card', stagger: 55, maxDelay: 275 },
            { selector: '.babang-news-featured', stagger: 0, maxDelay: 0 },
            { selector: '.babang-news-card', stagger: 55, maxDelay: 275 },
            { selector: '.babang-apbdes-card, .babang-apbdes-fallback', stagger: 65, maxDelay: 195 },
            { selector: '.babang-pamong-card', stagger: 45, maxDelay: 270 },
            { selector: '.babang-indeks-dim-card', stagger: 55, maxDelay: 275 },
            { selector: '.babang-lapak-card', stagger: 50, maxDelay: 250 },
            { selector: '.babang-widget-card', stagger: 60, maxDelay: 180 },
        ];

        const targets = [];
        const viewportH = window.innerHeight || 800;

        revealGroups.forEach(function (group) {
            const nodes = document.querySelectorAll(group.selector);
            nodes.forEach(function (el, idx) {
                // Skip anything containing a Leaflet map so we never disturb Leaflet stacking/transform
                if (el.querySelector('.leaflet-container') || el.closest('.leaflet-container')) {
                    return;
                }
                const rect = el.getBoundingClientRect();
                if (rect.top < viewportH * 0.96) {
                    el.classList.add('is-revealed');
                    return;
                }
                const delay = Math.min(idx * group.stagger, group.maxDelay);
                el.classList.add('babang-reveal');
                if (delay > 0) {
                    el.style.setProperty('--babang-reveal-delay', delay + 'ms');
                }
                targets.push(el);
            });
        });

        if (targets.length > 0) {
            document.body.classList.add('babang-motion-ready');

            const revealObserver = new IntersectionObserver(function (entries, observer) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        const targetEl = entry.target;
                        targetEl.classList.add('is-revealed');
                        observer.unobserve(targetEl);
                        const delayMs = parseInt(targetEl.style.getPropertyValue('--babang-reveal-delay') || '0', 10) || 0;
                        setTimeout(function () {
                            targetEl.classList.remove('babang-reveal');
                            targetEl.style.removeProperty('--babang-reveal-delay');
                        }, delayMs + 720);
                    }
                });
            }, {
                threshold: 0.08,
                rootMargin: '0px 0px -28px 0px',
            });

            targets.forEach(function (el) {
                revealObserver.observe(el);
            });
        }
    }

    // 4. Silky requestAnimationFrame Counter (easeOutExpo) for Village Live Stats
    const counters = document.querySelectorAll('.gov-counter');
    if (counters.length > 0 && 'IntersectionObserver' in window) {
        const counterObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counter = entry.target;
                    const target = parseInt(counter.getAttribute('data-target') || '0', 10);
                    const unitEl = counter.querySelector('.stat-unit');
                    const unitHtml = unitEl ? ' ' + unitEl.outerHTML : '';

                    if (!isNaN(target) && target > 0) {
                        if (prefersReducedMotion) {
                            counter.innerHTML = target.toLocaleString('id-ID') + unitHtml;
                        } else {
                            const duration = 1100;
                            const startTime = performance.now();

                            const tick = (now) => {
                                const elapsed = now - startTime;
                                const progress = Math.min(elapsed / duration, 1);
                                const eased = progress === 1 ? 1 : 1 - Math.pow(2, -10 * progress);
                                const current = Math.round(target * eased);
                                counter.innerHTML = current.toLocaleString('id-ID') + unitHtml;
                                if (progress < 1) {
                                    window.requestAnimationFrame(tick);
                                }
                            };
                            window.requestAnimationFrame(tick);
                        }
                    }
                    observer.unobserve(counter);
                }
            });
        }, { threshold: 0.2 });

        counters.forEach(counter => counterObserver.observe(counter));
    }

    // 5. Bilingual Switcher (Indonesia / English via Google Translate cookie bridge)
    const langButtons = document.querySelectorAll('[data-babang-lang]');
    function getActiveLang() {
        const match = document.cookie.match(/(?:^|;\s*)googtrans=([^;]+)/);
        if (match && decodeURIComponent(match[1]).endsWith('/en')) {
            return 'en';
        }
        return 'id';
    }

    function syncLangButtons() {
        const current = getActiveLang();
        langButtons.forEach(btn => {
            btn.classList.toggle('active', btn.getAttribute('data-babang-lang') === current);
        });
    }

    function setLanguage(lang) {
        const host = window.location.hostname;
        if (lang === 'en') {
            document.cookie = 'googtrans=/id/en; path=/';
            if (host.includes('.')) {
                document.cookie = 'googtrans=/id/en; path=/; domain=.' + host;
            }
        } else {
            document.cookie = 'googtrans=/id/id; path=/; expires=Thu, 01 Jan 1970 00:00:00 GMT';
            document.cookie = 'googtrans=/id/id; path=/';
            if (host.includes('.')) {
                document.cookie = 'googtrans=/id/id; path=/; domain=.' + host + '; expires=Thu, 01 Jan 1970 00:00:00 GMT';
            }
        }
        syncLangButtons();
        const gtCombo = document.querySelector('select.goog-te-combo');
        if (gtCombo) {
            gtCombo.value = lang;
            gtCombo.dispatchEvent(new Event('change'));
        } else {
            window.location.reload();
        }
    }

    langButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            const targetLang = this.getAttribute('data-babang-lang');
            if (targetLang && targetLang !== getActiveLang()) {
                setLanguage(targetLang);
            }
        });
    });
    syncLangButtons();

    // 6. Floating Visitor Counter Popover
    const visitorToggle = document.getElementById('babangVisitorToggle');
    const visitorPopover = document.getElementById('babangVisitorPopover');
    const visitorChevron = document.getElementById('babangVisitorChevron');
    if (visitorToggle && visitorPopover) {
        visitorToggle.addEventListener('click', function (e) {
            e.stopPropagation();
            const isOpen = visitorPopover.classList.toggle('open');
            if (visitorChevron) {
                visitorChevron.style.transform = isOpen ? 'rotate(180deg)' : 'rotate(0deg)';
            }
        });
    }

    // 7. Floating Accessibility Widget (Font Scale, High Contrast, Grayscale, Underline, Reset)
    const a11yToggle = document.getElementById('babangA11yToggle');
    const a11yPanel = document.getElementById('babangA11yPanel');
    const A11Y_KEY = 'babang_a11y_prefs';

    let prefs = { fontScale: 100, contrast: false, grayscale: false, underline: false };
    try {
        const saved = JSON.parse(localStorage.getItem(A11Y_KEY) || 'null');
        if (saved && typeof saved === 'object') {
            prefs = Object.assign(prefs, saved);
        }
    } catch (e) {}

    function applyA11y() {
        document.documentElement.style.fontSize = (16 * (prefs.fontScale / 100)) + 'px';
        document.body.classList.toggle('a11y-high-contrast', !!prefs.contrast);
        document.documentElement.classList.toggle('a11y-grayscale', !!prefs.grayscale);
        document.body.classList.toggle('a11y-underline-links', !!prefs.underline);

        const scaleBadge = document.getElementById('a11yFontVal');
        if (scaleBadge) scaleBadge.textContent = prefs.fontScale + '%';

        document.querySelectorAll('[data-a11y-toggle]').forEach(btn => {
            const key = btn.getAttribute('data-a11y-toggle');
            btn.classList.toggle('active', !!prefs[key]);
        });

        try {
            localStorage.setItem(A11Y_KEY, JSON.stringify(prefs));
        } catch (e) {}
    }

    applyA11y();

    if (a11yToggle && a11yPanel) {
        a11yToggle.addEventListener('click', function (e) {
            e.stopPropagation();
            a11yPanel.classList.toggle('open');
        });

        const btnInc = document.getElementById('a11yFontInc');
        const btnDec = document.getElementById('a11yFontDec');
        const btnReset = document.getElementById('a11yReset');

        if (btnInc) btnInc.addEventListener('click', () => { prefs.fontScale = Math.min(130, prefs.fontScale + 10); applyA11y(); });
        if (btnDec) btnDec.addEventListener('click', () => { prefs.fontScale = Math.max(85, prefs.fontScale - 10); applyA11y(); });
        if (btnReset) btnReset.addEventListener('click', () => {
            prefs = { fontScale: 100, contrast: false, grayscale: false, underline: false };
            applyA11y();
        });

        document.querySelectorAll('[data-a11y-toggle]').forEach(btn => {
            btn.addEventListener('click', function () {
                const key = this.getAttribute('data-a11y-toggle');
                prefs[key] = !prefs[key];
                applyA11y();
            });
        });
    }

    // Close popovers when clicking outside
    document.addEventListener('click', function (e) {
        if (visitorPopover && visitorToggle && !visitorPopover.contains(e.target) && !visitorToggle.contains(e.target)) {
            visitorPopover.classList.remove('open');
            if (visitorChevron) visitorChevron.style.transform = 'rotate(0deg)';
        }
        if (a11yPanel && a11yToggle && !a11yPanel.contains(e.target) && !a11yToggle.contains(e.target)) {
            a11yPanel.classList.remove('open');
        }
    });
});

// Google Translate Element Callback (loaded lazily if online)
function googleTranslateElementInit() {
    if (window.google && window.google.translate) {
        new window.google.translate.TranslateElement(
            { pageLanguage: 'id', includedLanguages: 'id,en', autoDisplay: false },
            'google_translate_element'
        );
    }
}
