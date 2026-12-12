<?php
session_start();

$conn = new mysqli("localhost", "root", "", "studentdb", 3307);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$email = $_SESSION['email'] ?? '';
$faculty_id = 0;
if ($email) {
    $fRes = $conn->query("SELECT id FROM faculty WHERE email='" . $conn->real_escape_string($email) . "' LIMIT 1");
    if ($fRes && $fRow = $fRes->fetch_assoc()) $faculty_id = (int)$fRow['id'];
}

/* ===============================
   1. FETCH ALLOCATED CLASSES ONLY
================================*/
$classes = [];
$sqlClasses = "SELECT c.class_id, c.year, c.department, c.section,
                      COALESCE(fca.subject_name,'Subject') AS subject_name
               FROM classes c
               INNER JOIN faculty_class_allocations fca
                 ON c.class_id = fca.class_id AND fca.faculty_id = $faculty_id";
$resClasses = $conn->query($sqlClasses);
if (!$resClasses) {
    // fallback if allocations table not ready
    $sqlClasses = "SELECT class_id, year, department, section FROM classes";
    $resClasses = $conn->query($sqlClasses);
}

if ($resClasses && $resClasses->num_rows > 0) {
    while ($row = $resClasses->fetch_assoc()) {
        $classes[] = $row;
    }
}

/* ===============================
   2. FETCH FACULTY
================================*/
$facultyList = [];
$sqlFaculty = "SELECT id, name, department FROM faculty";
$resFaculty = $conn->query($sqlFaculty);

if ($resFaculty && $resFaculty->num_rows > 0) {
    while ($fac = $resFaculty->fetch_assoc()) {
        $facultyList[] = $fac;
    }
}

/* ===============================
   3. PREPARE facultyData (CLASS-WISE ✅)
================================*/
$facultyData = [];

foreach ($classes as $index => $cls) {

    // Create proper class name
    $className = $cls['year'] . " Year " . 
                 $cls['department'] . "-" . 
                 $cls['section'];

    // Assign faculty safely (round-robin)
    if (!empty($facultyList)) {
        $facInfo = $facultyList[$index % count($facultyList)];
    } else {
        $facInfo = [
            'name' => 'Unknown',
            'department' => $cls['department']
        ];
    }

    $facultyData[] = [
        'id' => (int)$cls['class_id'],
        'name' => $facInfo['name'],
        'department' => $cls['department'],
        'subject' => $cls['subject_name'] ?? 'Subject',
        'assignedClass' => $className   // ✅ MUST MATCH studentData key
    ];
}

/* ===============================
   4. PREPARE studentData (CLASS-WISE ✅)
================================*/
$studentData = [];

foreach ($classes as $cls) {

    // SAME class name (IMPORTANT)
    $className = $cls['year'] . " Year " . 
                 $cls['department'] . "-" . 
                 $cls['section'];

    $studentData[$className] = [];

    $sqlStudents = "SELECT student_id, reg_no, 
                    CONCAT(first_name, ' ', last_name) AS name 
                    FROM students 
                    WHERE class_id = " . (int)$cls['class_id'];

    $resStudents = $conn->query($sqlStudents);

    if ($resStudents && $resStudents->num_rows > 0) {
        while ($stu = $resStudents->fetch_assoc()) {

            $studentData[$className][] = [
                'id' => (int)$stu['student_id'],
                'regNo' => $stu['reg_no'],
                'name' => $stu['name'],
                'totalHours' => 0,
                'attendedHours' => 0
            ];
        }
    }
}

/* ===============================
   5. PASS TO JS
================================*/
?>
<script>
    const facultyData = <?php echo json_encode($facultyData, JSON_UNESCAPED_UNICODE); ?>;
    const studentData = <?php echo json_encode($studentData, JSON_UNESCAPED_UNICODE); ?>;
</script>





<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Attendance Management System – PPG Institute of Technology</title>
    <meta name="description"
        content="Faculty Attendance Management System for PPG Institute of Technology. Manage faculty, subjects, classes, and student attendance percentages.">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <script src="https://unpkg.com/feather-icons"></script>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="../shared/sidebar.css">
</head>

<body>
    <!-- Sidebar Overlay (mobile) -->
    <div class="sidebar-overlay" id="sidebarBackdrop"></div>

    <!-- ===== SIDEBAR ===== -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo-container">
                <img src="PPG LOGO.png" alt="PPG Logo" class="sidebar-logo" onerror="this.src='../faculty_student_list/PPG LOGO.png'">
                <h2 class="brand-text">PPG Institute<br>of Technology</h2>
            </div>
            <!-- Mobile close button -->
            <button class="close-btn" id="closeSidebar" onclick="closeSidebar()">&times;</button>
        </div>

        <div class="divider"></div>

        <nav class="nav-section">
            <a href="../faculty_dashboard/faculty_dashboard.php" class="nav-link " id="nav-dashboard">
                <i data-feather="grid"></i>
                <span>Dashboard</span>
            </a>
            <a href="../faculty_student_list/faculty_student_list.php" class="nav-link " id="nav-students">
                <i data-feather="users"></i>
                <span>Student List</span>
            </a>
            <a href="../faculty_attendance/faculty_attendance.php" class="nav-link active" id="nav-attendance">
                <i data-feather="clipboard"></i>
                <span>Attendance Entry</span>
            </a>
            <a href="../faculty_mark/faculty_mark_entry.php" class="nav-link " id="nav-marks">
                <i data-feather="file-text"></i>
                <span>Internal Marks</span>
            </a>
            <a href="../faculty_timetable/faculty_timetable.php" class="nav-link " id="nav-timetable">
                <i data-feather="calendar"></i>
                <span>Timetable</span>
            </a>
            <a href="../faculty_leave_request/faculty_leave_request.php" class="nav-link " id="nav-leave">
                <i data-feather="mail"></i>
                <span>Leave Request</span>
            </a>
            <a href="../faculty_leave_approval/faculty_leave_approval.php" class="nav-link " id="nav-leave-approval">
                <i data-feather="check-square"></i>
                <span>Leave Approval</span>
            </a>
            <a href="../faculty_change_password/faculty_change_password.php" class="nav-link " id="nav-password">
                <i data-feather="lock"></i>
                <span>Change Password</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="divider-bottom"></div>
            <a href="../../authentication/student_login/student_login.html" class="nav-link logout-link">
                <i data-feather="log-out"></i>
                <span>Logout</span>
            </a>
        </div>
    </aside>
    <!-- END SIDEBAR -->

    <!-- Sidebar Overlay (mobile) -->
    <div class="app-container">

        <!-- ===== Sidebar ===== -->
        

        <!-- ===== Main Content ===== -->
        <main class="main-content">
        <header class="top-bar" style="display:flex; justify-content:space-between; align-items:center; padding:15px 20px; background:transparent; margin-bottom:2rem;">
            <div class="header-left" style="display:flex; align-items:center;">
                <button class="menu-trigger" id="menuBtn" aria-label="Toggle sidebar" style="background:#f1f4f9; border:none; width:44px; height:44px; border-radius:8px; display:flex; align-items:center; justify-content:center; cursor:pointer; color:#64748b; box-shadow:8px 8px 16px #d1d9e6,-8px -8px 16px #ffffff; transition:box-shadow 0.2s; margin-right:15px;">
                    <i data-feather="menu"></i>
                </button>
            </div>
            <div class="header-right" style="display:flex; align-items:center;">
                <div style="width:44px; height:44px; border-radius:50%; overflow:hidden; box-shadow:8px 8px 16px #d1d9e6,-8px -8px 16px #ffffff; border:3px solid #fff;">
                    <img src="https://ui-avatars.com/api/?name=Faculty&background=273b6b&color=fff" alt="Avatar" style="width:100%; height:100%; object-fit:cover;">
                </div>
            </div>
        </header>

            <!-- Top Header -->
            <header class="top-header">
                <div class="header-left">
                    <!-- Hamburger (mobile) -->
                    <h1 id="page-title">ATTENDANCE</h1>
                </div>
                <div class="user-profile">
                    <div class="avatar">F</div>
                    <span class="user-name">Faculty

                    </span>
                </div>
            </header>

            <!-- Content Body -->
            <div class="content-body">

                <!-- ── Faculty Dashboard View ── -->
                <section id="faculty-view" class="view-section active">
                    <div class="section-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
                        <h2>Class Register</h2>
                        <a href="master_attendance.php"
                           style="display:inline-flex;align-items:center;gap:8px;background:#273b6b;color:#fff;text-decoration:none;padding:10px 20px;border-radius:10px;font-weight:600;font-size:14px;box-shadow:0 4px 12px rgba(39,59,107,.25);">
                            <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><path d='M9 11l3 3L22 4'/><path d='M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11'/></svg>
                            Master Attendance Entry
                        </a>
                    </div>
                    <div class="faculty-grid" id="faculty-grid">
                        <!-- Rendered by JS -->
                    </div>
                </section>

                <!-- ── Class Attendance View ── -->
                <section id="class-view" class="view-section">
                    <div class="section-header with-back">
                        <button class="btn-back" onclick="navigateTo('faculty')">
                            <i data-feather="arrow-left"></i>
                            <span>Back</span>
                        </button>
                        <div>
                            <h2 id="class-title">Class Attendance</h2>
                            <p id="class-subtitle">Subject: - | Faculty: -</p>
                        </div>
                    </div>

                    <div class="attendance-controls">
                        <div class="control-group">
                            <label for="global-total-hours">Set Total Hours (for all students):</label>
                            <div class="control-inputs">
                                <input type="number" id="global-total-hours" placeholder="e.g. 40" min="1">
                                <button class="btn-primary" onclick="applyGlobalTotalHours()">Apply to All</button>
                            </div>
                        </div>
                    </div>

                    <!-- Responsive table wrapper -->
                    <div class="table-container">
                        <table class="attendance-table">
                            <thead>
                                <tr>
                                    <th>Reg. No.</th>
                                    <th>Student Name</th>
                                    <th>Class</th>
                                    <th>Subject</th>
                                    <th>Total Hrs</th>
                                    <th>Attended Hrs</th>
                                    <th>Percentage</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="student-table-body">
                                <!-- Rendered by JS -->
                            </tbody>
                        </table>
                    </div>
                </section>

            </div><!-- /content-body -->
        </main>
    </div><!-- /app-container -->

    <!-- ===== Edit Attendance Modal ===== -->
    <div id="edit-modal" class="modal" role="dialog" aria-modal="true" aria-labelledby="modal-heading">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modal-heading">Update Attendance</h3>
                <button class="close-btn" onclick="closeModal()" aria-label="Close modal">&times;</button>
            </div>
            <div class="modal-body">
                <p id="modal-student-info">Student: </p>
                <div class="form-group">
                    <label for="modal-total-hours">Total Hours</label>
                    <input type="number" id="modal-total-hours" min="1">
                </div>
                <div class="form-group">
                    <label for="modal-attended-hours">Attended Hours</label>
                    <input type="number" id="modal-attended-hours" min="0">
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-secondary" onclick="closeModal()">Cancel</button>
                <button class="btn-primary" onclick="saveAttendance()">Save Changes</button>
            </div>
        </div>
    </div>

    <!-- Include dynamic JS data from PHP -->
    <script src="script.js"></script>
    <script>feather.replace();</script>
</body>

</html>