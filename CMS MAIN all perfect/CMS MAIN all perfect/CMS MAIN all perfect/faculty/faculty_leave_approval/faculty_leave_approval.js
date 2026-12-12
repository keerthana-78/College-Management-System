'use strict';

// ================== ICONS ==================
if (typeof feather !== 'undefined') {
    feather.replace();
}

// ================== SIDEBAR ELEMENTS ==================
// HTML has id="sidebarBackdrop" as the sidebar overlay — use that one
const menuBtn  = document.getElementById('menuBtn');
const sidebar  = document.getElementById('sidebar');
const closeBtn = document.getElementById('closeSidebar');
const overlay  = document.getElementById('sidebarBackdrop');

// ================== SIDEBAR FUNCTIONS ==================
function openSidebar() {
    if (!sidebar) return;
    sidebar.classList.add('open');
    document.body.classList.remove('sidebar-closed');
    if (overlay && window.innerWidth <= 900) {
        overlay.classList.add('active');
    }
}

function closeSidebar() {
    if (!sidebar) return;
    sidebar.classList.remove('open');
    document.body.classList.add('sidebar-closed');
    if (overlay) overlay.classList.remove('active');
}

// ================== SIDEBAR TOGGLE ==================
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

if (closeBtn) {
    closeBtn.addEventListener('click', closeSidebar);
}

if (overlay) {
    overlay.addEventListener('click', closeSidebar);
}

document.addEventListener('click', function (event) {
    if (!sidebar || !menuBtn) return;
    if (!sidebar.contains(event.target) && !menuBtn.contains(event.target) && window.innerWidth < 900) {
        closeSidebar();
    }
});

window.addEventListener('resize', function () {
    if (window.innerWidth > 900) {
        document.body.classList.remove('sidebar-closed');
        if (overlay) overlay.classList.remove('active');
    } else {
        document.body.classList.add('sidebar-closed');
    }
});

// ================== INITIAL STATE ==================
if (window.innerWidth <= 900) {
    document.body.classList.add('sidebar-closed');
} else {
    document.body.classList.remove('sidebar-closed');
}


// ================== PROCESS LEAVE ==================
function processLeave(leaveId, action) {
    if (!confirm('Are you sure you want to ' + action + ' this leave request?')) return;

    fetch('faculty_leave_approval.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'leave_id=' + leaveId + '&action=' + action
    })
    .then(response => response.text())
    .then(data => {
        if (data.trim() === 'success') {
            const statusBadge      = document.getElementById('status-'  + leaveId);
            const actionContainer  = document.getElementById('actions-' + leaveId);

            if (statusBadge) {
                if (action === 'approve') {
                    statusBadge.innerText  = 'Approved';
                    statusBadge.className  = 'status-badge status-approved';
                } else {
                    statusBadge.innerText  = 'Rejected';
                    statusBadge.className  = 'status-badge status-rejected';
                }
            }

            if (actionContainer) {
                actionContainer.innerHTML = "<span style='color:#94a3b8; font-size:14px;'>Processed</span>";
            }
        } else {
            alert('Update failed: ' + data);
        }
    })
    .catch(error => {
        console.error(error);
        alert('Server error occurred');
    });
}
