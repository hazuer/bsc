// Desplazamiento suave solo después de cargar: así /#contact abre directo en su sección
window.addEventListener('load', () => setTimeout(() => document.documentElement.classList.add('smooth'), 100));

document.addEventListener('DOMContentLoaded', () => {
    /* Mobile menu */
    const toggle = document.getElementById('mobile-toggle');
    const menu = document.getElementById('nav-menu');
    const navLinks = document.querySelectorAll('.nav-menu .nav-link');

    const setMenu = (open) => {
        menu.classList.toggle('active', open);
        toggle.setAttribute('aria-expanded', open);
        toggle.querySelector('i').className = open ? 'fas fa-times' : 'fas fa-bars';
    };

    toggle.addEventListener('click', () => {
        const open = !menu.classList.contains('active');
        if (open) setSearch(false);
        setMenu(open);
    });
    navLinks.forEach((link) => link.addEventListener('click', () => setMenu(false)));

    /* Header background and, on the home page, the link of the visible section */
    const header = document.getElementById('header');
    const spied = [...navLinks]
        .map((link) => ({ link, section: document.getElementById(link.dataset.section || '') }))
        .filter((item) => item.section);

    const onScroll = () => {
        header.classList.toggle('scrolled', window.scrollY > 50);

        if (!spied.length) return;

        const line = window.scrollY + window.innerHeight / 3;
        const current = spied.filter(({ section }) => {
            const top = section.getBoundingClientRect().top + window.scrollY;
            return top <= line && top + section.offsetHeight > line;
        }).pop();

        spied.forEach((item) => item.link.classList.toggle('active', item === current));
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    /* Hero slider */
    const slides = document.querySelectorAll('.hero:not(.cine) .hero-slider .slide, .page-hero .hero-slider .slide');
    let currentSlide = 0;

    if (slides.length > 1) {
        setInterval(() => {
            slides[currentSlide].classList.remove('active');
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].classList.add('active');
        }, 6000);
    }

    /* Home hero: each thumbnail's progress bar sets the pace */
    const cine = document.querySelector('.cine');
    if (cine) {
        const frames = cine.querySelectorAll('.cine-slider .slide');
        const captions = cine.querySelectorAll('.cine-caption');
        const thumbs = cine.querySelectorAll('.cine-thumb');
        const still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let shown = 0;

        const go = (next) => {
            shown = (next + frames.length) % frames.length;
            [frames, captions, thumbs].forEach((list) => list.forEach((el, i) => el.classList.toggle('active', i === shown)));
            captions.forEach((caption, i) => {
                caption.toggleAttribute('aria-hidden', i !== shown);
                caption.tabIndex = i === shown ? 0 : -1;
            });
            thumbs.forEach((thumb, i) => thumb.toggleAttribute('aria-current', i === shown));
        };

        thumbs.forEach((thumb, i) => {
            thumb.addEventListener('click', () => go(i));
            thumb.querySelector('.cine-progress').addEventListener('animationend', () => {
                if (!still && i === shown) go(shown + 1);
            });
        });

        // Pausa mientras el teclado recorre la barra inferior
        cine.addEventListener('focusin', (event) => cine.classList.toggle('paused', !!event.target.closest('.cine-bottom')));
        cine.addEventListener('focusout', () => cine.classList.remove('paused'));
    }

    /* Counters under the hero */
    const counters = document.querySelectorAll('[data-count]');
    if (counters.length && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        const count = (el) => {
            const target = Number(el.dataset.count);
            const start = performance.now();
            const step = (now) => {
                const t = Math.min((now - start) / 1600, 1);
                el.textContent = Math.round(target * (1 - Math.pow(1 - t, 3)));
                if (t < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        };
        const counterObserver = new IntersectionObserver((entries) => {
            entries.filter((entry) => entry.isIntersecting).forEach((entry) => {
                count(entry.target);
                counterObserver.unobserve(entry.target);
            });
        }, { threshold: 0.6 });
        counters.forEach((el) => {
            el.textContent = '0';
            counterObserver.observe(el);
        });
    }

    /* Reveal on scroll */
    const observer = new IntersectionObserver((entries) => {
        entries.filter((entry) => entry.isIntersecting).forEach((entry) => {
            entry.target.classList.add('active');
            observer.unobserve(entry.target);
        });
    }, { threshold: 0.05 });

    document.querySelectorAll('.reveal-up, .reveal-left, .reveal-right').forEach((el) => observer.observe(el));

    /* Search box: the magnifier opens it; without JavaScript it links to the search page */
    const searchToggle = document.getElementById('search-toggle');
    const searchPanel = document.getElementById('search-panel');
    const searchInput = document.getElementById('search-input');

    const setSearch = (open) => {
        searchPanel.hidden = !open;
        header.classList.toggle('search-open', open);
        searchToggle.setAttribute('aria-expanded', open);
        if (open) {
            setMenu(false);
            searchInput.focus();
            searchInput.select();
        }
    };

    searchToggle.addEventListener('click', (event) => {
        event.preventDefault();
        setSearch(searchPanel.hidden);
    });
    document.getElementById('search-close').addEventListener('click', () => {
        setSearch(false);
        searchToggle.focus();
    });
    searchPanel.querySelector('form').addEventListener('submit', (event) => {
        if (!searchInput.value.trim()) event.preventDefault();
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !searchPanel.hidden) {
            setSearch(false);
            searchToggle.focus();
        }
    });
    document.addEventListener('click', (event) => {
        if (!searchPanel.hidden && !header.contains(event.target)) setSearch(false);
    });

    /* Project filters */
    const filters = document.querySelectorAll('.filter');
    filters.forEach((button) => button.addEventListener('click', () => {
        filters.forEach((other) => {
            other.classList.toggle('active', other === button);
            other.setAttribute('aria-pressed', other === button);
        });
        document.querySelectorAll('.portfolio-item').forEach((item) => {
            item.hidden = button.dataset.filter !== '' && item.dataset.category !== button.dataset.filter;
        });
    }));

    /* Avoid double submissions */
    document.getElementById('contactForm')?.addEventListener('submit', (event) => {
        const button = event.target.querySelector('button[type="submit"]');
        button.disabled = true;
        button.textContent = 'Sending...';
    });

    /* Lightbox */
    const photos = [...document.querySelectorAll('.project-gallery button')];
    if (!photos.length) return;

    const lightbox = document.createElement('div');
    lightbox.id = 'custom-lightbox';
    lightbox.setAttribute('role', 'dialog');
    lightbox.setAttribute('aria-label', 'Project photos');
    lightbox.innerHTML = `
        <div class="lightbox-overlay"></div>
        <div class="lightbox-content">
            <img class="lightbox-image" alt="">
            <button type="button" class="lightbox-prev" aria-label="Previous photo"><i class="fas fa-chevron-left"></i></button>
            <button type="button" class="lightbox-next" aria-label="Next photo"><i class="fas fa-chevron-right"></i></button>
            <button type="button" class="lightbox-close" aria-label="Close"><i class="fas fa-times"></i></button>
        </div>`;
    document.body.appendChild(lightbox);

    const image = lightbox.querySelector('.lightbox-image');
    let index = 0;

    const show = (next) => {
        index = (next + photos.length) % photos.length;
        const source = photos[index].querySelector('img');
        image.src = source.src;
        image.alt = source.alt;
        lightbox.classList.add('active');
        document.body.style.overflow = 'hidden';
    };

    const hide = () => {
        lightbox.classList.remove('active');
        document.body.style.overflow = '';
        photos[index].focus();
    };

    photos.forEach((photo, i) => photo.addEventListener('click', () => {
        show(i);
        lightbox.querySelector('.lightbox-close').focus();
    }));
    lightbox.querySelector('.lightbox-overlay').addEventListener('click', hide);
    lightbox.querySelector('.lightbox-close').addEventListener('click', hide);
    lightbox.querySelector('.lightbox-prev').addEventListener('click', () => show(index - 1));
    lightbox.querySelector('.lightbox-next').addEventListener('click', () => show(index + 1));

    document.addEventListener('keydown', (event) => {
        if (!lightbox.classList.contains('active')) return;
        if (event.key === 'Escape') hide();
        if (event.key === 'ArrowLeft') show(index - 1);
        if (event.key === 'ArrowRight') show(index + 1);
    });
});
