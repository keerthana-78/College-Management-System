/* =========================================================
   ATTENDANCE MODULE JAVASCRIPT (SYNCED WITH DASHBOARD)
========================================================= */

'use strict';

/* =========================================================
   GLOBAL STATE
========================================================= */
let currentClass = null;
let currentFaculty = null;
let currentEditStudentId = null;

/* =========================================================
   DOM ELEMENTS
========================================================= */
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('sidebarBackdrop');
const menuBtn = document.getElementById('menuBtn');

/* =========================================================
   SIDEBAR FUNCTIONS (SAME AS DASHBOARD)
========================================================= */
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

    if (overlay) {
        overlay.classList.remove('active');
    }
}

/* =========================================================
   SIDEBAR EVENTS
========================================================= */
if (menuBtn) {
    menuBtn.addEventListener('click', function () {
        const isClosed = document.body.classList.contains('sidebar-closed');
        isClosed ? openSidebar() : closeSidebar();
    });
}

window.addEventListener('resize', function () {
    if (window.innerWidth > 900) {
        document.body.classList.remove('sidebar-closed');
        if (overlay) overlay.classList.remove('active');
    } else {
        document.body.classList.add('sidebar-closed');
    }
});

/* Click outside → close (mobile) */
document.addEventListener('click', function (event) {
    if (!sidebar || !menuBtn) return;

    const isInsideSidebar = sidebar.contains(event.target);
    const isMenuBtn = menuBtn.contains(event.target);

    if (!isInsideSidebar && !isMenuBtn && window.innerWidth < 900) {
        closeSidebar();
    }
});

/* ESC key close */
document.addEventListener('keydown', function (e) {
    if (e.key === "Escape") closeSidebar();
});

/* =========================================================
   INITIALIZATION
========================================================= */
document.addEventListener("DOMContentLoaded", () => {

    if (window.innerWidth <= 900) {
        document.body.classList.add('sidebar-closed');
    } else {
        document.body.classList.remove('sidebar-closed');
    }

    if (typeof feather !== "undefined") {
        feather.replace();
    }

    if (typeof facultyData !== "undefined") {
        renderFacultyGrid();
    }

    console.log("Attendance module initialized");
});

/* =========================================================
   NAVIGATION
========================================================= */
function navigateTo(view) {
    document.querySelectorAll(".view-section").forEach(sec => sec.classList.remove("active"));

    if (view === "faculty") {
        document.getElementById("faculty-view")?.classList.add("active");
        document.getElementById("page-title").innerText = "Faculty Dashboard";
    } else if (view === "class") {
        document.getElementById("class-view")?.classList.add("active");
        document.getElementById("page-title").innerText = "Class Attendance";
    }
}

/* =========================================================
   RENDER FACULTY GRID
========================================================= */
function renderFacultyGrid() {
    const grid = document.getElementById("faculty-grid");
    if (!grid) return;

    grid.innerHTML = "";

    facultyData.forEach(faculty => {

        const initials = faculty.name
            .split(" ")
            .map(n => n[0]?.replace(/[^A-Za-z]/g, ""))
            .filter(Boolean)
            .join("")
            .substring(0, 2) || "F";

        const students = studentData[faculty.assignedClass] || [];

        const card = document.createElement("div");
        card.className = "faculty-card";

        card.innerHTML = `
            <div class="faculty-card-header">
                <div class="faculty-avatar">${initials}</div>
                <div class="faculty-info">
                    <h3>${faculty.name}</h3>
                    <span class="badge badge-dept">${faculty.department}</span>
                </div>
            </div>

            <div class="card-details">
                <div class="detail-row">
                    <span>Subject</span>
                    <span>${faculty.subject}</span>
                </div>
                <div class="detail-row">
                    <span>Class</span>
                    <span>${faculty.assignedClass}</span>
                </div>
                <div class="detail-row">
                    <span>Students</span>
                    <span>${students.length}</span>
                </div>
            </div>

            <button class="btn-primary" onclick="openClassView(${faculty.id})">
                Manage Attendance
            </button>
        `;

        grid.appendChild(card);
    });
}

/* =========================================================
   OPEN CLASS VIEW
========================================================= */
function openClassView(facultyId) {
    const faculty = facultyData.find(f => f.id === facultyId);
    if (!faculty) return;

    currentFaculty = faculty;
    currentClass = faculty.assignedClass;

    document.getElementById("class-title").innerText = `Class: ${faculty.assignedClass}`;
    document.getElementById("class-subtitle").innerText =
        `Subject: ${faculty.subject} | Faculty: ${faculty.name}`;

    renderStudentTable();
    navigateTo("class");
}

/* =========================================================
   RENDER STUDENT TABLE
========================================================= */
function renderStudentTable() {
    const tbody = document.getElementById("student-table-body");
    if (!tbody) return;

    tbody.innerHTML = "";

    const students = studentData[currentClass] || [];

    if (!students.length) {
        tbody.innerHTML = `<tr><td colspan="8">No students found</td></tr>`;
        return;
    }

    students.forEach(student => {

        const percentage = student.totalHours > 0
            ? ((student.attendedHours / student.totalHours) * 100).toFixed(1)
            : 0;

        // ✅ NEW: percentage color logic
        let percClass = "perc-good";
        if (percentage < 75) percClass = "perc-bad";
        else if (percentage < 85) percClass = "perc-warn";

        const row = document.createElement("tr");

        row.innerHTML = `
            <td>${student.regNo}</td>
            <td><strong>${student.name}</strong></td>
            <td>${currentClass}</td>
            <td>${currentFaculty.subject}</td>
            <td>${student.totalHours}</td>
            <td>${student.attendedHours}</td>
            <td><span class="percentage-badge ${percClass}">${percentage}%</span></td>
            <td>
                <button class="edit-btn" onclick="openEditModal(${student.id})">
                    ✏️ Edit
                </button>
            </td>
        `;

        tbody.appendChild(row);
    });
}

/* =========================================================
   MODAL
========================================================= */
function openEditModal(id) {
    const student = (studentData[currentClass] || []).find(s => s.id === id);
    if (!student) return;

    currentEditStudentId = id;

    document.getElementById("modal-student-info").innerText =
        `${student.name} (${student.regNo})`;

    document.getElementById("modal-total-hours").value = student.totalHours;
    document.getElementById("modal-attended-hours").value = student.attendedHours;

    document.getElementById("edit-modal").classList.add("active");
}

/* ✅ UPDATED */
function closeModal() {
    document.getElementById("edit-modal").classList.remove("active");
    currentEditStudentId = null;
}
function applyGlobalTotalHours() {
    const value = document.getElementById("global-total-hours").value;

    if (!value || value <= 0) {
        alert("Enter valid hours");
        return;
    }

    // 🔥 Get current class students
    const students = studentData[currentClass]; // VERY IMPORTANT

    if (!students) return;

    // ✅ Update data
    students.forEach(student => {
        student.totalHours = parseInt(value);
    });

    // ✅ Re-render table
    renderStudentTable();
}

/* =========================================================
   SAVE ATTENDANCE
========================================================= */
function saveAttendance() {
    const total = parseInt(document.getElementById("modal-total-hours").value);
    const attended = parseInt(document.getElementById("modal-attended-hours").value);

    // ✅ NEW VALIDATION
    if (isNaN(total) || isNaN(attended) || total <= 0 || attended < 0) {
        alert("Enter valid numbers");
        return;
    }

    if (attended > total) {
        alert("Attended cannot exceed total");
        return;
    }

    const student = (studentData[currentClass] || [])
        .find(s => s.id === currentEditStudentId);

    if (student) {
        student.totalHours = total;
        student.attendedHours = attended;
        renderStudentTable();
        closeModal();
    }
}