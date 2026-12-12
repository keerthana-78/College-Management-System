/* ============================================================
   FACULTY DASHBOARD JAVASCRIPT (FIXED VERSION)
   ============================================================ */

'use strict';

/* ----------------------------------------------------------
   DOM ELEMENT REFERENCES
---------------------------------------------------------- */
const menuBtn = document.getElementById('menuBtn');
const closeSidebarBtn = document.getElementById('closeSidebar');
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('sidebarBackdrop');

const notificationBtn = document.getElementById('notificationBtn');
const notificationsDropdown = document.getElementById('notificationsDropdown');

const personalBtn = document.getElementById('personalBtn');
const officialBtn = document.getElementById('officialBtn');
const infoToggleSlider = document.getElementById('infoToggleSlider');
const personalSection = document.getElementById('personalSection');
const officialSection = document.getElementById('officialSection');

const tabButtons = document.querySelectorAll('.tab-btn');
const tabContents = document.querySelectorAll('.tab-content');


/* ----------------------------------------------------------
   SIDEBAR FUNCTIONS
---------------------------------------------------------- */
function openSidebar() {
    sidebar.classList.add('open');
    document.body.classList.remove('sidebar-closed');

    // ✅ Only show overlay on mobile
    if (overlay && window.innerWidth <= 900) {
        overlay.classList.add('active');
    }
}

function closeSidebar() {
    sidebar.classList.remove('open');
    document.body.classList.add('sidebar-closed');

    if (overlay) {
        overlay.classList.remove('active');
    }
}


/* ----------------------------------------------------------
   SIDEBAR EVENTS (FIXED)
---------------------------------------------------------- */

/* Proper toggle (NO conflict now) */
if (menuBtn) {
    menuBtn.addEventListener('click', function () {
        const isClosed = document.body.classList.contains('sidebar-closed');

        if (isClosed) {
            openSidebar();
        } else {
            closeSidebar();
        }
    });
}

/* Close button */
if (closeSidebarBtn) {
    closeSidebarBtn.addEventListener('click', closeSidebar);
}
window.addEventListener('resize', function () {
    if (window.innerWidth > 900) {
        document.body.classList.remove('sidebar-closed');
        if (overlay) overlay.classList.remove('active');
    } else {
        document.body.classList.add('sidebar-closed');
    }
});

/* Click outside → close (mobile only) */
if (sidebar && menuBtn) {
    document.addEventListener('click', function (event) {
        const isInsideSidebar = sidebar.contains(event.target);
        const isMenuBtn = menuBtn.contains(event.target);

        if (!isInsideSidebar && !isMenuBtn && window.innerWidth < 900) {
            closeSidebar();
        }
    });
}


/* ----------------------------------------------------------
   NOTIFICATIONS DROPDOWN
---------------------------------------------------------- */
if (notificationBtn && notificationsDropdown) {
    notificationBtn.addEventListener('click', function (event) {
        event.stopPropagation();
        notificationsDropdown.classList.toggle('show');
    });

    document.addEventListener('click', function (event) {
        const isInsideDropdown = notificationsDropdown.contains(event.target);
        const isBellBtn = notificationBtn.contains(event.target);

        if (!isInsideDropdown && !isBellBtn) {
            notificationsDropdown.classList.remove('show');
        }
    });
}


/* ----------------------------------------------------------
   PERSONAL / OFFICIAL TOGGLE
---------------------------------------------------------- */
function showInfoSection(section) {
    if (!personalSection || !officialSection) return;

    if (section === 'personal') {
        personalSection.classList.add('active');
        officialSection.classList.remove('active');

        personalBtn.classList.add('active');
        officialBtn.classList.remove('active');

        personalBtn.setAttribute('aria-selected', 'true');
        officialBtn.setAttribute('aria-selected', 'false');

        infoToggleSlider.classList.remove('slide-right');

    } else if (section === 'official') {
        officialSection.classList.add('active');
        personalSection.classList.remove('active');

        officialBtn.classList.add('active');
        personalBtn.classList.remove('active');

        officialBtn.setAttribute('aria-selected', 'true');
        personalBtn.setAttribute('aria-selected', 'false');

        infoToggleSlider.classList.add('slide-right');
    }
}

window.showInfoSection = showInfoSection;


/* ----------------------------------------------------------
   TAB SWITCHING
---------------------------------------------------------- */
function activateTab(clickedBtn) {
    const targetTab = clickedBtn.getAttribute('data-tab');

    tabButtons.forEach(btn => {
        btn.classList.remove('active');
        btn.setAttribute('aria-selected', 'false');
    });

    tabContents.forEach(content => {
        content.classList.remove('active');
    });

    clickedBtn.classList.add('active');
    clickedBtn.setAttribute('aria-selected', 'true');

    const targetContent = document.getElementById(targetTab);
    if (targetContent) {
        targetContent.classList.add('active');
    }
}

tabButtons.forEach(btn => {
    btn.addEventListener('click', function () {
        activateTab(btn);
    });
});


/* ----------------------------------------------------------
   INITIALISATION (FIXED)
---------------------------------------------------------- */
(function init() {

    // ✅ Fix: Only control body class (don’t call open/close here)
    if (window.innerWidth <= 900) {
        document.body.classList.add('sidebar-closed');   // mobile → closed
    } else {
        document.body.classList.remove('sidebar-closed'); // desktop → open
    }

    // Keep your existing logic
    showInfoSection('personal');

    const firstTab = document.querySelector('.tab-btn[data-tab="academic"]');
    if (firstTab) {
        activateTab(firstTab);
    }

    console.log('Faculty Dashboard initialised');
})();