(() => {
    const header = document.querySelector('[data-ap-header]');
    const toggle = header?.querySelector('[data-ap-nav-toggle]');
    const menuLabel = header?.querySelector('.ap-header__menu');

    if (header && toggle && menuLabel) {
        const sync = () => {
            menuLabel.setAttribute('aria-expanded', toggle.checked ? 'true' : 'false');
        };

        toggle.addEventListener('change', sync);
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && toggle.checked) {
                toggle.checked = false;
                sync();
            }
        });
        window.addEventListener('resize', () => {
            if (window.matchMedia('(min-width: 1024px)').matches && toggle.checked) {
                toggle.checked = false;
                sync();
            }
        });
        sync();
    }

    // Homepage hero carousel
    const hero = document.querySelector('[data-ap-hero]');
    if (hero) {
        const slides = [...hero.querySelectorAll('[data-ap-hero-slide]')];
        const dots = [...hero.querySelectorAll('[data-ap-hero-dot]')];
        const prev = hero.querySelector('[data-ap-hero-prev]');
        const next = hero.querySelector('[data-ap-hero-next]');

        if (slides.length > 1) {
            let index = 0;
            let timer = null;
            const autoplay = hero.dataset.autoplay === 'true';
            const delay = Math.max(3, Number(hero.dataset.autoplaySeconds || 6)) * 1000;

            const show = (nextIndex) => {
                index = (nextIndex + slides.length) % slides.length;

                slides.forEach((slide, i) => {
                    const active = i === index;
                    slide.classList.toggle('is-active', active);
                    slide.hidden = !active;
                    slide.setAttribute('aria-hidden', active ? 'false' : 'true');
                });

                dots.forEach((dot, i) => {
                    const active = i === index;
                    dot.classList.toggle('is-active', active);
                    dot.setAttribute('aria-current', active ? 'true' : 'false');
                });
            };

            const stop = () => {
                if (timer) window.clearInterval(timer);
                timer = null;
            };

            const start = () => {
                if (!autoplay) return;
                stop();
                timer = window.setInterval(() => show(index + 1), delay);
            };

            prev?.addEventListener('click', () => {
                show(index - 1);
                start();
            });

            next?.addEventListener('click', () => {
                show(index + 1);
                start();
            });

            dots.forEach((dot, i) => {
                dot.addEventListener('click', () => {
                    show(i);
                    start();
                });
            });

            hero.addEventListener('mouseenter', stop);
            hero.addEventListener('mouseleave', start);
            document.addEventListener('visibilitychange', () => {
                if (document.hidden) stop();
                else start();
            });

            show(0);
            start();
        }
    }

    const pdp = document.querySelector('[data-ap-pdp]');
    const variantJson = pdp?.querySelector('[data-ap-pdp-variants]');
    if (pdp && variantJson) {
        let variants = [];
        try {
            variants = JSON.parse(variantJson.textContent || '[]');
        } catch (error) {
            variants = [];
        }

        const buttons = [...pdp.querySelectorAll('[data-ap-pdp-variant]')];
        const image = pdp.querySelector('[data-ap-pdp-image]');
        const price = pdp.querySelector('[data-ap-pdp-price]');
        const form = pdp.querySelector('[data-ap-pdp-form]');
        const bestseller = pdp.querySelector('[data-ap-pdp-bestseller]');
        const canonical = document.querySelector('link[rel="canonical"]');
        const ogUrl = document.querySelector('meta[property="og:url"]');
        const ogTitle = document.querySelector('meta[property="og:title"]');
        const ogImage = document.querySelector('meta[property="og:image"]');
        const ogDescription = document.querySelector('meta[property="og:description"]');
        const metaDescription = document.querySelector('meta[name="description"]');

        const findVariant = (slug) => variants.find((variant) => variant.slug === slug);

        const apply = (slug, { push } = { push: true }) => {
            const variant = findVariant(slug);
            if (!variant) return;

            if (image && variant.image) {
                image.src = variant.image;
                image.alt = variant.imageAlt || '';
            }
            if (price) price.textContent = variant.price;
            if (form && variant.cartUrl) form.action = variant.cartUrl;
            if (bestseller) bestseller.hidden = !variant.isBestseller;

            buttons.forEach((button) => {
                const active = button.dataset.slug === variant.slug;
                button.classList.toggle('is-active', active);
                button.setAttribute('aria-pressed', active ? 'true' : 'false');
            });

            if (variant.title) document.title = variant.title;
            if (canonical && variant.url) canonical.setAttribute('href', variant.url);
            if (ogUrl && variant.url) ogUrl.setAttribute('content', variant.url);
            if (ogTitle && variant.title) ogTitle.setAttribute('content', variant.title);
            if (ogImage && variant.image) ogImage.setAttribute('content', variant.image);
            if (ogDescription && variant.description) ogDescription.setAttribute('content', variant.description);
            if (metaDescription && variant.description) metaDescription.setAttribute('content', variant.description);

            if (push && variant.url && window.location.pathname !== new URL(variant.url, window.location.origin).pathname) {
                window.history.pushState({ slug: variant.slug }, '', variant.url);
            }
        };

        buttons.forEach((button) => {
            button.addEventListener('click', () => apply(button.dataset.slug));
        });

        window.addEventListener('popstate', () => {
            const slug = window.history.state?.slug
                || findVariant(window.location.pathname.split('/').filter(Boolean).at(-1))?.slug;
            if (slug) apply(slug, { push: false });
        });
    }

    // Email capture popup
    const popup = document.querySelector('[data-ap-email-popup]');
    if (!popup) return;

    const storageKey = popup.dataset.storageKey || 'ap_email_popup_v1';
    const delayMs = Math.max(0, Number(popup.dataset.delayMs || 5000));
    const endpoint = popup.dataset.endpoint;
    const formView = popup.querySelector('[data-ap-email-popup-form-view]');
    const successView = popup.querySelector('[data-ap-email-popup-success]');
    const form = popup.querySelector('[data-ap-email-popup-form]');
    const errorEl = popup.querySelector('[data-ap-email-popup-error]');
    const codeEl = popup.querySelector('[data-ap-email-popup-code]');
    const closeEls = popup.querySelectorAll('[data-ap-email-popup-close]');

    const remembered = () => {
        try {
            return window.localStorage.getItem(storageKey) === '1';
        } catch (e) {
            return false;
        }
    };

    const remember = () => {
        try {
            window.localStorage.setItem(storageKey, '1');
        } catch (e) {
            /* ignore */
        }
    };

    const open = () => {
        popup.hidden = false;
        document.documentElement.classList.add('ap-popup-open');
        const input = popup.querySelector('input[type="email"]');
        window.setTimeout(() => input?.focus(), 50);
    };

    const close = () => {
        popup.hidden = true;
        document.documentElement.classList.remove('ap-popup-open');
        remember();
    };

    closeEls.forEach((el) => el.addEventListener('click', close));

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !popup.hidden) close();
    });

    form?.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (errorEl) {
            errorEl.hidden = true;
            errorEl.textContent = '';
        }

        const email = form.querySelector('input[name="email"]')?.value?.trim();
        const token = form.querySelector('input[name="_token"]')?.value;

        try {
            const response = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': token,
                },
                body: JSON.stringify({ email }),
            });

            const data = await response.json().catch(() => ({}));

            if (!response.ok) {
                throw new Error(data.message || Object.values(data.errors || {})?.[0]?.[0] || 'Something went wrong.');
            }

            if (codeEl && data.code) codeEl.textContent = data.code;
            if (formView) formView.hidden = true;
            if (successView) successView.hidden = false;
            remember();
        } catch (error) {
            if (errorEl) {
                errorEl.hidden = false;
                errorEl.textContent = error.message || 'Unable to subscribe right now.';
            }
        }
    });

    if (remembered()) return;
    window.setTimeout(open, delayMs);
})();
