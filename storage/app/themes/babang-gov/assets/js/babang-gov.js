/**
 * Tema Portal Resmi Desa Babang — Coastal Tropical Modern (v2.0)
 * Interaktivitas: Scroll Header Glass, Mobile Drawer, Animated Counters,
 * Bilingual ID/EN Switcher, Floating Visitor Counter, & Accessibility Panel
 */

document.addEventListener('DOMContentLoaded', function () {
    // 1. Floating Header Scroll Transition (Transparent -> Frosted Deep Ocean)
    const headerWrapper = document.getElementById('babangHeaderWrapper');
    if (headerWrapper) {
        const updateHeaderScroll = () => {
            if (window.scrollY > 40) {
                headerWrapper.classList.add('header-scrolled');
            } else {
                headerWrapper.classList.remove('header-scrolled');
            }
        };
        updateHeaderScroll();
        window.addEventListener('scroll', updateHeaderScroll, { passive: true });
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

    // 3. Animated Counter for Village Live Stats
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
                        let count = 0;
                        const duration = 1200;
                        const stepTime = 24;
                        const steps = Math.max(Math.floor(duration / stepTime), 1);
                        const stepIncrement = Math.max(Math.ceil(target / steps), 1);

                        const timer = setInterval(() => {
                            count += stepIncrement;
                            if (count >= target) {
                                count = target;
                                clearInterval(timer);
                            }
                            counter.innerHTML = count.toLocaleString('id-ID') + unitHtml;
                        }, stepTime);
                    }
                    observer.unobserve(counter);
                }
            });
        }, { threshold: 0.2 });

        counters.forEach(counter => counterObserver.observe(counter));
    }

    // 4. Bilingual Switcher (Indonesia / English via Google Translate cookie bridge)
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

    // 5. Floating Visitor Counter Popover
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

    // 6. Floating Accessibility Widget (Font Scale, High Contrast, Grayscale, Underline, Reset)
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
