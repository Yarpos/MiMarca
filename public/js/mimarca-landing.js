document.addEventListener('DOMContentLoaded', () => {
    const menuToggle = document.querySelector('.menu-toggle');
    const navUl = document.querySelector('nav ul');
    const header = document.querySelector('header');

    if (menuToggle && navUl) {
        menuToggle.addEventListener('click', () => {
            menuToggle.classList.toggle('active');
            navUl.classList.toggle('active');
            document.body.style.overflow = navUl.classList.contains('active') ? 'hidden' : 'auto';
        });
        navUl.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
            menuToggle.classList.remove('active');
            navUl.classList.remove('active');
            document.body.style.overflow = 'auto';
        }));
    }

    if (header) {
        const updateHeader = () => header.classList.toggle('scrolled', window.scrollY > 50);
        updateHeader();
        window.addEventListener('scroll', updateHeader, { passive: true });
    }

    const animated = document.querySelectorAll('.fade-up, .card');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        animated.forEach(el => observer.observe(el));
    } else {
        animated.forEach(el => el.classList.add('visible'));
    }
});
