import './bootstrap';

const menuToggle = document.getElementById('mobile-menu-toggle');
const appLayout = document.querySelector('.app-layout');
const sidebarOverlay = document.getElementById('sidebar-overlay');
const sidebar = document.getElementById('app-sidebar');

if (menuToggle && appLayout && sidebarOverlay && sidebar) {
    const setMenuOpen = (isOpen) => {
        appLayout.classList.toggle('menu-open', isOpen);
        document.body.classList.toggle('menu-open', isOpen);
        menuToggle.setAttribute('aria-expanded', String(isOpen));
        menuToggle.setAttribute('aria-label', isOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi');

        if (isOpen) {
            sidebar.querySelector('.nav-item')?.focus();
        } else {
            menuToggle.focus();
        }
    };

    menuToggle.addEventListener('click', () => {
        setMenuOpen(menuToggle.getAttribute('aria-expanded') !== 'true');
    });

    sidebarOverlay.addEventListener('click', () => setMenuOpen(false));
    sidebar.querySelectorAll('.nav-item').forEach((link) => {
        link.addEventListener('click', () => setMenuOpen(false));
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && appLayout.classList.contains('menu-open')) {
            setMenuOpen(false);
        }
    });
}
