// script for sidebar 
(function () {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('mainContent');
    const overlay = document.getElementById('overlay');
    const masterCollapseEl = document.getElementById('masterCollapse');
    const masterCaret = document.getElementById('masterCaret');

    // open/close function
    function setSidebarOpen(open) {
        sidebar.classList.toggle('open', open);
        overlay.classList.toggle('active', open);

        if (window.innerWidth >= 992) {
            // desktop: push content, keep normal scroll
            mainContent.classList.toggle('shifted', open);
            document.body.style.overflow = "";
        } else {
            // mobile: no push, disable background scroll
            mainContent.classList.remove('shifted');
            document.body.style.overflow = open ? "hidden" : "";
        }

        // update aria-expanded
        sidebarToggle.setAttribute('aria-expanded', String(!!open));
    }

    // toggle on button click
    sidebarToggle.addEventListener('click', (e) => {
        e.preventDefault();
        const isOpen = sidebar.classList.contains('open');
        setSidebarOpen(!isOpen);
    });

    // click overlay to close
    overlay.addEventListener('click', () => setSidebarOpen(false));

    // close sidebar when Escape pressed
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && sidebar.classList.contains('open')) {
            setSidebarOpen(false);
        }
    });

    // keep behavior correct when resizing window
    window.addEventListener('resize', () => {
        if (window.innerWidth < 992) {
            mainContent.classList.remove('shifted');
        } else {
            if (sidebar.classList.contains('open')) mainContent.classList.add('shifted');
            document.body.style.overflow = ""; // reset scroll on resize to desktop
        }
    });

    // rotate caret when master collapse opens/closes
    if (masterCollapseEl && masterCaret) {
        masterCollapseEl.addEventListener('show.bs.collapse', () => masterCaret.classList.add('rotate-180'));
        masterCollapseEl.addEventListener('hide.bs.collapse', () => masterCaret.classList.remove('rotate-180'));
    }

    // mark the active link according to current pathname (basic)
    document.querySelectorAll('.sidebar-links[href]').forEach(a => {
        try {
            const href = a.getAttribute('href');
            if (href && (href === location.pathname || (href !== '/' && location.pathname.startsWith(href)))) {
                a.classList.add('active');
            }
        } catch (err) { /* ignore */ }
    });

    // Optional: close sidebar automatically when a link is clicked on small screens
    document.querySelectorAll('.sidebar-links[href]').forEach(a => {
        a.addEventListener('click', () => {
            if (window.innerWidth < 992) setSidebarOpen(false);
        });
    });

    // If you want the sidebar to be open by default on desktop, uncomment:
    // if (window.innerWidth >= 992) setSidebarOpen(true);
})();
