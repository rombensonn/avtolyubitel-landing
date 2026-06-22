(() => {
    const header = document.querySelector('[data-header]');
    const nav = document.querySelector('[data-nav]');
    const menuButton = document.querySelector('[data-menu-button]');
    const mobileCallBar = document.querySelector('.mobile-call-bar');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const setScrolled = () => {
        const isScrolled = window.scrollY > 8;
        if (header) {
            header.classList.toggle('is-scrolled', isScrolled);
        }
        if (mobileCallBar) {
            mobileCallBar.classList.toggle('is-visible', window.scrollY > 260);
        }
    };

    setScrolled();
    window.addEventListener('scroll', setScrolled, { passive: true });

    if (menuButton && nav) {
        const closeMenu = () => {
            nav.classList.remove('is-open');
            document.body.classList.remove('nav-open');
            menuButton.setAttribute('aria-expanded', 'false');
            menuButton.setAttribute('aria-label', 'Открыть меню');
        };

        menuButton.addEventListener('click', () => {
            const isOpen = nav.classList.toggle('is-open');
            document.body.classList.toggle('nav-open', isOpen);
            menuButton.setAttribute('aria-expanded', String(isOpen));
            menuButton.setAttribute('aria-label', isOpen ? 'Закрыть меню' : 'Открыть меню');
        });

        nav.addEventListener('click', (event) => {
            const link = event.target.closest('a');
            if (link) closeMenu();
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') closeMenu();
        });
    }

    document.addEventListener('click', (event) => {
        const link = event.target.closest('a[href^="#"]');
        if (!link) return;

        const target = document.querySelector(link.getAttribute('href'));
        if (!target) return;

        event.preventDefault();
        target.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
        history.pushState(null, '', link.getAttribute('href'));
    });
})();
