function toggleMobileMenu() {
    const menu = document.getElementById('mobile-menu');
    const toggleBtn = document.getElementById('mobile-menu-toggle');
    if (!menu) return;

    const isHidden = menu.classList.toggle('hidden');
    if (toggleBtn) {
        toggleBtn.setAttribute('aria-expanded', String(!isHidden));
    }
    document.body.style.overflow = isHidden ? '' : 'hidden';
}

document.addEventListener('DOMContentLoaded', function () {
    // Mobile submenu accordion toggles
    document.querySelectorAll('[data-submenu-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const listItem = btn.closest('li');
            const submenu = listItem ? listItem.querySelector('ul') : null;
            if (!submenu) return;
            const isHidden = submenu.classList.toggle('hidden');
            btn.setAttribute('aria-expanded', String(!isHidden));
            const icon = btn.querySelector('i');
            if (icon) {
                icon.style.transform = isHidden ? '' : 'rotate(180deg)';
            }
        });
    });

    // Close mobile menu on Escape key
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            const menu = document.getElementById('mobile-menu');
            const toggleBtn = document.getElementById('mobile-menu-toggle');
            if (menu && !menu.classList.contains('hidden')) {
                menu.classList.add('hidden');
                if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'false');
                document.body.style.overflow = '';
            }
        }
    });

    // Move to Top floating button
    const moveToTopBtn = document.getElementById('moveToTopBtn');
    if (moveToTopBtn) {
        function updateMoveToTop() {
            const scrolled = window.scrollY > 250 || document.documentElement.scrollTop > 250;
            moveToTopBtn.style.display = scrolled ? 'flex' : 'none';
        }
        moveToTopBtn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
        window.addEventListener('scroll', updateMoveToTop, { passive: true });
        updateMoveToTop();
    }
});
