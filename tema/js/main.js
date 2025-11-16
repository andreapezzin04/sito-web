document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.querySelector('.menu-toggle');
    const siteNav = document.querySelector('.site-nav');
    const headerCta = document.querySelector('.header-cta');

    if (menuToggle) {
        menuToggle.addEventListener('click', function() {
            menuToggle.classList.toggle('active');
            siteNav.classList.toggle('active');
            if (headerCta) headerCta.classList.toggle('active');
        });

        // Chiudi menu al click su un link
        const navLinks = document.querySelectorAll('.site-nav a');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                menuToggle.classList.remove('active');
                siteNav.classList.remove('active');
                if (headerCta) headerCta.classList.remove('active');
            });
        });
    }
});
