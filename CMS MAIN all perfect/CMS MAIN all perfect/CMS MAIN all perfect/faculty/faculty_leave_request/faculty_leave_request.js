'use strict';

/* ----------------------------------------------------------
   ELEMENTS
---------------------------------------------------------- */
const sidebar = document.getElementById('sidebar');
const menuBtn = document.getElementById('menuBtn');   // top button

/* ----------------------------------------------------------
   SIDEBAR FUNCTIONS
---------------------------------------------------------- */
function openSidebar() {
    if (!sidebar) return;
    sidebar.classList.add('open');
    document.body.classList.remove('sidebar-closed');
}

function closeSidebar() {
    if (!sidebar) return;
    sidebar.classList.remove('open');
    document.body.classList.add('sidebar-closed');
}

/* ----------------------------------------------------------
   EVENTS
---------------------------------------------------------- */

// Top button (main)
if (menuBtn) {
    menuBtn.addEventListener('click', function () {
        if (sidebar.classList.contains('open')) {
            closeSidebar();
        } else {
            openSidebar();
        }
    });
}

if (sidebar && menuBtn) {
    document.addEventListener('click', function (event) {
        const isInsideSidebar = sidebar.contains(event.target);
        const isMenuBtn = menuBtn.contains(event.target);
        const isMenuToggle = menuToggle ? menuToggle.contains(event.target) : false;

        if (!isInsideSidebar && !isMenuBtn && !isMenuToggle && window.innerWidth < 900) {
            closeSidebar();
        }
    });
}


/* ----------------------------------------------------------
   INIT
---------------------------------------------------------- */
(function init() {

    // Initialize display based on screen width
    if (window.innerWidth <= 900) {
        closeSidebar();
    } else {
        openSidebar();
    }

    console.log("Leave Request Sidebar Ready");

})();