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
        const heroToggle = heroSlider.querySelector('[data-slide-toggle]');
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let currentSlide = 0;
        let isTransitioning = false;
        let heroAutoplayTimer = null;
        let heroManuallyPaused = prefersReducedMotion;

        const stopHeroAutoplay = () => {
            if (heroAutoplayTimer !== null) {
                window.clearInterval(heroAutoplayTimer);
                heroAutoplayTimer = null;
            }
        };

        const startHeroAutoplay = () => {
            stopHeroAutoplay();
            if (!heroManuallyPaused && !prefersReducedMotion && !document.hidden && slides.length > 1) {
                heroAutoplayTimer = window.setInterval(() => {
                    showSlide(currentSlide + 1, 1);
                }, 2000);
            }
        };

        const updateIndicators = (targetIndex) => {
            dots.forEach((dot, dotIndex) => {
                const isActive = dotIndex === targetIndex;
                dot.classList.toggle('is-active', isActive);
                dot.setAttribute('aria-pressed', String(isActive));
            });
            if (counter) {
                counter.textContent = `${String(targetIndex + 1).padStart(2, '0')} / ${String(slides.length).padStart(2, '0')}`;
            }
        };

        const showSlide = (index, direction = 1) => {
            const targetIndex = (index + slides.length) % slides.length;
            if (targetIndex === currentSlide || isTransitioning) return;

            const outgoingSlide = slides[currentSlide];
            const incomingSlide = slides[targetIndex];
            currentSlide = targetIndex;
            updateIndicators(currentSlide);

            if (prefersReducedMotion) {
                outgoingSlide.hidden = true;
                outgoingSlide.classList.remove('is-active');
                incomingSlide.hidden = false;
                incomingSlide.classList.add('is-active');
                return;
            }

            isTransitioning = true;
            const rect = heroSlider.getBoundingClientRect();
            const cols = rect.width <= 640 ? 6 : rect.width <= 1024 ? 10 : 12;
            const rows = Math.max(4, Math.round(cols * (rect.height / rect.width)));
            const tileWidth = rect.width / cols;
            const tileHeight = rect.height / rows;

            // Temporarily read incoming slide background without displaying it
            incomingSlide.hidden = false;
            const incomingStyle = window.getComputedStyle(incomingSlide);
            const incomingBg = incomingStyle.backgroundImage;
            const incomingPos = incomingStyle.backgroundPosition;
            incomingSlide.hidden = true;

            // Compute exact "cover" background dimensions so tiles match the slide pixel-for-pixel
            let bgW = rect.width;
            let bgH = rect.height;
            let offsetX = 0;
            let offsetY = 0;
            const urlMatch = incomingBg.match(/url\(["']?(.+?)["']?\)/);
            if (urlMatch) {
                const probe = new Image();
                probe.src = urlMatch[1];
                if (probe.naturalWidth && probe.naturalHeight) {
                    const scale = Math.max(rect.width / probe.naturalWidth, rect.height / probe.naturalHeight);
                    bgW = probe.naturalWidth * scale;
                    bgH = probe.naturalHeight * scale;
                    const posXFactor = incomingPos.includes('100%') || incomingPos.includes('right') ? 1 : 0.5;
                    offsetX = (rect.width - bgW) * posXFactor;
                    offsetY = (rect.height - bgH) * 0.5;
                }
            }

            const board = document.createElement('div');
            board.className = 'hero-checkerboard';
            board.setAttribute('aria-hidden', 'true');

            let maxDelay = 0;
            for (let row = 0; row < rows; row += 1) {
                for (let col = 0; col < cols; col += 1) {
                    const tile = document.createElement('span');
                    tile.className = 'hero-checkerboard__tile';

                    const x = col * tileWidth;
                    const y = row * tileHeight;
                    const dirCol = direction >= 0 ? col : (cols - 1 - col);
                    const parityOffset = (row + col) % 2 === 0 ? 0 : 120;
                    const delay = parityOffset + dirCol * 22 + row * 12;
                    if (delay > maxDelay) maxDelay = delay;

                    tile.style.left = `${x}px`;
                    tile.style.top = `${y}px`;
                    tile.style.width = `${Math.ceil(tileWidth + 1)}px`;
                    tile.style.height = `${Math.ceil(tileHeight + 1)}px`;
                    tile.style.backgroundImage = incomingBg;
                    tile.style.backgroundSize = `${bgW}px ${bgH}px`;
                    tile.style.backgroundPosition = `${offsetX - x}px ${offsetY - y}px`;
                    tile.style.animationDelay = `${delay}ms`;

                    board.append(tile);
                }
            }

            heroSlider.append(board);

            window.setTimeout(() => {
                outgoingSlide.hidden = true;
                outgoingSlide.classList.remove('is-active');
                incomingSlide.hidden = false;
                incomingSlide.classList.add('is-active');
                board.remove();
                isTransitioning = false;
            }, maxDelay + 400);
        };

        heroSlider.addEventListener('click', (event) => {
            if (!(event.target instanceof Element)) return;
            if (event.target.closest('[data-slide-next]')) showSlide(currentSlide + 1, 1);
            if (event.target.closest('[data-slide-previous]')) showSlide(currentSlide - 1, -1);

            if (event.target.closest('[data-slide-toggle]') && heroToggle) {
                heroManuallyPaused = !heroManuallyPaused;
                const icon = heroToggle.querySelector('i');
                heroToggle.setAttribute('aria-pressed', String(heroManuallyPaused));
                heroToggle.setAttribute(
                    'aria-label',
                    heroManuallyPaused ? 'Resume automatic slideshow' : 'Pause automatic slideshow'
                );
                if (icon) {
                    icon.classList.toggle('fa-play', heroManuallyPaused);
                    icon.classList.toggle('fa-pause', !heroManuallyPaused);
                }
                if (heroManuallyPaused) stopHeroAutoplay();
                else startHeroAutoplay();
            }

            const dot = event.target.closest('[data-slide-to]');
            if (dot) {
                const target = Number(dot.dataset.slideTo);
                showSlide(target, target >= currentSlide ? 1 : -1);
            }
        });

        heroSlider.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowRight') {
                event.preventDefault();
                showSlide(currentSlide + 1, 1);
            } else if (event.key === 'ArrowLeft') {
                event.preventDefault();
                showSlide(currentSlide - 1, -1);
            }
        });

        heroSlider.addEventListener('pointerenter', stopHeroAutoplay);
        heroSlider.addEventListener('pointerleave', startHeroAutoplay);
        heroSlider.addEventListener('focusin', stopHeroAutoplay);
        heroSlider.addEventListener('focusout', (event) => {
            if (!heroSlider.contains(event.relatedTarget)) startHeroAutoplay();
        });
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) stopHeroAutoplay();
            else startHeroAutoplay();
        });

        startHeroAutoplay();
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

    const galleryTrack = document.querySelector('[data-gallery-track]');
    if (galleryTrack && galleryTrack.children.length > 0) {
        const originalCards = Array.from(galleryTrack.children);
        originalCards.forEach((card) => {
            const clone = card.cloneNode(true);
            clone.setAttribute('aria-hidden', 'true');
            galleryTrack.append(clone);
        });
    }

    const revealTargets = document.querySelectorAll(
        '.distributors, .home-highlights, .products-section, .testimonials-section, .industries-section, .gallery-section, .home-contact-cta'
    );
    if (revealTargets.length) {
        if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            const observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-revealed');
                            observer.unobserve(entry.target);
                        }
                    });
                },
                { threshold: 0.12 }
            );
            revealTargets.forEach((el) => {
                el.classList.add('reveal-on-scroll');
                observer.observe(el);
            });
        } else {
            revealTargets.forEach((el) => el.classList.add('is-revealed'));
        }
    }
})();

document.querySelectorAll('[data-product-tabs]').forEach((tabsRoot) => {
    const buttons = tabsRoot.querySelectorAll('[data-tab-target]');
    const panels = tabsRoot.querySelectorAll('[role="tabpanel"]');

    buttons.forEach((button) => {
        button.addEventListener('click', () => {
            const targetId = button.getAttribute('data-tab-target');

            buttons.forEach((btn) => {
                const isActive = btn === button;
                btn.classList.toggle('is-active', isActive);
                btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
            });

            panels.forEach((panel) => {
                panel.hidden = panel.id !== targetId;
            });
        });
    });
});

document.querySelectorAll('[data-ajax-form]').forEach((form) => {
    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!form.reportValidity()) {
            return;
        }

        const statusEl = form.querySelector('.form-status');
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn ? submitBtn.innerHTML : '';

        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Sending...';
        }
        if (statusEl) {
            statusEl.hidden = true;
            statusEl.className = 'form-status';
        }

        try {
            const response = await fetch(form.getAttribute('action') || 'send-enquiry.php', {
                method: 'POST',
                body: new FormData(form),
            });
            const data = await response.json();

            if (statusEl) {
                statusEl.textContent = data.message || (data.ok ? 'Message sent successfully.' : 'Unable to send message.');
                statusEl.classList.add(data.ok ? 'is-success' : 'is-error');
                statusEl.hidden = false;
            }
            if (data.ok) {
                form.reset();
            }
        } catch (err) {
            if (statusEl) {
                statusEl.textContent = 'Network error. Please try again or call +91 98030-31327.';
                statusEl.classList.add('is-error');
                statusEl.hidden = false;
            }
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        }
    });
});

document.querySelectorAll('[data-sidebar-toggle]').forEach((toggle) => {
    toggle.addEventListener('click', () => {
        const nav = document.getElementById(toggle.getAttribute('aria-controls'));
        if (!nav) return;
        const isOpen = nav.classList.toggle('is-open');
        toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });
});

(() => {
    const root = document.querySelector('[data-vp-chatbot]');
    if (!root) return;

    const launcher = root.querySelector('[data-chatbot-open]');
    const popup = root.querySelector('[data-chatbot-popup]');
    const closeBtn = root.querySelector('[data-chatbot-close]');
    const muteBtn = root.querySelector('[data-chatbot-mute]');
    const messagesEl = root.querySelector('[data-chatbot-messages]');
    const typingEl = root.querySelector('[data-chatbot-typing]');
    const actionsEl = root.querySelector('[data-chatbot-actions]');

    const MUTE_KEY = 'vp_chatbot_muted';
    const CHIME_KEY = 'vp_chatbot_chime_played';
    let isMuted = localStorage.getItem(MUTE_KEY) === '1';
    let sequenceStarted = false;
    let pendingChime = false;

    const updateMuteIcon = () => {
        const icon = muteBtn.querySelector('i');
        if (icon) {
            icon.className = isMuted ? 'fa-solid fa-volume-xmark' : 'fa-solid fa-volume-high';
        }
        muteBtn.setAttribute('aria-label', isMuted ? 'Unmute notification sound' : 'Mute notification sound');
    };

    let sharedAudioCtx = null;

    const playSoftChime = (force = false) => {
        if (isMuted || (!force && sessionStorage.getItem(CHIME_KEY) === '1')) {
            return;
        }
        const AudioCtx = window.AudioContext || window.webkitAudioContext;
        if (!AudioCtx) return;

        try {
            if (!sharedAudioCtx) {
                sharedAudioCtx = new AudioCtx();
            }
            if (sharedAudioCtx.state === 'suspended') {
                pendingChime = true;
                sharedAudioCtx.resume().then(() => {
                    if (sharedAudioCtx.state === 'running') {
                        triggerNotes(sharedAudioCtx);
                    }
                }).catch(() => {
                    pendingChime = true;
                });
            } else {
                triggerNotes(sharedAudioCtx);
            }
        } catch (e) {
            pendingChime = true;
        }
    };

    const triggerNotes = (ctx) => {
        if (isMuted || sessionStorage.getItem(CHIME_KEY) === '1') return;
        sessionStorage.setItem(CHIME_KEY, '1');
        pendingChime = false;

        const now = ctx.currentTime;
        const notes = [523.25, 659.25, 783.99];
        notes.forEach((freq, idx) => {
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = 'sine';
            osc.frequency.setValueAtTime(freq, now + idx * 0.1);
            gain.gain.setValueAtTime(0.0001, now + idx * 0.1);
            gain.gain.exponentialRampToValueAtTime(0.12, now + idx * 0.1 + 0.02);
            gain.gain.exponentialRampToValueAtTime(0.0001, now + idx * 0.1 + 0.32);
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start(now + idx * 0.1);
            osc.stop(now + idx * 0.1 + 0.35);
        });
    };

    const appendMessage = (text) => {
        const msg = document.createElement('div');
        msg.className = 'vp-chatbot__msg';
        msg.textContent = text;
        messagesEl.appendChild(msg);
        messagesEl.scrollTop = messagesEl.scrollHeight;
    };

    const startGreetingSequence = () => {
        if (sequenceStarted) return;
        sequenceStarted = true;

        if (actionsEl) {
            actionsEl.hidden = false;
        }

        setTimeout(() => {
            if (typingEl) typingEl.hidden = true;
            appendMessage("Hello! 👋 Welcome to Veera Poly Pack. Looking for quality plastic packaging solutions? We're here to help!");

            setTimeout(() => {
                appendMessage('Explore our products or send us your enquiry. How can we assist you today?');
                if (productsPanel) {
                    productsPanel.hidden = false;
                    messagesEl.appendChild(productsPanel);
                    messagesEl.scrollTop = messagesEl.scrollHeight;
                }
            }, 900);
        }, 700);
    };

    const openPopup = (withChime) => {
        popup.hidden = false;
        launcher.hidden = true;
        launcher.setAttribute('aria-expanded', 'true');
        startGreetingSequence();
        if (withChime) {
            playSoftChime();
        }
    };

    const closePopup = () => {
        popup.hidden = true;
        launcher.hidden = false;
        launcher.setAttribute('aria-expanded', 'false');
    };

    updateMuteIcon();

    muteBtn.addEventListener('click', () => {
        isMuted = !isMuted;
        localStorage.setItem(MUTE_KEY, isMuted ? '1' : '0');
        updateMuteIcon();
    });

    closeBtn.addEventListener('click', closePopup);
    launcher.addEventListener('click', () => openPopup(false));

    const liveChatBtn = root.querySelector('[data-chatbot-live-chat]');
    if (liveChatBtn) {
        liveChatBtn.addEventListener('click', () => playSoftChime(true));
    }

    const productsPanel = root.querySelector('[data-chatbot-products]');
    const enquiryPanel = root.querySelector('[data-chatbot-enquiry]');
    const enquiryTitle = root.querySelector('[data-chatbot-enquiry-title]');
    const productInput = root.querySelector('[data-chatbot-product-input]');

    root.querySelectorAll('[data-chatbot-select-product]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const product = btn.getAttribute('data-chatbot-select-product') || '';
            if (productInput) productInput.value = product;
            if (enquiryTitle) enquiryTitle.textContent = product ? `Enquiry: ${product}` : 'Send Enquiry';
            if (productsPanel) productsPanel.hidden = true;
            if (enquiryPanel) {
                enquiryPanel.hidden = false;
                messagesEl.appendChild(enquiryPanel);
                messagesEl.scrollTop = messagesEl.scrollHeight;
            }
        });
    });

    root.querySelectorAll('[data-chatbot-show]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = btn.getAttribute('data-chatbot-show');
            if (productsPanel) productsPanel.hidden = target !== 'products';
            if (enquiryPanel) enquiryPanel.hidden = target !== 'enquiry';
            const activePanel = target === 'products' ? productsPanel : enquiryPanel;
            if (activePanel) {
                messagesEl.appendChild(activePanel);
                messagesEl.scrollTop = messagesEl.scrollHeight;
            }
        });
    });

    const handleFirstInteraction = () => {
        if (isMuted || sessionStorage.getItem(CHIME_KEY) === '1') {
            window.removeEventListener('pointerdown', handleFirstInteraction);
            window.removeEventListener('keydown', handleFirstInteraction);
            return;
        }
        if (pendingChime) {
            playSoftChime();
            window.removeEventListener('pointerdown', handleFirstInteraction);
            window.removeEventListener('keydown', handleFirstInteraction);
        }
    };
    window.addEventListener('pointerdown', handleFirstInteraction, { passive: true });
    window.addEventListener('keydown', handleFirstInteraction, { passive: true });

    setTimeout(() => {
        openPopup(true);
    }, 1200);
})();
