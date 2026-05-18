const navToggle = document.querySelector('.nav-toggle');
const navLinks = document.querySelector('.nav-links');

if (navToggle && navLinks) {
    navToggle.addEventListener('click', () => {
        const open = navLinks.classList.toggle('open');
        navToggle.setAttribute('aria-expanded', String(open));
    });

    navLinks.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            navLinks.classList.remove('open');
            navToggle.setAttribute('aria-expanded', 'false');
        });
    });
}

const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            observer.unobserve(entry.target);
        }
    });
}, { threshold: 0.15 });

document.querySelectorAll('.reveal').forEach((item) => observer.observe(item));

document.querySelectorAll('[data-carousel]').forEach((carousel) => {
    const track = carousel.querySelector('.carousel-track');
    const previous = carousel.querySelector('[data-carousel-prev]');
    const next = carousel.querySelector('[data-carousel-next]');
    const autoplay = carousel.hasAttribute('data-carousel-autoplay');
    let autoplayTimer = null;

    if (!track) {
        return;
    }

    const updateButtons = () => {
        if (!previous || !next) {
            return;
        }

        const maxScroll = track.scrollWidth - track.clientWidth - 2;
        previous.disabled = track.scrollLeft <= 2;
        next.disabled = track.scrollLeft >= maxScroll;
    };

    const slide = (direction) => {
        track.scrollBy({
            left: direction * track.clientWidth,
            behavior: 'smooth',
        });
    };

    if (previous && next) {
        previous.addEventListener('click', () => slide(-1));
        next.addEventListener('click', () => slide(1));
    }

    track.addEventListener('scroll', updateButtons, { passive: true });
    window.addEventListener('resize', updateButtons);
    updateButtons();

    if (autoplay) {
        const moveAutomatically = () => {
            const maxScroll = track.scrollWidth - track.clientWidth - 2;
            if (track.scrollLeft >= maxScroll) {
                track.scrollTo({ left: 0, behavior: 'smooth' });
                return;
            }

            track.scrollBy({
                left: track.clientWidth,
                behavior: 'smooth',
            });
        };

        const startAutoplay = () => {
            stopAutoplay();
            autoplayTimer = window.setInterval(moveAutomatically, 2800);
        };

        var stopAutoplay = () => {
            if (autoplayTimer) {
                window.clearInterval(autoplayTimer);
                autoplayTimer = null;
            }
        };

        carousel.addEventListener('mouseenter', stopAutoplay);
        carousel.addEventListener('mouseleave', startAutoplay);
        carousel.addEventListener('focusin', stopAutoplay);
        carousel.addEventListener('focusout', startAutoplay);
        startAutoplay();
    }
});
