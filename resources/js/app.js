import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Smooth scrolling for in-page anchor links
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener('click', (e) => {
            const targetId = anchor.getAttribute('href');
            if (targetId && targetId !== '#') {
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    e.preventDefault();
                    targetElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        });
    });


    const revealItems = document.querySelectorAll('[data-reveal]');
    if (revealItems.length > 0) {
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                entry.target.classList.add('is-visible');
                revealObserver.unobserve(entry.target);
            });
        }, {
            threshold: 0.15,
        });

        revealItems.forEach((item) => {
            item.classList.add('reveal');
            revealObserver.observe(item);
        });
    }

    // Animated Number Counter on Scroll (Perhitungan Scroll Otomatis)
    const counterElements = document.querySelectorAll('[data-counter-target]');
    if (counterElements.length > 0) {
        const animateCounter = (el) => {
            const target = parseInt(el.getAttribute('data-counter-target'), 10) || 0;
            const duration = 1600; // ms
            const frameRate = 1000 / 60;
            const totalFrames = Math.max(1, Math.round(duration / frameRate));
            let frame = 0;

            const counterTimer = setInterval(() => {
                frame++;
                // Easing: easeOutExpo
                const progress = frame / totalFrames;
                const easeProgress = progress === 1 ? 1 : 1 - Math.pow(2, -10 * progress);
                const current = Math.round(easeProgress * target);

                el.textContent = current.toLocaleString('id-ID');

                if (frame >= totalFrames) {
                    el.textContent = target.toLocaleString('id-ID');
                    clearInterval(counterTimer);
                }
            }, frameRate);
        };

        const counterObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    const el = entry.target;
                    animateCounter(el);

                    // Animate progress bar in card if exists
                    const card = el.closest('[data-stat-card]');
                    if (card) {
                        const progressBar = card.querySelector('[data-stat-progress]');
                        if (progressBar) {
                            const targetWidth = progressBar.getAttribute('data-stat-progress') || '100%';
                            setTimeout(() => {
                                progressBar.style.width = targetWidth;
                            }, 120);
                        }
                    }

                    observer.unobserve(el);
                }
            });
        }, {
            threshold: 0.25,
        });

        counterElements.forEach((el) => {
            counterObserver.observe(el);
        });
    }

    const bioPanel = document.querySelector('#profile-bio-panel');
    const bioTriggers = document.querySelectorAll('[data-bio-trigger]');

    if (bioPanel && bioTriggers.length > 0) {
        const setText = (selector, value) => {
            const item = bioPanel.querySelector(selector);
            if (item) {
                item.textContent = value || '';
            }
        };

        const bioPhoto = bioPanel.querySelector('[data-bio-photo]');
        const bioImage = bioPanel.querySelector('[data-bio-image]');

        bioTriggers.forEach((trigger) => {
            trigger.addEventListener('click', () => {
                const tone = trigger.dataset.tone || 'blue';

                setText('[data-bio-name]', trigger.dataset.name);
                setText('[data-bio-role]', trigger.dataset.role);
                setText('[data-bio-location]', trigger.dataset.location);
                setText('[data-bio-cohort]', `${trigger.dataset.program || ''} - ${trigger.dataset.cohort || ''}`);
                setText('[data-bio-cohort-fact]', trigger.dataset.cohort);
                setText('[data-bio-program]', trigger.dataset.program);
                setText('[data-bio-copy]', trigger.dataset.bio);
                setText('[data-bio-company]', trigger.dataset.company);
                setText('[data-bio-category]', trigger.dataset.category);
                setText('[data-bio-initials]', trigger.dataset.initials);

                if (bioPhoto) {
                    bioPhoto.className = `landing-saintek-bio-photo landing-saintek-person-photo-${tone}`;
                }

                if (bioImage && trigger.dataset.photo) {
                    bioImage.src = trigger.dataset.photo;
                    bioImage.alt = `Foto dummy ${trigger.dataset.name || 'alumni'}`;
                }

                bioPanel.classList.remove('hidden');
                bioPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });

        bioPanel.querySelector('[data-bio-close]')?.addEventListener('click', () => {
            bioPanel.classList.add('hidden');
        });
    }

    const marqueeContainer = document.querySelector('#alumni-marquee-container');
    if (marqueeContainer) {
        // Dukungan touch di perangkat mobile/tablet: jeda sementara saat disentuh
        marqueeContainer.addEventListener('touchstart', () => {
            marqueeContainer.classList.add('is-paused');
        }, { passive: true });

        marqueeContainer.addEventListener('touchend', () => {
            setTimeout(() => {
                marqueeContainer.classList.remove('is-paused');
            }, 2200);
        }, { passive: true });
    }

    // ============================================
    // Smooth Parallax Scrolling Engine
    // ============================================
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        const heroBg = document.querySelector('[data-parallax-hero-bg]');
        const parallaxElements = document.querySelectorAll('[data-parallax-speed]');
        const mouseElements = document.querySelectorAll('[data-parallax-mouse]');

        let ticking = false;
        let windowHeight = window.innerHeight;

        window.addEventListener('resize', () => {
            windowHeight = window.innerHeight;
        }, { passive: true });

        const updateParallax = () => {
            const scrollY = window.pageYOffset || document.documentElement.scrollTop;

            // 1. Hero Background Parallax Glide (moves slower than scroll)
            if (heroBg && scrollY < windowHeight * 1.5) {
                const bgOffset = scrollY * 0.35;
                heroBg.style.transform = `translate3d(0, ${bgOffset.toFixed(2)}px, 0)`;
            }

            // 2. Section Elements & Ambient Orbs Multi-layer Parallax Depth
            parallaxElements.forEach((el) => {
                const rect = el.getBoundingClientRect();
                if (rect.bottom >= -150 && rect.top <= windowHeight + 150) {
                    const speed = parseFloat(el.dataset.parallaxSpeed) || 0.1;
                    const viewportCenter = windowHeight / 2;
                    const elementCenter = rect.top + rect.height / 2;
                    const distance = elementCenter - viewportCenter;
                    const yOffset = distance * speed;

                    el.style.transform = `translate3d(0, ${yOffset.toFixed(2)}px, 0)`;
                }
            });

            // 3. Sticky Hero Curtain Roll (scale & dim transition as content rolls over)
            const heroCurtainContent = document.querySelector('.landing-hero-content');
            const heroSection = document.querySelector('#beranda');
            if (heroSection && heroCurtainContent) {
                const scrollY = window.scrollY;
                const heroHeight = heroSection.offsetHeight || 600;
                if (scrollY <= heroHeight + 100) {
                    const progress = Math.min(1, Math.max(0, scrollY / heroHeight));
                    const scale = 1 - (progress * 0.05);
                    const opacity = Math.max(0, 1 - (progress * 0.75));
                    const ty = progress * 60;
                    heroCurtainContent.style.transform = `translate3d(0, ${ty.toFixed(1)}px, 0) scale(${scale.toFixed(3)})`;
                    heroCurtainContent.style.opacity = opacity.toFixed(2);
                }
            }

            ticking = false;
        };

        window.addEventListener('scroll', () => {
            if (!ticking) {
                window.requestAnimationFrame(updateParallax);
                ticking = true;
            }
        }, { passive: true });

        // Initial trigger
        updateParallax();

        // 3. Desktop Interactive Mouse Parallax Tilt for Hero Floating Badges
        if (mouseElements.length > 0 && window.innerWidth >= 1024) {
            const heroSection = document.querySelector('#beranda');
            if (heroSection) {
                heroSection.addEventListener('mousemove', (e) => {
                    const rect = heroSection.getBoundingClientRect();
                    const relX = e.clientX - (rect.left + rect.width / 2);
                    const relY = e.clientY - (rect.top + rect.height / 2);
                    const normX = relX / (rect.width / 2);
                    const normY = relY / (rect.height / 2);

                    mouseElements.forEach((el) => {
                        const factor = parseFloat(el.dataset.parallaxMouse) || 12;
                        const mx = normX * factor;
                        const my = normY * factor;
                        el.style.setProperty('--mouse-tx', `${mx.toFixed(1)}px`);
                        el.style.setProperty('--mouse-ty', `${my.toFixed(1)}px`);
                    });
                }, { passive: true });

                heroSection.addEventListener('mouseleave', () => {
                    mouseElements.forEach((el) => {
                        el.style.setProperty('--mouse-tx', '0px');
                        el.style.setProperty('--mouse-ty', '0px');
                    });
                });
            }
        }
    }
});
