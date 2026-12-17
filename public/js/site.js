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

    toggle.addEventListener('click', () => setMenu(!menu.classList.contains('active')));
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
    const slides = document.querySelectorAll('.hero-slider .slide');
    let currentSlide = 0;

    if (slides.length > 1) {
        setInterval(() => {
            slides[currentSlide].classList.remove('active');
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].classList.add('active');
        }, 6000);
    }

    /* Reveal on scroll */
    const observer = new IntersectionObserver((entries) => {
        entries.filter((entry) => entry.isIntersecting).forEach((entry) => {
            entry.target.classList.add('active');
            observer.unobserve(entry.target);
        });
    }, { threshold: 0.05 });

    document.querySelectorAll('.reveal-up, .reveal-left, .reveal-right').forEach((el) => observer.observe(el));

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
