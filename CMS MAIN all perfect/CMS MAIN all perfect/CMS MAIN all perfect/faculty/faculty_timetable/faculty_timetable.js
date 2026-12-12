'use strict';

document.addEventListener('DOMContentLoaded', () => {

    // ================== ICONS ==================
    if (typeof feather !== 'undefined') {
        feather.replace();
    }

    // ================== SIDEBAR ELEMENTS ==================
    const sidebar  = document.getElementById('sidebar');
    const menuBtn  = document.getElementById('menuBtn');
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

    // ================== TIMETABLE LOGIC ==================
    const tbody = document.getElementById('timetable-body');

    const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];

    const timeSlots = [
        '09:00-09:50',
        '09:50-10:40',
        '10:40-10:55',
        '10:55-11:45',
        '11:45-12:35',
        '12:35-01:20',
        '01:20-02:10',
        '02:10-03:00',
        '03:00-03:15',
        '03:15-04:00',
        '04:00-04:40'
    ];

    const timetableMap = {};

    if (typeof subjectData !== 'undefined') {
        subjectData.forEach(item => {
            const key = item.day + '_' + item.time_slot;
            timetableMap[key] = item;
        });
    }

    function renderTimetable() {
        if (!tbody) return;
        tbody.innerHTML = '';

        days.forEach(day => {
            const tr = document.createElement('tr');
            const tdDay = document.createElement('td');
            tdDay.textContent = day;
            tr.appendChild(tdDay);

            timeSlots.forEach(slot => {
                const td = document.createElement('td');

                if (slot === '10:40-10:55' || slot === '03:00-03:15') {
                    td.className = 'break-cell';
                    td.innerHTML = '<span>BREAK</span>';
                } else if (slot === '12:35-01:20') {
                    td.className = 'break-cell';
                    td.innerHTML = '<span>LUNCH<br>BREAK</span>';
                } else {
                    const key  = day + '_' + slot;
                    const data = timetableMap[key];
                    if (data) {
                        td.innerHTML = `
                            <div class="class-card ${data.color_class}">
                                <div class="subject-name">${data.subject_name}</div>
                                <div class="room-no">Room ${data.room_no}</div>
                                <div class="faculty-name">${data.class_name}</div>
                            </div>`;
                    } else {
                        td.innerHTML = '<span style="opacity:0.5">Free</span>';
                    }
                }

                tr.appendChild(td);
            });

            tbody.appendChild(tr);
        });
    }

    renderTimetable();

});
