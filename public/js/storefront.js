(() => {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const revealItems = [...document.querySelectorAll('[data-reveal]')];
    if (!reducedMotion && 'IntersectionObserver' in window && revealItems.length) {
        document.documentElement.classList.add('motion-ready');
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-revealed');
                observer.unobserve(entry.target);
            });
        }, { rootMargin: '0px 0px -48px 0px', threshold: 0.08 });

        revealItems.forEach((item) => {
            revealObserver.observe(item);
            item.addEventListener('focusin', () => {
                item.classList.add('is-revealed');
                revealObserver.unobserve(item);
            }, { once: true });
        });
    } else {
        revealItems.forEach((item) => item.classList.add('is-revealed'));
    }

    document.querySelectorAll('[data-category-carousel]').forEach((carousel) => {
        const strip = carousel.querySelector('.category-strip');
        const previous = carousel.querySelector('.category-carousel__control--previous');
        const next = carousel.querySelector('.category-carousel__control--next');
        if (!strip || !previous || !next) return;

        const update = () => {
            const overflows = strip.scrollWidth > strip.clientWidth + 2;
            previous.hidden = !overflows;
            next.hidden = !overflows;
            previous.disabled = strip.scrollLeft <= 2;
            next.disabled = strip.scrollLeft + strip.clientWidth >= strip.scrollWidth - 2;
        };

        const scrollBehavior = reducedMotion ? 'auto' : 'smooth';
        previous.addEventListener('click', () => strip.scrollBy({ left: -Math.max(220, strip.clientWidth * 0.72), behavior: scrollBehavior }));
        next.addEventListener('click', () => strip.scrollBy({ left: Math.max(220, strip.clientWidth * 0.72), behavior: scrollBehavior }));
        strip.addEventListener('scroll', update, { passive: true });
        window.addEventListener('resize', update, { passive: true });
        update();
    });

    const navbar = document.querySelector('.site-navbar');
    const hero = document.querySelector('.store-hero');
    const heroMedia = hero?.querySelector('.store-hero__video');
    const prefersReducedData = navigator.connection?.saveData === true;
    if (heroMedia && !reducedMotion && !prefersReducedData) {
        const playHeroVideo = () => {
            if (document.visibilityState === 'visible') heroMedia.play().catch(() => {});
        };
        const pauseHeroVideo = () => heroMedia.pause();

        if ('IntersectionObserver' in window) {
            const videoObserver = new IntersectionObserver(([entry]) => {
                if (entry.isIntersecting) playHeroVideo();
                else pauseHeroVideo();
            }, { threshold: 0.15 });
            videoObserver.observe(hero);
        } else {
            playHeroVideo();
        }

        document.addEventListener('visibilitychange', () => {
            const bounds = hero.getBoundingClientRect();
            const heroIsVisible = bounds.bottom > 0 && bounds.top < window.innerHeight;
            if (document.visibilityState === 'visible' && heroIsVisible) playHeroVideo();
            else pauseHeroVideo();
        });
    }

    if (navbar || hero) {
        let scheduled = false;
        const updateScrollEffects = () => {
            const maxScroll = document.documentElement.scrollHeight - window.innerHeight;
            if (navbar) navbar.style.setProperty('--scroll-progress', maxScroll > 0 ? String(window.scrollY / maxScroll) : '0');
            if (navbar && document.body.classList.contains('store-home')) navbar.classList.toggle('is-scrolled', window.scrollY > 48);
            if (!reducedMotion && hero && heroMedia) {
                const bounds = hero.getBoundingClientRect();
                const distance = (window.innerHeight * 0.5 - (bounds.top + bounds.height * 0.5)) * 0.02;
                heroMedia.style.setProperty('--hero-parallax-y', `${Math.max(-12, Math.min(12, distance))}px`);
            }
            scheduled = false;
        };

        const scheduleScrollEffects = () => {
            if (scheduled) return;
            scheduled = true;
            window.requestAnimationFrame(updateScrollEffects);
        };

        window.addEventListener('scroll', scheduleScrollEffects, { passive: true });
        window.addEventListener('resize', scheduleScrollEffects, { passive: true });
        scheduleScrollEffects();

        if (!reducedMotion && hero && heroMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
            hero.addEventListener('pointermove', (event) => {
                const bounds = hero.getBoundingClientRect();
                const x = ((event.clientX - bounds.left) / bounds.width - 0.5) * 8;
                heroMedia.style.setProperty('--hero-parallax-x', `${x.toFixed(1)}px`);
            });
            hero.addEventListener('pointerleave', () => heroMedia.style.setProperty('--hero-parallax-x', '0px'));
        }

    }

    document.querySelectorAll('[data-product-image-dialog]').forEach((dialog) => {
        const trigger = document.querySelector('[data-product-image-open]');
        const image = dialog.querySelector('[data-product-image-dialog-img]');
        const closeButton = dialog.querySelector('[data-product-image-close]');
        if (!trigger || !image || !closeButton) return;

        trigger.addEventListener('click', () => {
            const source = trigger.querySelector('img');
            if (!source) return;
            image.src = source.currentSrc || source.src;
            image.alt = source.alt;
            if (typeof dialog.showModal === 'function') {
                dialog.showModal();
            } else {
                dialog.setAttribute('open', '');
                closeButton.focus();
            }
        });

        closeButton.addEventListener('click', () => {
            if (typeof dialog.close === 'function') dialog.close();
            else dialog.removeAttribute('open');
        });

        dialog.addEventListener('click', (event) => {
            if (event.target !== dialog) return;
            if (typeof dialog.close === 'function') dialog.close();
            else dialog.removeAttribute('open');
        });
    });

    document.querySelectorAll('form').forEach((form) => {
        if (form.method.toUpperCase() !== 'POST') return;
        const submitButton = form.querySelector('button[type="submit"]');
        if (!submitButton) return;

        form.addEventListener('submit', (event) => {
            if (event.defaultPrevented) return;
            form.setAttribute('aria-busy', 'true');
            submitButton.setAttribute('aria-busy', 'true');
            submitButton.classList.add('is-submitting');
        });
    });
})();
