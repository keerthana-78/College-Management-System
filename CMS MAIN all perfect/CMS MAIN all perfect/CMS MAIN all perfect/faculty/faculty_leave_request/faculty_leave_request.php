<?php
session_start();

// 🔐 CHECK LOGIN
if (!isset($_SESSION['email'])) {
    header("Location: ../../authentication/faculty_login/faculty_login.php");
    exit();
}

$email = $_SESSION['email'];

// 🗄️ DB CONNECTION
$conn = new mysqli("localhost", "root", "", "studentdb", 3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 🔥 HANDLE FORM SUBMISSION
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $leaveType        = trim($_POST['leaveType'] ?? '');
    $fromDate         = trim($_POST['fromDate'] ?? '');
    $toDate           = trim($_POST['toDate'] ?? '');
    $classToday       = trim($_POST['classToday'] ?? '');
    $alternativeStaff = trim($_POST['alternativeStaff'] ?? '');
    $reason           = trim($_POST['reason'] ?? '');

    // ⚠️ VALIDATION
    if (!$leaveType || !$fromDate || !$toDate || !$reason) {
        die("Error: Required fields missing");
    }

    if ($toDate < $fromDate) {
        die("Error: To Date cannot be before From Date");
    }

    // 📅 CALCULATE DAYS
    $totalDays = (strtotime($toDate) - strtotime($fromDate)) / (60 * 60 * 24) + 1;

    $appliedDate = date("Y-m-d");

    // ✅ PREPARE INSERT
    $stmt = $conn->prepare("
        INSERT INTO staff_leave_requests
        (email, leave_type, from_date, to_date, total_days, class_today, alternative_staff, reason, applied_date)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    if (!$stmt) {
        die("Prepare Error: " . $conn->error);
    }

    // ✅ BIND
    $stmt->bind_param(
        "ssssissss",
        $email,
        $leaveType,
        $fromDate,
        $toDate,
        $totalDays,
        $classToday,
        $alternativeStaff,
        $reason,
        $appliedDate
    );

    // ✅ EXECUTE
    if (!$stmt->execute()) {
        die("SQL Error: " . $stmt->error);
    }

    // ✅ REDIRECT
    header("Location: faculty_leave_request.php?success=1");
    exit();
}

// 📄 FETCH LEAVE HISTORY
$stmt = $conn->prepare("
    SELECT * FROM staff_leave_requests 
    WHERE email = ? 
    ORDER BY id DESC
");
$stmt->bind_param("s", $email);
$stmt->execute();
$leaveResult = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Faculty Leave Request</title>

    <!-- Modern typography -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Feather Icons for premium minimalist SVGs -->
    <script src="https://unpkg.com/feather-icons"></script>
    <link rel="stylesheet" href="faculty_leave_request.css">

    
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
            <a href="../faculty_timetable/faculty_timetable.php" class="nav-link " id="nav-timetable">
                <i data-feather="calendar"></i>
                <span>Timetable</span>
            </a>
            <a href="../faculty_leave_request/faculty_leave_request.php" class="nav-link active" id="nav-leave">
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

            <!-- Sidebar Element (With overlay logic in CSS/JS) -->
    

    <div class="overlay" id="overlay"></div>

        <div class="main-content">
            <header class="top-bar" style="display:flex; justify-content:space-between; align-items:center; padding: 15px 20px; background: transparent; margin-bottom: 2rem;">
                
                <div class="header-left" style="display:flex; align-items:center;">
                    
                    <!-- ✅ FIXED BUTTON (no onclick) -->
                    <button 
                        class="menu-trigger" 
                        id="menuBtn" 
                        aria-label="Toggle sidebar"
                        style="background:#f1f4f9; border:none; width:44px; height:44px; border-radius:8px; display:flex; align-items:center; justify-content:center; cursor:pointer; color:#64748b; box-shadow:8px 8px 16px #d1d9e6, -8px -8px 16px #ffffff; transition:box-shadow 0.2s; margin-right: 15px;">
                        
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
                        <img src="https://ui-avatars.com/api/?name=<?= $avatar_name ?>&background=273b6b&color=fff" 
                            alt="Avatar" 
                            style="width:100%; height:100%; object-fit:cover;">
                    </div>
                </div>

    </header>
                            <!-- Sticky Top Header containing Hamburger Menu -->
        
        

        <div class="page_container">

            <div class="card">

                <h2>Faculty Leave Request</h2>
                <?php if (isset($_GET['success'])) { ?>
                    <script>
                        alert("Leave Request Submitted Successfully");
                    </script>
                <?php } ?>
                <form id="leaveForm" method="POST" action="">

                    <div class="form_grid">

                        <div class="form_group">
                            <label>Leave Type</label>
                            <select name="leaveType" required>
                                <option value="">Select Leave Type</option>
                                <option value="Casual Leave">Casual Leave</option>
                                <option value="Sick Leave">Sick Leave</option>
                                <option value="Emergency Leave">Emergency Leave</option>
                                <option value="On Duty">On Duty</option>
                            </select>
                        </div>

                        <div class="form_group">
                            <label>From Date</label>
                            <input type="date" name="fromDate" required>
                        </div>

                        <div class="form_group">
                            <label>To Date</label>
                            <input type="date" name="toDate" required>
                        </div>

                        <div class="form_group">
                            <label>Class Today</label>
                            <input type="text" name="classToday" placeholder="Enter classes handled today">
                        </div>

                        <div class="form_group">
                            <label>Alternative Staff</label>
                            <input type="text" name="alternativeStaff" placeholder="Enter substitute staff">
                        </div>

                    </div>

                    <div class="form_group full">
                        <label>Reason</label>
                        <textarea name="reason" rows="4" required></textarea>
                    </div>

                    <button class="submit_btn" type="submit">Submit Leave Request</button>

                </form>

          <div class="card">

            <h2>Leave History</h2>

            <table>
                <thead>
                    <tr>
                        <th>From Date</th>
                        <th>To Date</th>
                        <th>Leave Type</th>
                        <th>HOD Status</th>
                        <th>Principal Status</th>
                        <th>Final Status</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while($row = $leaveResult->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo date('d M Y', strtotime($row['from_date'])); ?></td>
                            <td><?php echo date('d M Y', strtotime($row['to_date'])); ?></td>
                            <td><?php echo $row['leave_type']; ?></td>

                            <td class="<?php echo strtolower($row['hod_status']); ?>">
                                <?php echo $row['hod_status']; ?>
                            </td>

                            <td class="<?php echo strtolower($row['principal_status']); ?>">
                                <?php echo $row['principal_status']; ?>
                            </td>

                            <td class="<?php echo strtolower($row['final_status']); ?>">
                                <?php echo $row['final_status']; ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

        </div>

    
    <script src="faculty_leave_request.js"></script>
    <script>feather.replace();</script>
</body>

</html>