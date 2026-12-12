<?php
session_start();

// REDIRECT IF SESSION NOT SET
if (!isset($_SESSION['email'])) {
    header("Location:../authentication/faculty_login/login.php");
    exit();
}

// DB CONNECTION
$conn = new mysqli("localhost", "root", "", "studentdb", 3307);

// CHECK CONNECTION
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// GET EMAIL
$email = $_SESSION['email'];


// ================== FACULTY DETAILS ==================
$stmt = $conn->prepare("SELECT * FROM faculty WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $faculty = $result->fetch_assoc();
} else {
    // SESSION EXISTS BUT NO DATA → DESTROY SESSION
    session_destroy();
    header("Location:../authentication/faculty_login/login.php");
    exit();
}


// ================== OTHER TABLES ==================

// function to avoid repetition
function fetchData($conn, $table, $email) {
    $stmt = $conn->prepare("SELECT * FROM $table WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    return $stmt->get_result();
}

$certifications = fetchData($conn, "certifications", $email);
$achievements   = fetchData($conn, "achievements", $email);
$skills         = fetchData($conn, "skills", $email);
$papers         = fetchData($conn, "papers", $email);
$project_guides = fetchData($conn, "project_guides", $email);
$patents        = fetchData($conn, "patents", $email);
$book_chapters  = fetchData($conn, "book_chapters", $email);
$nptel          = fetchData($conn, "nptel", $email);
$memberships    = fetchData($conn, "memberships", $email);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Dashboard - PPG Institute of Technology</title>
    <!-- Outfit font (same as student dashboard) -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Feather Icons for premium minimalist SVGs -->
    <script src="https://unpkg.com/feather-icons"></script>
    <!-- Faculty Dashboard CSS -->
    <link rel="stylesheet" href="faculty_dashboard.css">
    
    <link rel="stylesheet" href="../shared/sidebar.css">
</head>

<body>
    <!-- Sidebar Overlay (mobile) -->
    <div class="sidebar-overlay" id="sidebarBackdrop"></div>

    <!-- ===== SIDEBAR ===== -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo-container">
                <img src="../faculty_student_list/PPG LOGO.png" alt="PPG Logo" class="sidebar-logo" onerror="this.src='../faculty_student_list/PPG LOGO.png'">
                <h2 class="brand-text">PPG Institute<br>of Technology</h2>
            </div>
            <!-- Mobile close button -->
            <button class="close-btn" id="closeSidebar" onclick="closeSidebar()">&times;</button>
        </div>

        <div class="divider"></div>

        <nav class="nav-section">
            <a href="../faculty_dashboard/faculty_dashboard.php" class="nav-link active" id="nav-dashboard">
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

    <!-- ============================================================
     DASHBOARD WRAPPER: Sidebar + Main Content
============================================================ -->
    <div class="dashboard-container">

        <!-- =====================================================
         SIDEBAR NAVIGATION
    ===================================================== -->
            
        <!-- END SIDEBAR -->

        <!-- =====================================================
         MAIN CONTENT AREA
    ===================================================== -->
        <main class="main-content">
        <header class="top-bar" style="display:flex; justify-content:space-between; align-items:center; padding: 15px 20px; background: transparent; margin-bottom: 2rem;">
            <div class="header-left" style="display:flex; align-items:center;">
                <button class="menu-trigger" id="menuBtn" aria-label="Toggle sidebar" style="background:#f1f4f9; border:none; width:44px; height:44px; border-radius:8px; display:flex; align-items:center; justify-content:center; cursor:pointer; color:#64748b; box-shadow:8px 8px 16px #d1d9e6, -8px -8px 16px #ffffff; transition:box-shadow 0.2s; margin-right: 15px;">
                    <i data-feather="menu"></i>
                </button>
            </div>
            <div class="header-right" style="display:flex; align-items:center;">
                <?php
                if (!isset($local_user_name)) {
                    $local_user_name = $_SESSION['name'] ?? "Faculty";
                    $clean_name = preg_replace('/^Dr\.?\s*/i', '', $local_user_name);
                    $avatar_name = str_replace(' ', '+', $clean_name);
                }
                ?>
                <div class="clay-avatar-small" style="width:44px; height:44px; border-radius:50%; overflow:hidden; box-shadow:8px 8px 16px #d1d9e6, -8px -8px 16px #ffffff; border:3px solid #fff;">
                    <img src="https://ui-avatars.com/api/?name=<?= $avatar_name ?>&background=273b6b&color=fff" alt="Avatar" style="width:100%; height:100%; object-fit:cover;">
                </div>
            </div>
        </header>
                    

            <!-- TOP BAR: Hamburger + Notifications + Avatar -->
            
            <!-- END TOP BAR -->

            <!-- Page Title -->
            <h1 class="page-main-title">Faculty Dashboard</h1>
            <p class="page-subtitle">PPG Institute of Technology</p>

            <!-- =================================================
             PROFILE CARD: Avatar + Name + Quick Info Grid
        ================================================= -->
            <section class="profile-card clay-light">
                <div class="profile-card-content">
                    <!-- Avatar -->
                    <div class="avatar-ring-container">
                        <div class="clay-avatar-large">
                            <?php
                            // Remove "Dr." from name
                            $clean_name = preg_replace('/^Dr\.?\s*/i', '', $faculty['name']);

                            // Convert spaces to +
                            $avatar_name = str_replace(' ', '+', $clean_name);
                            ?>

                            <img src="https://ui-avatars.com/api/?name=<?php echo $avatar_name; ?>&background=273b6b&color=fff"
                                    alt="Faculty Avatar">
                        </div>
                    </div>
                    <!-- Name + Dept + Contacts -->
                        <div class="profile-info-section">
                            <h2 class="profile-name"><?php echo $faculty['name']; ?></h2>

                            <p class="profile-course">
                                <?php echo $faculty['designation']; ?> &mdash; <?php echo $faculty['department']; ?>
                            </p>

                            <div class="profile-contacts">

                                <!-- Email -->
                                <div class="contact-line">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                        <polyline points="22,6 12,13 2,6"></polyline>
                                    </svg>
                                    <span><?php echo $faculty['email']; ?></span>
                                </div>

                                <!-- Phone -->
                                <div class="contact-line">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.11 11a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                                    </svg>
                                    <span><?php echo $faculty['phone']; ?></span>
                                </div>

                                <!-- Department -->
                                <div class="contact-line">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                                    </svg>
                                    <span><?php echo $faculty['department']; ?></span>
                                </div>

                            </div>
                        </div>

                        <!-- Quick Info -->
                        <div class="profile-personal-info">
                            <div class="data-grid compact">

                                <!-- Emp ID -->
                                <div class="data-item">
                                    <span class="label">Emp ID</span>
                                    <span class="value"><?php echo $faculty['emp_id']; ?></span>
                                </div>

                                <!-- Blood Group -->
                                <div class="data-item">
                                    <span class="label">Blood Group</span>
                                    <span class="value"><?php echo $faculty['blood_group']; ?></span>
                                </div>

                                <!-- Designation -->
                                <div class="data-item">
                                    <span class="label">Designation</span>
                                    <span class="value"><?php echo $faculty['designation']; ?></span>
                                </div>

                                <!-- Experience -->
                                <div class="data-item">
                                    <span class="label">Experience</span>
                                    <span class="value">
                                        <?php echo $faculty['experience']; ?> Years
                                    </span>
                                </div>

                                <!-- Status -->
                                <div class="data-item">
                                    <span class="label">Status</span>
                                    <span class="value">Active</span>
                                </div>

                                <!-- Scholar ID -->
                                <div class="data-item">
                                    <span class="label">Scholar ID</span>
                                    <span class="value"><?php echo $faculty['scholar_id']; ?></span>
                                </div>

                            </div>
                        </div>
            </section>
            <!-- END PROFILE CARD -->

            <!-- =================================================
             STATS ROW: Quick number cards
        ================================================= -->
            <div class="stats-row">
                <!-- Experience -->
                <div class="stat-card clay-light">
                    <div class="stat-header">
                        <h3>Experience</h3>
                    </div>

                    <div class="stat-large">
                        <?php echo $faculty['experience']; ?> 
                        <span class="stat-small">Years</span>
                    </div>

                    <div class="progress-bar-container">
                        <?php 
                            // simple logic for progress (max 15 yrs = 100%)
                            $exp_percent = min(($faculty['experience'] / 15) * 100, 100);
                        ?>
                        <div class="progress-bar exp-bar" style="width: <?php echo $exp_percent; ?>%;"></div>
                    </div>

                    <div class="stat-footer green-text">
                        <span>&#8593; Joined</span> 
                        <strong><?php echo $faculty['joining_year']; ?></strong>
                    </div>
                </div>


                <!-- Papers Published -->
                <div class="stat-card clay-light">
                    <div class="stat-header">
                        <h3>Papers Published</h3>
                    </div>

                    <div class="stat-large">
                        <?php echo $faculty['papers']; ?> 
                        <span class="stat-small">papers</span>
                    </div>

                    <div class="progress-bar-container">
                        <?php 
                            $papers_percent = min(($faculty['papers'] / 25) * 100, 100);
                        ?>
                        <div class="progress-bar papers-bar" style="width: <?php echo $papers_percent; ?>%;"></div>
                    </div>

                    <div class="stat-footer green-text">
                        <span>&#8593; h-index</span> 
                        <strong><?php echo $faculty['h_index']; ?></strong>
                    </div>
                </div>


                <!-- Students Guided -->
                <div class="stat-card clay-light fees-card">
                    <div class="fees-info">
                        <h3>Students Guided</h3>

                        <div class="stat-large">
                            <?php echo $faculty['students_guided']; ?>
                        </div>

                        <p class="stat-footer green-text">UG &amp; PG Projects</p>
                    </div>

                    <div class="circular-progress-container">
                        <?php 
                            $students_percent = min(($faculty['students_guided'] / 60) * 100, 100);
                        ?>
                        <svg class="circular-chart" viewBox="0 0 36 36">
                            <path class="circle-bg"
                                d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            
                            <path class="circle"
                                stroke-dasharray="<?php echo $students_percent; ?>, 100"
                                d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                        </svg>

                        <div class="percentage">
                            <?php echo round($students_percent); ?>%
                        </div>
                    </div>
                </div>

            </div>
                        <!-- END STATS ROW -->

            <!-- =================================================
             PERSONAL / OFFICIAL TOGGLE
             Switches the info panel below
        ================================================= -->
            <div class="info-toggle-wrapper">
                <div class="toggle-container" id="infoToggleContainer" role="tablist"
                    aria-label="Info section selection">
                    <div class="toggle-slider" id="infoToggleSlider" aria-hidden="true"></div>
                    <!-- Personal button -->
                    <button type="button" class="toggle-btn active" id="personalBtn" role="tab" aria-selected="true"
                        aria-controls="personalSection" onclick="showInfoSection('personal')">Personal</button>
                    <!-- Official button -->
                    <button type="button" class="toggle-btn" id="officialBtn" role="tab" aria-selected="false"
                        aria-controls="officialSection" onclick="showInfoSection('official')">Official</button>
                </div>
            </div>

            <!-- =================================================
             PERSONAL INFORMATION SECTION (default visible)
        ================================================= -->
            <div id="personalSection" class="info-section active">
                <div class="info-card clay-light">
                    <h3 class="section-title">Personal Information</h3>

                    <div class="info-fields-grid">

                        <!-- Full Name -->
                        <div class="field-group">
                            <label class="field-label">Full Name</label>
                            <div class="field-value-box clay-inner">
                                <?php echo $faculty['name']; ?>
                            </div>
                        </div>

                        <!-- Qualification -->
                        <div class="field-group">
                            <label class="field-label">Qualification</label>
                            <div class="field-value-box clay-inner">
                                <?php echo $faculty['qualification']; ?>
                            </div>
                        </div>

                        <!-- Address -->
                        <div class="field-group full-width">
                            <label class="field-label">Address</label>
                            <div class="field-value-box clay-inner">
                                <?php echo $faculty['address']; ?>
                            </div>
                        </div>

                        <!-- Phone 1 -->
                        <div class="field-group">
                            <label class="field-label">Phone Number</label>
                            <div class="field-value-box clay-inner">
                                <?php echo $faculty['phone']; ?>
                            </div>
                        </div>

                        <!-- Phone 2 -->
                        <div class="field-group">
                            <label class="field-label">Phone Number 2</label>
                            <div class="field-value-box clay-inner">
                                <?php echo $faculty['phone2']; ?>
                            </div>
                        </div>

                        <!-- Blood Group -->
                        <div class="field-group">
                            <label class="field-label">Blood Group</label>
                            <div class="field-value-box clay-inner">
                                <?php echo $faculty['blood_group']; ?>
                            </div>
                        </div>

                        <!-- Google Scholar -->
                        <div class="field-group">
                            <label class="field-label">Google Scholar ID</label>
                            <div class="field-value-box clay-inner">
                                <?php echo $faculty['scholar_id']; ?>
                            </div>
                        </div>

                        <!-- Vedanta ID -->
                        <div class="field-group">
                            <label class="field-label">Vedanta ID</label>
                            <div class="field-value-box clay-inner">
                                <?php echo $faculty['vedanta_id']; ?>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <!-- =================================================
             OFFICIAL INFORMATION SECTION (hidden by default)
        ================================================= -->
            <div id="officialSection" class="info-section">
                <div class="info-card clay-light">
                    <h3 class="section-title">Official Information</h3>

                    <div class="info-fields-grid">

                        <!-- Employee ID -->
                        <div class="field-group">
                            <label class="field-label">Employee ID</label>
                            <div class="field-value-box clay-inner">
                                <?php echo $faculty['emp_id']; ?>
                            </div>
                        </div>

                        <!-- Specialization -->
                        <div class="field-group">
                            <label class="field-label">Specialization</label>
                            <div class="field-value-box clay-inner">
                                <?php echo $faculty['specialization']; ?>
                            </div>
                        </div>

                        <!-- Qualification From -->
                        <div class="field-group full-width">
                            <label class="field-label">Qualification From (Institution)</label>
                            <div class="field-value-box clay-inner">
                                <?php echo $faculty['qualification_from']; ?>
                            </div>
                        </div>

                        <!-- Designation -->
                        <div class="field-group">
                            <label class="field-label">Designation</label>
                            <div class="field-value-box clay-inner">
                                <?php echo $faculty['designation']; ?>
                            </div>
                        </div>

                        <!-- Department -->
                        <div class="field-group">
                            <label class="field-label">Department</label>
                            <div class="field-value-box clay-inner">
                                <?php echo $faculty['department']; ?>
                            </div>
                        </div>

                        <!-- Experience -->
                        <div class="field-group">
                            <label class="field-label">Years of Experience</label>
                            <div class="field-value-box clay-inner">
                                <?php echo $faculty['experience']; ?> Years 
                                (Joined: <?php echo $faculty['joining_year']; ?>)
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- =================================================
             TAB NAVIGATION: Academic | Activities
        ================================================= -->
            <nav class="tabs-nav" role="tablist">
                <button class="tab-btn active" data-tab="academic" role="tab" aria-selected="true">Academic &amp;
                    Professional</button>
                <button class="tab-btn" data-tab="activities" role="tab" aria-selected="false">Activities &amp;
                    Participation</button>
            </nav>

            <!-- =================================================
             ACADEMIC TAB CONTENT
        ================================================= -->
            <div class="tab-content active" id="academic">
                <div class="academic-cards-grid">

                    <!-- Certifications -->
                    <div class="academic-card clay-light">
                        <div class="academic-card-header">
                            <div class="academic-card-icon cert-icon"><i class='bx bxs-badge-check'></i></div>
                            <h4 class="academic-card-title">Certifications</h4>
                        </div>

                        <ul class="item-list">
                            <?php while($row = $certifications->fetch_assoc()) { ?>
                                <li class="item-list-entry clay-inner">
                                    <?php echo $row['title']; ?>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>

                    <!-- Achievements -->
                    <div class="academic-card clay-light">
                        <div class="academic-card-header">
                            <div class="academic-card-icon achieve-icon"><i class='bx bxs-star'></i></div>
                            <h4 class="academic-card-title">Achievements</h4>
                        </div>

                        <ul class="item-list">
                            <?php while($row = $achievements->fetch_assoc()) { ?>
                                <li class="item-list-entry clay-inner">
                                    <?php echo $row['title']; ?>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>

                    <!-- Skills -->
                    <div class="academic-card clay-light">
                        <div class="academic-card-header">
                            <div class="academic-card-icon skills-icon"><i class='bx bxs-brain'></i></div>
                            <h4 class="academic-card-title">Skills</h4>
                        </div>

                        <div class="skills-tags-wrapper">
                            <?php while($row = $skills->fetch_assoc()) { ?>
                                <span class="skill-tag">
                                    <?php echo $row['skill']; ?>
                                </span>
                            <?php } ?>
                        </div>
                    </div>

                    <!-- Papers Published -->
                    <div class="academic-card clay-light">
                        <div class="academic-card-header">
                            <div class="academic-card-icon papers-icon"><i class='bx bxs-file-doc'></i></div>
                            <h4 class="academic-card-title">Papers Published</h4>
                        </div>

                        <ul class="item-list">
                            <?php 
                            $count = 0;
                            while($row = $papers->fetch_assoc()) { 
                                if($count < 3) {
                            ?>
                                <li class="item-list-entry clay-inner">
                                    <?php echo $row['title']; ?>
                                </li>
                            <?php 
                                }
                                $count++;
                            } 
                            ?>

                            <?php if($count > 3) { ?>
                                <li class="item-list-entry clay-inner">
                                    <span class="count-badge">+<?php echo $count - 3; ?> more</span>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>

                    <!-- Project Guide -->
                    <div class="academic-card clay-light">
                        <div class="academic-card-header">
                            <div class="academic-card-icon guide-icon"><i class='bx bxs-group'></i></div>
                            <h4 class="academic-card-title">Project Guide</h4>
                        </div>

                        <ul class="item-list">
                            <?php while($row = $project_guides->fetch_assoc()) { ?>
                                <li class="item-list-entry clay-inner">
                                    <?php echo $row['title']; ?>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>
                    <!-- Patents -->
                    <div class="academic-card clay-light">
                        <div class="academic-card-header">
                            <div class="academic-card-icon patent-icon"><i class='bx bxs-shield'></i></div>
                            <h4 class="academic-card-title">Patents</h4>
                        </div>

                        <ul class="item-list">
                            <?php while($row = $patents->fetch_assoc()) { ?>
                                <li class="item-list-entry clay-inner">
                                    <?php echo $row['title']; ?>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>

                    <!-- Book Chapters -->
                    <div class="academic-card clay-light">
                        <div class="academic-card-header">
                            <div class="academic-card-icon book-icon"><i class='bx bxs-book'></i></div>
                            <h4 class="academic-card-title">Book Chapters</h4>
                        </div>

                        <ul class="item-list">
                            <?php while($row = $book_chapters->fetch_assoc()) { ?>
                                <li class="item-list-entry clay-inner">
                                    <?php echo $row['title']; ?>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>

                    <!-- NPTEL -->
                    <div class="academic-card clay-light">
                        <div class="academic-card-header">
                            <div class="academic-card-icon nptel-icon"><i class='bx bxs-graduation'></i></div>
                            <h4 class="academic-card-title">NPTEL</h4>
                        </div>

                        <ul class="item-list">
                            <?php while($row = $nptel->fetch_assoc()) { ?>
                                <li class="item-list-entry clay-inner">
                                    <?php echo $row['title']; ?>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>

                    <!-- Memberships -->
                    <div class="academic-card clay-light">
                        <div class="academic-card-header">
                            <div class="academic-card-icon member-icon"><i class='bx bxs-id-card'></i></div>
                            <h4 class="academic-card-title">Memberships</h4>
                        </div>

                        <ul class="item-list">
                            <?php while($row = $memberships->fetch_assoc()) { ?>
                                <li class="item-list-entry clay-inner">
                                    <?php echo $row['title']; ?>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>

                </div>
            </div>
            <!-- END ACADEMIC TAB -->

            <!-- =================================================
             ACTIVITIES TAB CONTENT
        ================================================= -->
            <div class="tab-content" id="activities">
                <div class="academic-cards-grid">

                    <!-- Conferences Attended -->
                    <div class="academic-card clay-light">
                        <div class="academic-card-header">
                            <div class="academic-card-icon conf-icon"><i class='bx bxs-microphone'></i></div>
                            <h4 class="academic-card-title">Conferences Attended</h4>
                        </div>
                        <ul class="item-list">
                            <li class="item-list-entry clay-inner">ICAIML 2023 — NIT Trichy (International)</li>
                            <li class="item-list-entry clay-inner">ICCCN 2022 — PSG Tech (National)</li>
                            <li class="item-list-entry clay-inner">IEEE ICCES 2021 — IIT Madras (International)</li>
                        </ul>
                    </div>

                    <!-- FDP Attended -->
                    <div class="academic-card clay-light">
                        <div class="academic-card-header">
                            <div class="academic-card-icon fdp-icon"><i class='bx bxs-desktop'></i></div>
                            <h4 class="academic-card-title">FDP Attended</h4>
                        </div>
                        <ul class="item-list">
                            <li class="item-list-entry clay-inner">FDP on AI Tools — AICTE (2023, 1 Week)</li>
                            <li class="item-list-entry clay-inner">Deep Learning FDP — IIT Bombay (2022, 2 Weeks)</li>
                            <li class="item-list-entry clay-inner">Research Methodology — NPTEL (2021)</li>
                        </ul>
                    </div>

                    <!-- Naan Mudhalvan -->
                    <div class="academic-card clay-light">
                        <div class="academic-card-header">
                            <div class="academic-card-icon nm-icon"><i class='bx bxs-layer'></i></div>
                            <h4 class="academic-card-title">Naan Mudhalvan</h4>
                        </div>
                        <ul class="item-list">
                            <li class="item-list-entry clay-inner">AI &amp; ML Mentor — Batch 2022 (60 Students)</li>
                            <li class="item-list-entry clay-inner">Full Stack Dev Trainer — Batch 2023</li>
                            <li class="item-list-entry clay-inner">Data Science Coordinator — 2023</li>
                        </ul>
                    </div>

                    <!-- Seminar / Guest Lectures -->
                    <div class="academic-card clay-light">
                        <div class="academic-card-header">
                            <div class="academic-card-icon seminar-icon"><i class='bx bxs-megaphone'></i></div>
                            <h4 class="academic-card-title">Seminar / Guest Lectures</h4>
                        </div>
                        <ul class="item-list">
                            <li class="item-list-entry clay-inner">Guest Lecture on AI Ethics — Karunya University
                                (2023)</li>
                            <li class="item-list-entry clay-inner">Seminar on Deep Learning — Amrita University (2022)
                            </li>
                            <li class="item-list-entry clay-inner">Keynote — TechFest 2021 — PPG IT</li>
                        </ul>
                    </div>

                    <!-- Hackathons -->
                    <div class="academic-card clay-light">
                        <div class="academic-card-header">
                            <div class="academic-card-icon hack-icon"><i class='bx bxs-zap'></i></div>
                            <h4 class="academic-card-title">Hackathons</h4>
                        </div>
                        <ul class="item-list">
                            <li class="item-list-entry clay-inner">Smart India Hackathon 2023 — Mentor (National
                                Finalist)</li>
                            <li class="item-list-entry clay-inner">Hackathon @ IIT Madras 2022 — Jury Panel</li>
                            <li class="item-list-entry clay-inner">PPG InnoHack 2023 — Organiser &amp; Judge</li>
                        </ul>
                    </div>

                </div>
            </div>
            <!-- END ACTIVITIES TAB -->

        </main>
        <!-- END MAIN CONTENT -->

    </div>
    <!-- END DASHBOARD CONTAINER -->

    <!-- Faculty Dashboard JavaScript -->
    <script src="faculty_dashboard.js"></script>

    <!-- Script to render Feather Icons SVGs on the fly -->
    <script>
        feather.replace();
    </script>
</body>

</html>