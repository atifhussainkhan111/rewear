// Reveal homepage sections when they enter the viewport.
if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const sections = document.querySelectorAll('.home-page > .section, .home-page > .categories-strip');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.remove('reveal-pending');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.04 });
    sections.forEach((section) => {
        if (section.getBoundingClientRect().top > window.innerHeight) {
            section.classList.add('reveal-ready', 'reveal-pending');
            observer.observe(section);
        }
    });
}
