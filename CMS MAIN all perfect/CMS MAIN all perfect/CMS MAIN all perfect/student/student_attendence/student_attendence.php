<?php
session_start();

if(!isset($_SESSION['regno'])){
    header("Location: ../../authentication/student_login.html");
    exit();
}

$regno = $_SESSION['regno'];

// ✅ STEP 1: Create DB connection FIRST
$conn = new mysqli("localhost","root","","studentdb",3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ✅ STEP 2: Fetch student name
$nameQuery = "SELECT firstname, lastname FROM student_details WHERE regno='$regno'";
$nameResult = $conn->query($nameQuery);

$studentName = "Student";

if ($nameResult && $nameResult->num_rows > 0) {
    $rowName = $nameResult->fetch_assoc();
    $studentName = $rowName['firstname'] . " " . $rowName['lastname'];
}

// ✅ STEP 3: Fetch attendance data
$sql = "SELECT * FROM student_attendance WHERE regno='$regno' ORDER BY date DESC, hour ASC";
$result = $conn->query($sql);

$attendance = [];

if ($result) {
    while($row = $result->fetch_assoc()){
        $attendance[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Attendance - PPG Institute of Technology</title>
    <!-- Use Outfit font for a premium modern look -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../theme.css">
    <link rel="stylesheet" href="../student_dashboard/student_dashboard.css">
    <link rel="stylesheet" href="student_attendence.css">
</head>

<body>
    <div class="dashboard-container">
        <!-- Sidebar Navigation (Left Side) -->
        <aside class="sidebar clay-dark" id="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo-container">
                    <img src="../student_dashboard/PPG LOGO.png" alt="Logo" class="sidebar-logo">
                    <h2>PPG Institute<br>of Technology</h2>
                </div>
                <button class="close-btn" id="closeSidebar">&times;</button>
            </div>
            <nav class="sidebar-nav">
                <a href="../student_dashboard/student_dashboard.php" class="nav-link">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="9"></rect>
                        <rect x="14" y="3" width="7" height="5"></rect>
                        <rect x="14" y="12" width="7" height="9"></rect>
                        <rect x="3" y="16" width="7" height="5"></rect>
                    </svg>
                    Dashboard
                </a>
                <a href="../student_attendence/student_attendence.php" class="nav-link active">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                    Attendance
                </a>
                <a href="../student_timetable/student_timetable.php" class="nav-link">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                    Time Table
                </a>
                <a href="../student_fees/student_fees.php" class="nav-link">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                        <polyline points="10 9 9 9 8 9"></polyline>
                    </svg>
                    Fees
                </a>
                <a href="../student_result/student_result.php" class="nav-link">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <circle cx="12" cy="14" r="3"></circle>
                    </svg>
                    Result
                </a>
                <a href="../student_change_password/student_change_password.php" class="nav-link">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                    Change Password
                </a>
                <a href="../student_leave_request/student_leave_request.php" class="nav-link">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                        <polyline points="10 9 9 9 8 9"></polyline>
                    </svg>
                    Leave Request
                </a>
                <a href="../student_complaint/student_complaint.php" class="nav-link">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path
                            d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z">
                        </path>
                        <line x1="12" y1="9" x2="12" y2="13"></line>
                        <line x1="12" y1="17" x2="12.01" y2="17"></line>
                    </svg>
                    Complaint
                </a>
            </nav>
            <div class="sidebar-footer">
                <a href="../student_logout/student_logout.html" class="nav-link logout-link">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                    Logout
                </a>
            </div>
        </aside>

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
                </div>
                <div class="header-right">
                    <div class="notification-dropdown-container">
                        <button class="icon-btn" id="notificationBtn">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                                <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                            </svg>
                            <span class="bell-badge">3</span>
                        </button>

                        <!-- Notifications Dropdown -->
                        <div class="notifications-dropdown clay-light" id="notificationsDropdown">
                            <div class="notifications-header">
                                <h2>Notifications</h2>
                                <div class="notification-badge-container">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                                        <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                                    </svg>
                                    <span class="badge-count">3</span>
                                </div>
                            </div>

                            <div class="notifications-list">
                                <!-- Notification Item 1 -->
                                <div class="notification-item clay-inner">
                                    <div class="notification-icon primary-icon">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path
                                                d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z">
                                            </path>
                                            <polyline points="22,6 12,13 2,6"></polyline>
                                        </svg>
                                    </div>
                                    <div class="notification-content">
                                        <p>Exam schedule updated for Semester 4.</p>
                                        <span class="notification-time">2 days ago</span>
                                    </div>
                                </div>

                                <!-- Notification Item 2 -->
                                <div class="notification-item clay-inner">
                                    <div class="notification-icon success-icon">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <polygon points="11 19 2 12 11 5 11 19"></polygon>
                                            <polygon points="22 19 13 12 22 5 22 19"></polygon>
                                        </svg>
                                    </div>
                                    <div class="notification-content">
                                        <p>Attend seminar on Machine Learning this Friday at 11 AM.</p>
                                        <span class="notification-time">1 week ago</span>
                                    </div>
                                </div>

                                <!-- Notification Item 3 -->
                                <div class="notification-item clay-inner">
                                    <div class="notification-icon warning-icon">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <line x1="12" y1="1" x2="12" y2="23"></line>
                                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                                        </svg>
                                    </div>
                                    <div class="notification-content">
                                        <p>Fee reminder: Upcoming payment due for semester 4.</p>
                                        <span class="notification-time">2 weeks ago</span>
                                    </div>
                                </div>
                            </div>

                            <button class="view-all-btn clay-inner">View All</button>
                        </div>
                    </div>

                    <div class="clay-avatar-small">
                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($studentName); ?>&background=random&color=fff" alt="User Avatar">
                        alt="<?php echo $row['firstname'].' '.$row['lastname']; ?>">
                </div>
            </header>

            <h1 class="page-main-title" id="main-title"></h1>

            <div class="container container-wide">
                <header class="clay-header">
        <!-- ✅ Static heading -->
                    <h1>Student Attendance View</h1>

        <!-- ✅ Dynamic student name -->
                    <h2 id="student-title"></h2>

                    <div class="hierarchy-nav">
                         <div class="clay-select-wrapper">
                            <select id="year-select"></select>
                         </div>
                        <div class="clay-select-wrapper">
                            <select id="month-select"></select>
                        </div>
                    </div>
                </header>
            </div>
                <div class="clay-card">
                    <div class="summary-grid">
                        <div class="clay-stat-card">
                            <h3>Monthly Average</h3>
                            <div class="stat-value" id="avg-stat">--</div>
                        </div>
                        <div class="clay-stat-card">
                            <h3>Total Present</h3>
                            <div class="stat-value" id="present-stat">--</div>
                        </div>
                        <div class="clay-stat-card">
                            <h3>Total Absent</h3>
                            <div class="stat-value" id="absent-stat">--</div>
                        </div>
                    </div>

                    <div class="grid-container">
                        <table id="attendance-grid">
                            <thead id="grid-head">
                                <!-- Dates -->
                            </thead>
                            <tbody id="grid-body">
                                <!-- Hour rows -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Scripts -->
<script src="../student_dashboard/student_dashboard.js"></script>
<script src="student_attendence.js"></script>

<script>
    // ✅ Pass PHP attendance data to JS
    const attendance = <?php echo json_encode($attendance); ?>;

    // ✅ Pass student name
    const studentName = "<?php echo $studentName; ?>";
    document.getElementById('main-title').textContent = studentName + "'s Attendance";
    document.addEventListener('DOMContentLoaded', () => {

        // Set page title (Problem 2 fix also)
        const title = document.getElementById('main-title');
        if (title) {
            title.textContent = studentName + "'s Attendance";
        }

        // Initialize month/year
        if (typeof initHierarchy === "function") {
            initHierarchy(renderGrid);
        }

        // Render attendance from DB (NOT random)
        renderGrid();
    });
</script>
</body>

</html>