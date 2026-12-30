// P Record International - Main JavaScript

// Gestion globale des erreurs non capturées
window.addEventListener('error', function(e) {
    // Ignorer les erreurs liées aux extensions de navigateur
    if (e.message && e.message.includes('message channel closed')) {
        return false; // Ne pas afficher cette erreur
    }
});

// Gestion des promesses rejetées non capturées
window.addEventListener('unhandledrejection', function(e) {
    // Ignorer les erreurs liées aux extensions de navigateur
    if (e.reason && e.reason.message && e.reason.message.includes('message channel closed')) {
        e.preventDefault(); // Empêcher l'affichage de l'erreur
        return false;
    }
});

document.addEventListener('DOMContentLoaded', function() {
    const handoff = document.querySelector('[data-contact-handoff]');
    if (handoff) {
        window.location.assign(handoff.href);
    }

    // Full-page sticky slideshow (style yombalmarket.com)
    function initHomeSlideshow() {
        const root = document.querySelector('[data-home-slideshow]');
        if (!root) return;

        const track = root.querySelector('[data-home-track]');
        const slides = root.querySelectorAll('.home-page__slide');
        if (!track || slides.length < 2) return;

        // Last slide is a clone of the first for seamless looping
        const realCount = slides.length - 1;
        const interval = parseInt(root.getAttribute('data-interval') || '5000', 10);
        let index = 0;
        let moving = false;
        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function setX(i, animate) {
            track.style.transition = (!animate || reduced) ? 'none' : '';
            track.style.transform = 'translate3d(-' + (i * 100) + '%, 0, 0)';
        }

        track.addEventListener('transitionend', function (e) {
            if (e.target !== track || e.propertyName !== 'transform') return;
            if (index < realCount) {
                moving = false;
                return;
            }
            // Jump back to first real slide without animation
            setX(0, false);
            void track.offsetWidth;
            track.style.transition = '';
            index = 0;
            moving = false;
        });

        window.setInterval(function () {
            if (moving && !reduced) return;
            moving = true;
            index += 1;
            setX(index, true);
            if (reduced && index >= realCount) {
                index = 0;
                setX(0, false);
                moving = false;
            }
        }, interval);
    }

    initHomeSlideshow();

    // Remove any leftover background video on homepage
    function removeBackgroundVideo() {
        document.querySelectorAll('.site-video-bg, .site-video-overlay').forEach(el => {
            if (el.tagName === 'VIDEO') {
                el.pause();
                el.removeAttribute('src');
                el.querySelectorAll('source').forEach(s => s.remove());
                el.load();
            }
            el.remove();
        });
        document.body.classList.remove('has-video-bg');
    }

    // Global background video (other pages only — never on homepage)
    function initBackgroundVideo() {
        const isHome = document.body.classList.contains('home-page') || document.querySelector('[data-home-slideshow]');
        if (isHome) {
            removeBackgroundVideo();
            return;
        }
        if (document.querySelector('.site-video-bg')) {
            return;
        }

        const body = document.body;
        if (!body) {
            return;
        }

        const video = document.createElement('video');
        video.className = 'site-video-bg';
        video.autoplay = true;
        video.muted = true;
        video.loop = true;
        video.playsInline = true;
        video.preload = 'auto';
        video.poster = 'image/videoframe_5196.png';
        video.setAttribute('muted', '');
        video.setAttribute('aria-hidden', 'true');

        const source = document.createElement('source');
        source.src = 'video/24497-344562750_medium%20(2).mp4';
        source.type = 'video/mp4';
        video.appendChild(source);

        const overlay = document.createElement('div');
        overlay.className = 'site-video-overlay';
        overlay.setAttribute('aria-hidden', 'true');

        body.prepend(overlay);
        body.prepend(video);
        body.classList.add('has-video-bg');

        const playPromise = video.play();
        if (playPromise && typeof playPromise.catch === 'function') {
            playPromise.catch(() => {
                // The poster image remains visible if autoplay is blocked.
            });
        }
    }

    initBackgroundVideo();

    // Mobile Menu Toggle
    const menuToggle = document.getElementById('menuToggle');
    const navMenu = document.getElementById('navMenu');

    if (menuToggle && navMenu) {
        menuToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            menuToggle.classList.toggle('active');
        });

        // Close menu when clicking on a link
        const navLinks = navMenu.querySelectorAll('a');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                navMenu.classList.remove('active');
                menuToggle.classList.remove('active');
            });
        });

        // Close menu when clicking outside
        document.addEventListener('click', function(event) {
            const isClickInsideNav = navMenu.contains(event.target);
            const isClickOnToggle = menuToggle.contains(event.target);
            
            if (!isClickInsideNav && !isClickOnToggle && navMenu.classList.contains('active')) {
                navMenu.classList.remove('active');
                menuToggle.classList.remove('active');
            }
        });
    }

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href !== '#' && href.length > 1) {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    const offsetTop = target.offsetTop - 70;
                    window.scrollTo({
                        top: offsetTop,
                        behavior: 'smooth'
                    });
                }
            }
        });
    });

    // Navbar background on scroll
    const navbar = document.querySelector('.navbar');
    if (navbar) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(15, 20, 25, 0.98)';
                navbar.style.boxShadow = '0 4px 16px rgba(0, 0, 0, 0.3)';
            } else {
                navbar.style.background = 'rgba(15, 20, 25, 0.95)';
                navbar.style.boxShadow = '0 4px 16px rgba(0, 0, 0, 0.2)';
            }
        });
    }

    // Scroll animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Observe elements for scroll animation
    document.querySelectorAll('.artist-card, .production-card, .event-card, .stat-item').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';
        observer.observe(el);
    });

    // Contact form validation (if exists)
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            const name = document.getElementById('name');
            const email = document.getElementById('email');
            const message = document.getElementById('message');
            let isValid = true;

            // Remove previous error classes
            [name, email, message].forEach(field => {
                if (field) {
                    field.classList.remove('error');
                }
            });

            // Validate name
            if (name && name.value.trim().length < 2) {
                name.classList.add('error');
                isValid = false;
            }

            // Validate email
            if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
                email.classList.add('error');
                isValid = false;
            }

            // Validate message
            if (message && message.value.trim().length < 10) {
                message.classList.add('error');
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
                alert('Veuillez remplir tous les champs correctement.');
            }
        });
    }

    // Lazy loading images
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    if (img.dataset.src) {
                        img.src = img.dataset.src;
                        img.removeAttribute('data-src');
                        imageObserver.unobserve(img);
                    }
                }
            });
        });

        document.querySelectorAll('img[data-src]').forEach(img => {
            imageObserver.observe(img);
        });
    }
});

