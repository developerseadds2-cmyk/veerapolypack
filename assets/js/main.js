(() => {
    const body = document.body;
    const menuToggle = document.querySelector('.menu-toggle');
    const menuIcon = menuToggle ? menuToggle.querySelector('i') : null;
    const drawer = document.querySelector('.mobile-drawer');
    const closeButton = document.querySelector('.mobile-drawer__close');
    const overlay = document.querySelector('.drawer-overlay');
    const desktopDropdowns = Array.from(document.querySelectorAll('.desktop-nav__dropdown'));

    const closeDesktopDropdown = (dropdown, restoreFocus = false) => {
        dropdown.classList.remove('is-open');
        const trigger = dropdown.querySelector('.desktop-nav__trigger');
        if (trigger) {
            trigger.setAttribute('aria-expanded', 'false');
            if (restoreFocus) trigger.focus();
        }
    };

    const closeAllDesktopDropdowns = (except = null) => {
        desktopDropdowns.forEach((dropdown) => {
            if (dropdown !== except) closeDesktopDropdown(dropdown);
        });
    };

    desktopDropdowns.forEach((dropdown) => {
        const trigger = dropdown.querySelector('.desktop-nav__trigger');
        if (!trigger) return;

        const openDropdown = () => {
            closeAllDesktopDropdowns(dropdown);
            dropdown.classList.add('is-open');
            trigger.setAttribute('aria-expanded', 'true');
        };

        trigger.addEventListener('click', openDropdown);

        dropdown.addEventListener('mouseenter', openDropdown);
        dropdown.addEventListener('mouseleave', () => {
            if (!dropdown.contains(document.activeElement)) closeDesktopDropdown(dropdown);
        });
        dropdown.addEventListener('focusin', openDropdown);
        dropdown.addEventListener('focusout', (event) => {
            if (!dropdown.contains(event.relatedTarget)) closeDesktopDropdown(dropdown);
        });

        dropdown.querySelectorAll('.desktop-nav__menu a').forEach((link) => {
            link.addEventListener('click', () => closeDesktopDropdown(dropdown));
        });
    });

    document.addEventListener('click', (event) => {
        if (event.target instanceof Element && !event.target.closest('.desktop-nav__dropdown')) {
            closeAllDesktopDropdowns();
        }
    });

    const heroSlider = document.querySelector('[data-hero-slider]');
    if (heroSlider) {
        const slides = Array.from(heroSlider.querySelectorAll('[data-slide]'));
        const dots = Array.from(heroSlider.querySelectorAll('[data-slide-to]'));
        const counter = heroSlider.querySelector('[data-slide-counter]');
        let currentSlide = 0;

        const showSlide = (index) => {
            currentSlide = (index + slides.length) % slides.length;
            slides.forEach((slide, slideIndex) => {
                const isActive = slideIndex === currentSlide;
                slide.hidden = !isActive;
                slide.classList.toggle('is-active', isActive);
            });
            dots.forEach((dot, dotIndex) => {
                const isActive = dotIndex === currentSlide;
                dot.classList.toggle('is-active', isActive);
                dot.setAttribute('aria-pressed', String(isActive));
            });
            if (counter) {
                counter.textContent = `${String(currentSlide + 1).padStart(2, '0')} / ${String(slides.length).padStart(2, '0')}`;
            }
        };

        heroSlider.addEventListener('click', (event) => {
            if (!(event.target instanceof Element)) return;
            if (event.target.closest('[data-slide-next]')) showSlide(currentSlide + 1);
            if (event.target.closest('[data-slide-previous]')) showSlide(currentSlide - 1);

            const dot = event.target.closest('[data-slide-to]');
            if (dot) showSlide(Number(dot.dataset.slideTo));
        });

        heroSlider.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowRight') {
                event.preventDefault();
                showSlide(currentSlide + 1);
            } else if (event.key === 'ArrowLeft') {
                event.preventDefault();
                showSlide(currentSlide - 1);
            }
        });
    }

    const productsCarousel = document.querySelector('[data-products-carousel]');
    if (productsCarousel) {
        const track = productsCarousel.querySelector('[data-products-track]');
        const viewport = productsCarousel.querySelector('.products-carousel__viewport');
        const previousButton = productsCarousel.querySelector('[data-products-previous]');
        const nextButton = productsCarousel.querySelector('[data-products-next]');
        const toggleButton = productsCarousel.querySelector('[data-products-toggle]');

        if (track && viewport && previousButton && nextButton && toggleButton) {
            productsCarousel.classList.add('is-ready');

            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            let manuallyPaused = prefersReducedMotion;
            let pointerInside = false;
            let focusInside = false;
            let autoplayTimer = null;
            let isAnimating = false;
            let transitionHandler = null;

            const slides = () => Array.from(track.children);
            const visibleCount = () => {
                const width = document.documentElement.clientWidth;
                if (width <= 540) return 1;
                if (width <= 860) return 2;
                return 4;
            };

            const updateAccessibleSlides = () => {
                const currentSlides = slides();
                const visibleSlides = Math.min(visibleCount(), currentSlides.length);

                currentSlides.forEach((slide, index) => {
                    const isVisible = index < visibleSlides;
                    slide.setAttribute('aria-label', `Slide ${index + 1} of ${currentSlides.length}`);
                    slide.setAttribute('aria-hidden', String(!isVisible));
                    slide.querySelectorAll('a, button').forEach((control) => {
                        if (isVisible) control.removeAttribute('tabindex');
                        else control.setAttribute('tabindex', '-1');
                    });
                });
            };

            const resetTrack = () => {
                track.style.transition = 'none';
                track.style.transform = 'translateX(0)';
                track.getBoundingClientRect();
                track.style.removeProperty('transition');
            };

            const cancelTransition = () => {
                if (transitionHandler) {
                    track.removeEventListener('transitionend', transitionHandler);
                    transitionHandler = null;
                }
                isAnimating = false;
                resetTrack();
            };

            const slideStep = () => {
                const firstSlide = track.firstElementChild;
                if (!firstSlide) return 0;

                const styles = window.getComputedStyle(track);
                const gap = parseFloat(styles.columnGap || styles.gap) || 0;
                return firstSlide.getBoundingClientRect().width + gap;
            };

            const animateTo = (transform, onComplete) => {
                isAnimating = true;
                transitionHandler = (event) => {
                    if (event.target !== track) return;

                    track.removeEventListener('transitionend', transitionHandler);
                    transitionHandler = null;
                    onComplete();
                    resetTrack();
                    isAnimating = false;
                    updateAccessibleSlides();
                };
                track.addEventListener('transitionend', transitionHandler);
                track.style.transform = transform;
            };

            const moveNext = () => {
                if (isAnimating || slides().length <= visibleCount()) return;

                const firstSlide = track.firstElementChild;
                if (!firstSlide) return;

                if (prefersReducedMotion) {
                    track.append(firstSlide);
                    updateAccessibleSlides();
                    return;
                }

                animateTo(`translateX(-${slideStep()}px)`, () => track.append(firstSlide));
            };

            const movePrevious = () => {
                if (isAnimating || slides().length <= visibleCount()) return;

                const lastSlide = track.lastElementChild;
                if (!lastSlide) return;

                if (prefersReducedMotion) {
                    track.prepend(lastSlide);
                    updateAccessibleSlides();
                    return;
                }

                track.style.transition = 'none';
                track.prepend(lastSlide);
                track.style.transform = `translateX(-${slideStep()}px)`;
                track.getBoundingClientRect();
                track.style.removeProperty('transition');
                animateTo('translateX(0)', () => {});
            };

            const updateAutoplay = () => {
                if (autoplayTimer !== null) {
                    window.clearInterval(autoplayTimer);
                    autoplayTimer = null;
                }

                if (!manuallyPaused && !pointerInside && !focusInside && !document.hidden && slides().length > visibleCount()) {
                    autoplayTimer = window.setInterval(moveNext, 2500);
                }
            };

            const renderToggleButton = () => {
                const icon = toggleButton.querySelector('i');
                toggleButton.setAttribute('aria-pressed', String(manuallyPaused));
                toggleButton.setAttribute(
                    'aria-label',
                    manuallyPaused ? 'Resume automatic product rotation' : 'Pause automatic product rotation'
                );
                if (icon) {
                    icon.classList.toggle('fa-play', manuallyPaused);
                    icon.classList.toggle('fa-pause', !manuallyPaused);
                }
            };

            previousButton.addEventListener('click', movePrevious);
            nextButton.addEventListener('click', moveNext);
            toggleButton.addEventListener('click', () => {
                manuallyPaused = !manuallyPaused;
                renderToggleButton();
                updateAutoplay();
            });

            productsCarousel.addEventListener('pointerenter', () => {
                pointerInside = true;
                updateAutoplay();
            });
            productsCarousel.addEventListener('pointerleave', () => {
                pointerInside = false;
                updateAutoplay();
            });
            productsCarousel.addEventListener('focusin', () => {
                focusInside = true;
                updateAutoplay();
            });
            productsCarousel.addEventListener('focusout', (event) => {
                focusInside = productsCarousel.contains(event.relatedTarget);
                updateAutoplay();
            });

            let touchStartX = null;
            viewport.addEventListener('touchstart', (event) => {
                touchStartX = event.changedTouches[0].clientX;
            }, { passive: true });
            viewport.addEventListener('touchend', (event) => {
                if (touchStartX === null) return;
                const distance = event.changedTouches[0].clientX - touchStartX;
                if (Math.abs(distance) > 40) {
                    if (distance < 0) moveNext();
                    else movePrevious();
                }
                touchStartX = null;
            }, { passive: true });

            document.addEventListener('visibilitychange', updateAutoplay);
            window.addEventListener('resize', () => {
                cancelTransition();
                updateAccessibleSlides();
                updateAutoplay();
            });

            updateAccessibleSlides();
            renderToggleButton();
            updateAutoplay();
        }
    }

    if (!menuToggle || !drawer) return;

    const closeMenu = (restoreFocus = true) => {
        body.classList.remove('menu-open');
        menuToggle.setAttribute('aria-expanded', 'false');
        menuToggle.setAttribute('aria-label', 'Open navigation menu');
        drawer.setAttribute('aria-hidden', 'true');
        if (menuIcon) menuIcon.className = 'fa-solid fa-bars';
        if (restoreFocus) menuToggle.focus();
    };

    const openMenu = () => {
        body.classList.add('menu-open');
        menuToggle.setAttribute('aria-expanded', 'true');
        menuToggle.setAttribute('aria-label', 'Close navigation menu');
        drawer.setAttribute('aria-hidden', 'false');
        if (menuIcon) menuIcon.className = 'fa-solid fa-xmark';
        const firstLink = drawer.querySelector('a');
        if (firstLink) firstLink.focus();
    };

    menuToggle.addEventListener('click', () => {
        if (body.classList.contains('menu-open')) closeMenu();
        else openMenu();
    });

    if (closeButton) closeButton.addEventListener('click', () => closeMenu());
    if (overlay) overlay.addEventListener('click', () => closeMenu());

    drawer.querySelectorAll('.mobile-drawer__nav a').forEach((link) => {
        link.addEventListener('click', () => closeMenu(false));
    });

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        if (body.classList.contains('menu-open')) {
            closeMenu();
            return;
        }
        const openDropdown = desktopDropdowns.find((dropdown) => dropdown.classList.contains('is-open'));
        if (openDropdown) closeDesktopDropdown(openDropdown, true);
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth > 860 && body.classList.contains('menu-open')) {
            closeMenu(false);
        }
        if (window.innerWidth <= 860) closeAllDesktopDropdowns();
    });
    const testimonialsSlider = document.querySelector('[data-testimonials-slider]');
    if (testimonialsSlider) {
        const testimonialSlides = Array.from(testimonialsSlider.querySelectorAll('[data-testimonial-slide]'));
        const testimonialDots = Array.from(testimonialsSlider.querySelectorAll('[data-testimonial-dot]'));
        let activeTestimonial = 0;

        const showTestimonial = (index) => {
            activeTestimonial = (index + testimonialSlides.length) % testimonialSlides.length;
            testimonialSlides.forEach((slide, i) => {
                const isActive = i === activeTestimonial;
                slide.classList.toggle('is-active', isActive);
                slide.hidden = !isActive;
            });
            testimonialDots.forEach((dot, i) => {
                const isActive = i === activeTestimonial;
                dot.classList.toggle('is-active', isActive);
                dot.setAttribute('aria-pressed', String(isActive));
            });
        };

        testimonialDots.forEach((dot, index) => {
            dot.addEventListener('click', () => showTestimonial(index));
        });

        window.setInterval(() => showTestimonial(activeTestimonial + 1), 5000);
    }
})();
