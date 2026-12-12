document.addEventListener('DOMContentLoaded', () => {

    // ==========================================
    // Tab Switching Logic
    // ==========================================
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            // Remove active class from all buttons and contents
            tabBtns.forEach(b => b.classList.remove('active'));
            tabContents.forEach(c => c.classList.remove('active'));

            // Add active class to clicked button
            btn.classList.add('active');

            // Show corresponding content based on data-tab attribute
            const targetId = btn.getAttribute('data-tab');
            const targetElement = document.getElementById(targetId);

            if (targetElement) {
                targetElement.classList.add('active');
            }
        });
    });

    // ==========================================
    // Sidebar Toggle Logic (Unified)
    // ==========================================
    const sidebar = document.getElementById('sidebar');
    const menuBtn = document.getElementById('menuBtn');
    const closeSidebar = document.getElementById('closeSidebar');

    // Auto-close sidebar on mobile/tablet load
    if (window.innerWidth <= 1024 && sidebar) {
        sidebar.classList.add('closed');
        document.body.classList.add('sidebar-closed');
    }

    if (menuBtn && sidebar) {
        menuBtn.addEventListener('click', () => {
            sidebar.classList.toggle('closed');
            document.body.classList.toggle('sidebar-closed');
        });
    }

    if (closeSidebar && sidebar) {
        closeSidebar.addEventListener('click', () => {
            sidebar.classList.add('closed');
            document.body.classList.add('sidebar-closed');
        });
    }

    // ==========================================
    // Sidebar Active State Toggle (UX enhancement)
    // ==========================================
    const navLinks = document.querySelectorAll('.nav-link');

    // Exclude the logout link from the active state logic
    const mainNavLinks = Array.from(navLinks).filter(link => !link.classList.contains('logout-link'));

    mainNavLinks.forEach(link => {
        link.addEventListener('click', function (e) {
            // Remove active class from all
            mainNavLinks.forEach(l => l.classList.remove('active'));
            // Add active to current
            this.classList.add('active');
        });
    });

    // ==========================================
    // Notification Dropdown Logic
    // ==========================================
    const notificationBtn = document.getElementById('notificationBtn');
    const notificationsDropdown = document.getElementById('notificationsDropdown');

    if (notificationBtn && notificationsDropdown) {
        // Toggle the dropdown when the button is clicked
        notificationBtn.addEventListener('click', (e) => {
            e.stopPropagation(); // Prevents the document click event from firing
            notificationsDropdown.classList.toggle('show');
        });

        // Close the dropdown when clicking outside of it
        document.addEventListener('click', (e) => {
            if (notificationsDropdown.classList.contains('show')) {
                // If click is outside the dropdown itself
                if (!notificationsDropdown.contains(e.target)) {
                    notificationsDropdown.classList.remove('show');
                }
            }
        });

        // Prevent dropdown from closing when clicking inside it
        notificationsDropdown.addEventListener('click', (e) => {
            e.stopPropagation();
        });
    }

});
