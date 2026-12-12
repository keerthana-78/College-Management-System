<?php
session_start();

// 🔐 CHECK LOGIN SESSION
if (!isset($_SESSION['email']) || empty($_SESSION['email'])) {
    header("Location: ../authentication/faculty_login/login.php");
    exit();
}

// 🗄️ DATABASE CONNECTION
$conn = new mysqli("localhost", "root", "", "studentdb", 3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// 📥 SESSION EMAIL
$email = $_SESSION['email'];

// 👤 DEFAULT DATA
$faculty = ["name" => "Faculty"];

// 📥 FETCH FACULTY DETAILS
$stmt = $conn->prepare("SELECT * FROM faculty WHERE email = ? LIMIT 1");
if ($stmt) {
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $faculty = $result->fetch_assoc();
    }
    $stmt->close();
}

// 📥 FETCH TIMETABLE DATA (FIXED + ORDERED)
$subjects = [];

$stmt2 = $conn->prepare("
    SELECT * FROM faculty_timetable 
    WHERE email = ?
    ORDER BY 
        FIELD(day, 'Monday','Tuesday','Wednesday','Thursday','Friday'),
        time_slot ASC
");

if ($stmt2) {
    $stmt2->bind_param("s", $email);
    $stmt2->execute();
    $result2 = $stmt2->get_result();

    while ($row = $result2->fetch_assoc()) {
        $subjects[] = $row;
    }
    $stmt2->close();
}

// ✅ CREATE LEGEND DATA (FIXED - YOU MISSED THIS BEFORE)
$legend_data = [];

foreach ($subjects as $sub) {
    $key = $sub['subject_name'] . $sub['class_name'];

    if (!isset($legend_data[$key])) {
        $legend_data[$key] = $sub;
    }
}

// CLEAN NAME
$clean_name = trim(preg_replace('/^dr\.?\s*/i', '', $faculty['name']));
$avatar_name = !empty($clean_name) ? urlencode($clean_name) : "Faculty";

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Timetable - PPG Institute of Technology</title>
    <!-- Use modern typography and SVG icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/feather-icons"></script>
    <link rel="stylesheet" href="faculty_timetable.css">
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
            <button class="close-btn" id="closeSidebar">&times;</button>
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
            <a href="../faculty_attendance/faculty_attendance.php" class="nav-link " id="nav-attendance">
                <i data-feather="clipboard"></i>
                <span>Attendance Entry</span>
            </a>
            <a href="../faculty_mark/faculty_mark_entry.php" class="nav-link " id="nav-marks">
                <i data-feather="file-text"></i>
                <span>Internal Marks</span>
            </a>
            <a href="../faculty_timetable/faculty_timetable.php" class="nav-link active" id="nav-timetable">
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
    <div class="dashboard-container">
        <!-- Sidebar Navigation (Left Side) -->
        

        <!-- Main Content Area -->
        <main class="main-content">
            <!-- Header (Simple Top Bar) -->
            <header class="top-bar">
                <div class="header-left">
                    <button class="menu-trigger clay-btn-icon" id="menuBtn">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="3" y1="12" x2="21" y2="12"></line>
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <line x1="3" y1="18" x2="21" y2="18"></line>
                        </svg>
                    </button>
                    <h2 class="breadcrumb">Faculty Time Table</h2>
                </div>
                <div class="header-right">
                    <button class="icon-btn" id="notificationBtn">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                        </svg>
                        <span class="bell-badge">2</span>
                    </button>
                    <div class="clay-avatar-small">
                        <img src="https://ui-avatars.com/api/?name=<?php echo $avatar_name; ?>&background=random&color=fff"
                            alt="User Avatar">
                    </div>
                </div>
            </header>

            <h1 class="page-main-title">
                Timetable: <?php echo $clean_name; ?>
            </h1>

            <!-- Quick Stats Section -->
            <div class="stats-row">
                <div class="stat-card clay-light">
                    <div class="stat-header">
                        <h3 id="stat1-title">Working Hours</h3>
                    </div>
                    <div class="stat-large" id="stat1-value">32 <span class="stat-small">hrs/week</span></div>
                    <div class="progress-bar-container">
                        <div class="progress-bar primary-bar" id="stat1-bar" style="width: 100%;"></div>
                    </div>
                    <div class="stat-footer green-text" id="stat1-footer">
                        <span>5 Days a week</span>
                    </div>
                </div>

                <div class="stat-card clay-light">
                    <div class="stat-header">
                        <h3 id="stat2-title">Faculty Count</h3>
                    </div>
                    <div class="stat-large" id="stat2-value">6 <span class="stat-small">Staff</span></div>
                    <div class="progress-bar-container">
                        <div class="progress-bar info-bar" id="stat2-bar" style="width: 100%;"></div>
                    </div>
                    <div class="stat-footer" id="stat2-footer">
                        <span>Total Assigned Faculty</span>
                    </div>
                </div>

                <div class="stat-card clay-light">
                    <div class="stat-header">
                        <h3 id="stat3-title">Total Subjects</h3>
                    </div>
                    <div class="stat-large" id="stat3-value">6 <span class="stat-small">Courses</span></div>
                    <div class="progress-bar-container">
                        <div class="progress-bar warning-bar" id="stat3-bar" style="width: 100%;"></div>
                    </div>
                    <div class="stat-footer" id="stat3-footer">
                        <span>Rooms 101-106</span>
                    </div>
                </div>
            </div>

            <div class="controls-section clay-light">
                <p style="color:var(--text-muted); font-size: 0.9rem; font-weight:500;">
                    <svg style="vertical-align: middle; margin-right:4px;" width="16" height="16" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M10 9l-3 3 3 3"></path>
                        <path d="M14 9l3 3-3 3"></path>
                    </svg>
                    Swipe table to see more ->
                </p>
                <button class="print-btn clay-inner primary-bg" id="print-btn" onclick="window.print()">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 6 2 18 2 18 9"></polyline>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                        <rect x="6" y="14" width="12" height="8"></rect>
                    </svg>
                    <span id="print-btn-text">Print Individual Schedule</span>
                </button>
            </div>

            <!-- Timetable Grid -->
            <div class="timetable-wrapper clay-light mt-4">
                <div class="table-responsive">
                    <table class="timetable">
                        <thead>
                            <tr>
                                <th>Day / Time</th>
                                <th>09:00 AM - 09:50 AM</th>
                                <th>09:50 AM - 10:40 AM</th>
                                <th class="break-col">10:40 AM - 10:55 AM</th>
                                <th>10:55 AM - 11:45 AM</th>
                                <th>11:45 AM - 12:35 PM</th>
                                <th class="break-col">12:35 PM - 01:20 PM</th>
                                <th>01:20 PM - 02:10 PM</th>
                                <th>02:10 PM - 03:00 PM</th>
                                <th class="break-col">03:00 PM - 03:15 PM</th>
                                <th>03:15 PM - 04:00 PM</th>
                                <th>04:00 PM - 04:40 PM</th>
                            </tr>
                        </thead>
                        <tbody id="timetable-body">
                            <!-- Populated by JS -->
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="legend-items">
                <?php if (!empty($legend_data)) { ?>
                    <?php foreach ($legend_data as $item) { ?>
                        <div class="legend-item">
                            <span class="color-box <?php echo $item['color_class']; ?>"></span>
                            <?php echo $item['subject_name']; ?>
                            (<?php echo $item['class_name']; ?>) - Room
                            <?php echo $item['room_no']; ?>
                        </div>
                    <?php } ?>
                <?php } else { ?>
                    <div class="legend-item">No subjects assigned</div>
                <?php } ?>
            </div>

        </main>
    </div>

    <!-- Notification system for user interactions -->
    <div id="toast-container" class="toast-container"></div>
    <script>
        const subjectData = <?php echo json_encode($subjects); ?>;
    </script>
    <script src="faculty_timetable.js"></script>

    <script>
        feather.replace();
    </script>
</body>

</html>