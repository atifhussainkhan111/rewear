// Homepage slideshow: automatic rotation, arrows, dots and pause control.
const carousel = document.querySelector('.hero');
if (carousel) {
    const slides = carousel.querySelectorAll('.hero-slide');
    const dots = carousel.querySelectorAll('.slide-dot');
    const controls = carousel.querySelector('.hero-controls');
    const pauseButton = carousel.querySelector('.slide-pause');
    const names = ['The formal edit', 'The fancy edit', 'The casual edit'];
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let current = 0;
    let paused = reducedMotion.matches;
    let timer;
    let hovering = false;
    let focused = false;

    function showSlide(index) {
        current = (index + slides.length) % slides.length;
        slides.forEach((slide, i) => {
            const active = i === current;
            slide.classList.toggle('is-active', active);
            slide.setAttribute('aria-hidden', String(!active));
            slide.inert = !active;
            dots[i].classList.toggle('is-active', active);
            if (active) dots[i].setAttribute('aria-current', 'true');
            else dots[i].removeAttribute('aria-current');
        });
        carousel.querySelector('.slide-count').textContent = String(current + 1).padStart(2, '0');
        carousel.querySelector('.slide-name').textContent = names[current];
    }

    function schedule() {
        clearInterval(timer);
        if (!paused && !hovering && !focused && !document.hidden) {
            timer = setInterval(() => showSlide(current + 1), 6000);
        }
    }

    function updatePauseButton() {
        pauseButton.textContent = paused ? '▶' : 'Ⅱ';
        const label = paused ? 'Play slideshow' : 'Pause slideshow';
        pauseButton.setAttribute('aria-label', label);
        pauseButton.title = label;
        schedule();
    }

    function navigate(index) {
        showSlide(index);
        schedule();
    }

    carousel.querySelector('.slide-prev').addEventListener('click', () => navigate(current - 1));
    carousel.querySelector('.slide-next').addEventListener('click', () => navigate(current + 1));
    dots.forEach((dot, i) => dot.addEventListener('click', () => navigate(i)));
    pauseButton.addEventListener('click', () => {
        paused = !paused;
        updatePauseButton();
    });
    carousel.addEventListener('mouseenter', () => {
        hovering = true;
        schedule();
    });
    carousel.addEventListener('mouseleave', () => {
        hovering = false;
        schedule();
    });
    carousel.addEventListener('focusin', () => {
        focused = true;
        schedule();
    });
    carousel.addEventListener('focusout', event => {
        if (!carousel.contains(event.relatedTarget)) {
            focused = false;
            schedule();
        }
    });
    controls.addEventListener('keydown', event => {
        if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
            event.preventDefault();
            navigate(current + (event.key === 'ArrowRight' ? 1 : -1));
        }
    });
    document.addEventListener('visibilitychange', schedule);
    reducedMotion.addEventListener('change', event => {
        paused = event.matches;
        updatePauseButton();
    });
    controls.hidden = false;
    showSlide(0);
    updatePauseButton();
}
