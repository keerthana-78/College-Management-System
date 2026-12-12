/* ============================================================
   SHARED SIDEBAR JAVASCRIPT — PPG Institute of Technology
   Handles: sidebar open/close, hamburger toggle, overlay,
            mobile close button, outside-click dismissal.
   ============================================================ */

'use strict';

(function () {

    /* --------------------------------------------------------
       ELEMENT REFS (flexible — works across all modules)
    -------------------------------------------------------- */
    const sidebar = document.getElementById('sidebar');
    const menuBtn = document.getElementById('menuBtn')
        || document.getElementById('hamburger-btn')
        || document.getElementById('sidebarToggle');

    const closeBtn = document.getElementById('closeSidebar')
        || document.getElementById('closeSidebarBtn')
        || document.getElementById('sidebar-close-btn')
        || document.querySelector('.close-btn')
        || document.querySelector('.close-sidebar-btn')
        || document.querySelector('.sidebar-close-btn');

    const overlay = document.getElementById('sidebarBackdrop');

    if (!sidebar) return; // guard: no sidebar on this page

    /* --------------------------------------------------------
       OPEN / CLOSE HELPERS
    -------------------------------------------------------- */
    function openSidebar() {
        sidebar.classList.add('open');
        document.body.classList.remove('sidebar-closed');

        // ✅ Show overlay ONLY on mobile
        if (overlay && window.innerWidth <= 900) {
            overlay.classList.add('active');
        }
    }

    function closeSidebar() {
        sidebar.classList.remove('open');

        if (window.innerWidth <= 900) {
            document.body.classList.add('sidebar-closed');
        }

        if (overlay) {
            overlay.classList.remove('active');
        }
    }

    /* Expose globally (if needed) */
    window.openSidebar = openSidebar;
    window.closeSidebar = closeSidebar;

    /* --------------------------------------------------------
       HAMBURGER TOGGLE
    -------------------------------------------------------- */
    if (menuBtn) {
        menuBtn.addEventListener('click', function () {
            if (sidebar.classList.contains('open')) {
                closeSidebar();
            } else {
                openSidebar();
            }
        });
    }

    /* --------------------------------------------------------
       MOBILE CLOSE BUTTON (×)
    -------------------------------------------------------- */
    if (closeBtn) {
        closeBtn.addEventListener('click', closeSidebar);
    }

    /* --------------------------------------------------------
       OVERLAY CLICK → CLOSE
    -------------------------------------------------------- */
    if (overlay) {
        overlay.addEventListener('click', closeSidebar);
    }

    /* --------------------------------------------------------
       CLICK OUTSIDE → CLOSE (mobile only)
    -------------------------------------------------------- */
    document.addEventListener('click', function (e) {
        if (window.innerWidth > 900) return;

        const insideSidebar = sidebar.contains(e.target);
        const isMenuBtn = menuBtn && menuBtn.contains(e.target);

        if (!insideSidebar && !isMenuBtn) {
            closeSidebar();
        }
    });

    /* --------------------------------------------------------
       INITIALISATION (FIXED)
       👉 Always start CLOSED to avoid overlay bugs
    -------------------------------------------------------- */
    function init() {
        closeSidebar(); // ✅ key fix
    }

    // Run after DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    /* --------------------------------------------------------
       RESIZE HANDLING
    -------------------------------------------------------- */
    window.addEventListener('resize', function () {
        if (window.innerWidth > 900) {
            // Desktop: sidebar open, no overlay
            sidebar.classList.add('open');
            if (overlay) overlay.classList.remove('active');
        } else {
            // Mobile: sidebar closed
            closeSidebar();
        }
    });

})();