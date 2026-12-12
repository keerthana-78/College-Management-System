<?php
session_start();

/* DATABASE CONNECTION */
$conn = new mysqli("localhost","root","","studentdb",3307);

if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}

/* SESSION CHECK */
if(!isset($_SESSION['regno'])){
    header("Location: ../../authentication/student_login.html");
    exit();
}

$regno = $_SESSION['regno'];

/* SQL QUERY */
$sql = "SELECT 
sd.*,
sa.attended,
sa.total,
sa.attendance_percent,
ac.cgpa,
ac.last_sem,
sf.fees_due,
sf.fees_percent,
fd.father_name,
fd.father_contact_no,
fd.father_email,
fd.father_occupation,
fd.father_income,
fd.father_is_alumni,
fd.mother_name,
fd.mother_contact_no,
fd.mother_email,
fd.mother_occupation,
fd.mother_income,
fd.mother_is_alumni,
fd.guardian_name,
fd.guardian_contact_no,
fd.guardian_email,
fd.guardian_occupation,
fd.guardian_income
FROM student_details sd
LEFT JOIN student_attendance sa ON sd.regno = sa.regno
LEFT JOIN student_academic ac ON sd.regno = ac.regno
LEFT JOIN student_fees_dues sf ON sd.regno = sf.regno
LEFT JOIN family_details fd ON sd.regno = fd.regno
WHERE sd.regno='$regno'";

$result = $conn->query($sql);

if(!$result){
    die("Query Error: " . $conn->error);
}

// Check if student exists
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    // Attendance
    $attended = $row['attended'];
    $total = $row['total'];
    $attendance_percent = $row['attendance_percent'];

    // Academic
    $cgpa = $row['cgpa'];
    $last_sem = $row['last_sem'];

    // Fees
    $fees_due = $row['fees_due'];
    $fees_percent = $row['fees_percent'];

    // Family Details
    $father_name = $row['father_name'];
    $father_contact_no = $row['father_contact_no'];
    $father_email = $row['father_email'];
    $father_occupation = $row['father_occupation'];
    $father_income = $row['father_income'];
    $father_is_alumni = $row['father_is_alumni'];

    $mother_name = $row['mother_name'];
    $mother_contact_no = $row['mother_contact_no'];
    $mother_email = $row['mother_email'];
    $mother_occupation = $row['mother_occupation'];
    $mother_income = $row['mother_income'];
    $mother_is_alumni = $row['mother_is_alumni'];

    $guardian_name = $row['guardian_name'];
    $guardian_contact_no = $row['guardian_contact_no'];
    $guardian_email = $row['guardian_email'];
    $guardian_occupation = $row['guardian_occupation'];
    $guardian_income = $row['guardian_income'];
} else {
    echo "No student record found!";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - PPG Institute of Technology</title>
    <!-- Use Outfit font for a premium modern look -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../theme.css">
    <link rel="stylesheet" href="student_dashboard.css">
</head>

<body>
    <div class="dashboard-container">
        <!-- Sidebar Navigation (Left Side) -->
        <aside class="sidebar clay-dark" id="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo-container">
                    <img src="PPG LOGO.png" alt="Logo" class="sidebar-logo">
                    <h2>PPG Institute<br>of Technology</h2>
                </div>
                <button class="close-btn" id="closeSidebar">&times;</button>
            </div>
            <nav class="sidebar-nav">
                <a href="../student_dashboard/student_dashboard.php" class="nav-link ">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="9"></rect>
                        <rect x="14" y="3" width="7" height="5"></rect>
                        <rect x="14" y="12" width="7" height="9"></rect>
                        <rect x="3" y="16" width="7" height="5"></rect>
                    </svg>
                    Dashboard
                </a>
                <a href="../student_attendence/student_attendence.php" class="nav-link">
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
                        <img src="https://ui-avatars.com/api/?name=<?php echo $row['firstname'].'+'.$row['lastname']; ?>&background=random&color=fff" alt="<?php echo $row['firstname'].' '.$row['lastname']; ?>">
                            alt="User Avatar">
                    </div>
                </div>
            </header>

            <h1 class="page-main-title">PPG Institute of Technology</h1>

            <!-- Top Widgets Section: Profile & Notifications -->
            <div class="top-widgets">
                <!-- Profile Card -->
                <section class="profile-card clay-light">
                    <div class="profile-card-content">
                        <!-- Avatar -->
                        <div class="avatar-ring-container">
                            <div class="clay-avatar-large">
                               <img src="https://ui-avatars.com/api/?name=<?php echo $row['firstname'].'+'.$row['lastname']; ?>&background=random&color=fff" alt="<?php echo $row['firstname'].' '.$row['lastname']; ?>">
                            </div>
                        </div>

                        <!-- Profile Details -->
                        <div class="profile-info-section">
                            <h2 class="profile-name"><?php echo $row['profile_name']; ?></h2>
                            <p class="profile-course"><?php echo $row['profile_course']; ?></p>

                            <div class="profile-contacts">
                                <div class="contact-line">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path
                                            d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z">
                                        </path>
                                        <polyline points="22,6 12,13 2,6"></polyline>
                                    </svg>
                                    <span><?php echo $row['email']; ?></span>
                                </div>
                                <div class="contact-line">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path
                                            d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
                                        </path>
                                    </svg>
                                    <span><?php echo $row['phone']; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="profile-personal-info">
                        <div class="data-grid compact">
                            <div class="data-item"><span class="label">First Name</span><span class="value"><?php echo $row['firstname']; ?></span>
                            </div>
                            <div class="data-item"><span class="label">Last Name</span><span class="value"><?php echo $row['lastname']; ?></span>
                            </div>
                            <div class="data-item"><span class="label">Gender</span><span class="value"><?php echo $row['gender']; ?></span>
                            </div>
                            <div class="data-item"><span class="label">Mother Tongue</span><span class="value"><?php echo $row['mother_tongue']; ?></span></div>
                            <div class="data-item"><span class="label">Nationality</span><span class="value"><?php echo $row['nationality']; ?></span></div>
                            <div class="data-item"><span class="label">Date of Birth</span><span class="value"><?php echo $row['dob']; ?></span></div>
                            <div class="data-item"><span class="label">Age</span><span class="value"><?php echo $row['age']; ?></span></div>
                            <div class="data-item"><span class="label">Student Status</span><span class="value"><?php echo $row['status']; ?></span></div>
                            <div class="data-item"><span class="label">Religion</span><span class="value"><?php echo $row['religion']; ?></span></div>
                            <div class="data-item"><span class="label">Community</span><span class="value"><?php echo $row['community']; ?></span></div>
                        </div>
                    </div>
                </section>
            </div>

            <!-- Statistics Row -->
            <div class="stats-row">
                <!-- CGPA -->
                <div class="stat-card clay-light">
                    <div class="stat-header">
                        <h3>CGPA</h3>
                        <div class="stat-value-container">
                            <span class="main-val"><?php echo $row['cgpa']; ?></span>
                        </div>
                    </div>
                    <div class="stat-large"><?php echo $row['cgpa']; ?> <span class="stat-small">/ 10</span></div>
                    <div class="progress-bar-container">
                        <div class="progress-bar cgpa-bar" style="width: <?php echo $row['cgpa'] * 10; ?>%;"></div>
                    </div>
                    <div class="stat-footer green-text">
                        <span>↑ Last Sem</span> <strong><?php echo $row['last_sem']; ?></strong>
                    </div>
                </div>

                <!-- Attendance -->
                <div class="stat-card clay-light">
                    <div class="stat-header">
                        <h3>Attendance</h3>
                    </div>
                    <div class="stat-large"><?php echo $row['attended']; ?>/<?php echo $row['total']; ?><span class="stat-small">hours</span></div>
                    <div class="progress-bar-container">
                        <div class="progress-bar attendance-bar" style="width: <?php echo $attendance_percent; ?>%;"></div>
                    </div>
                    <div class="stat-footer green-text">
                        <span>↑ This Week</span> <strong><?php echo round($attendance_percent); ?>%</strong>
                    </div>
                </div>

                <!-- Fees Dues -->
                <div class="stat-card clay-light fees-card">
                    <div class="fees-info">
                        <h3>Fees Dues</h3>
                        <div class="stat-large">Rs. <?php echo number_format($row['fees_due']); ?></div>
                        <button class="pay-btn clay-inner primary-bg">Pay Now</button>
                    </div>
                    <div class="circular-progress-container">
                        <svg class="circular-chart" viewBox="0 0 36 36">
                            <path class="circle-bg"
                                d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            <path class="circle" stroke-dasharray="60, 100"
                                d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                        </svg>
                        <div class="percentage"><?php echo round($fees_percent); ?>%</div>
                    </div>
                </div>
            </div>

            <!-- Navigation Tabs -->
            <nav class="tabs-nav">
                <button class="tab-btn active" data-tab="personal">Personal</button>
                <button class="tab-btn" data-tab="academic">Academic</button>
                <button class="tab-btn" data-tab="research">Research</button>
                <button class="tab-btn" data-tab="skills">Skills</button>
                <button class="tab-btn" data-tab="activities">Activities & Achievement</button>
                <button class="tab-btn" data-tab="placement">Placement & Higher Education</button>
            </nav>

            <!-- Tab Contents -->
            <div class="tab-content active" id="personal">
                <div class="info-card clay-light">
                    <h3 class="section-title">Family Information</h3>
                    <div class="cards-grid">
                        <div class="inner-card clay-inner">
                            <h4 class="card-title">FATHER</h4>
                            <div class="card-data-list">
                                <div class="card-list-item"><span class="label">Name:</span><span class="value"><?php echo $row['father_name']; ?></span></div>
                                <div class="card-list-item"><span class="label">Contact No:</span><span class="value"><?php echo $row['father_contact_no']; ?></span></div>
                                <div class="card-list-item"><span class="label">Email:</span><span class="value"><?php echo $row['father_email']; ?></span></div>
                                <div class="card-list-item"><span class="label">Occupation:</span><span class="value"><?php echo $row['father_occupation']; ?></span></div>
                                <div class="card-list-item"><span class="label">Income:</span><span class="value"><?php echo $row['father_income']; ?></span></div>
                                <div class="card-list-item"><span class="label">Is alumni?:</span><span class="value"><?php echo $row['father_is_alumni']; ?></span></div>
                            </div>
                        </div>
                        <div class="inner-card clay-inner">
                            <h4 class="card-title">MOTHER</h4>
                            <div class="card-data-list">
                                <div class="card-list-item"><span class="label">Name:</span><span class="value"><?php echo $row['mother_name']; ?></span></div>
                                <div class="card-list-item"><span class="label">Contact No:</span><span class="value"><?php echo $row['mother_contact_no']; ?></span></div>
                                <div class="card-list-item"><span class="label">Email:</span><span class="value"><?php echo $row['mother_email']; ?></span></div>
                                <div class="card-list-item"><span class="label">Occupation:</span><span class="value"><?php echo $row['mother_occupation']; ?></span></div>
                                <div class="card-list-item"><span class="label">Income:</span><span class="value"><?php echo $row['mother_income']; ?></span></div>
                                <div class="card-list-item"><span class="label">Is alumni?:</span><span class="value"><?php echo $row['mother_is_alumni']; ?></span></div>
                            </div>
                        </div>
                        <div class="inner-card clay-inner">
                            <h4 class="card-title">GUARDIAN</h4>
                            <div class="card-data-list">
                                <div class="card-list-item"><span class="label">Name:</span><span class="value"><?php echo $row['guardian_name']; ?></span>
                                </div>
                                <div class="card-list-item"><span class="label">Contact No:</span><span class="value"><?php echo $row['guardian_contact_no']; ?></span></div>
                                <div class="card-list-item"><span class="label">Email:</span><span class="value"><?php echo $row['guardian_email']; ?></span></div>
                                <div class="card-list-item"><span class="label">Occupation:</span><span class="value"><?php echo $row['guardian_occupation']; ?></span></div>
                                <div class="card-list-item"><span class="label">Income:</span><span class="value"><?php echo $row['guardian_income']; ?></span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Other Tabs -->
            <div class="tab-content" id="academic">
                <div class="info-card clay-light">
                    <p>Academic Details</p>
                </div>
            </div>
            <div class="tab-content" id="research">
                <div class="info-card clay-light">
                    <p>Research Details</p>
                </div>
            </div>
            <div class="tab-content" id="skills">
                <div class="info-card clay-light">
                    <p>Skills Details</p>
                </div>
            </div>
            <div class="tab-content" id="activities">
                <div class="info-card clay-light">
                    <p>Activities</p>
                </div>
            </div>
            <div class="tab-content" id="placement">
                <div class="info-card clay-light">
                    <p>Placement Defaults</p>
                </div>
            </div>
        </main>
    </div>

    <script src="student_dashboard.js"></script>
</body>

</html>