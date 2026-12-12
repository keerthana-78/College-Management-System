<?php
session_start();

// ✅ CHECK LOGIN
if (!isset($_SESSION['email'])) {
    header("Location: /authentication/student_login/faculty_login.html");
    exit();
}

// ✅ DB CONNECTION
$conn = new mysqli("localhost", "root", "", "studentdb", 3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ✅ SESSION DATA
$email = $_SESSION['email'];
$name  = $_SESSION['name'] ?? "Faculty";

// ✅ HANDLE PASSWORD CHANGE
$success = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $currentPassword = $_POST['currentPassword'];
    $newPassword     = $_POST['newPassword'];
    $confirmPassword = $_POST['confirmPassword'];

    // 🔴 CHECK PASSWORD MATCH
    if ($newPassword !== $confirmPassword) {
        echo "<script>alert('New Password and Confirm Password do not match');</script>";
    } else {

        // ✅ CHECK CURRENT PASSWORD FROM DB
        $stmt = $conn->prepare("SELECT password FROM faculty_login WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {

            $row = $result->fetch_assoc();

            // 🔴 VERIFY CURRENT PASSWORD
            if ($row['password'] === $currentPassword) {

                // ✅ UPDATE NEW PASSWORD
                $updateStmt = $conn->prepare("UPDATE faculty_login SET password = ? WHERE email = ?");
                $updateStmt->bind_param("ss", $newPassword, $email);

                if ($updateStmt->execute()) {
                    $success = true;
                } else {
                    echo "<script>alert('Error updating password');</script>";
                }

            } else {
                echo "<script>alert('Current Password is Incorrect');</script>";
            }

        } else {
            echo "<script>alert('User not found');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password – PPG Faculty Portal</title>
    <meta name="description"
        content="Change your faculty account password securely on the PPG Institute of Technology Faculty Portal.">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://unpkg.com/feather-icons"></script>
    <link rel="stylesheet" href="faculty_change_password.css">
    
    <link rel="stylesheet" href="../shared/sidebar.css">
</head>

<body>
    <!-- Sidebar Overlay (mobile) -->
    <div class="overlay" id="overlay"></div>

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
            <a href="../faculty_leave_request/faculty_leave_request.php" class="nav-link " id="nav-leave">
                <i data-feather="mail"></i>
                <span>Leave Request</span>
            </a>
            <a href="../faculty_leave_approval/faculty_leave_approval.php" class="nav-link " id="nav-leave-approval">
                <i data-feather="check-square"></i>
                <span>Leave Approval</span>
            </a>
            <a href="../faculty_change_password/faculty_change_password.php" class="nav-link active" id="nav-password">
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

    <!-- Sidebar Overlay (mobile dark backdrop) -->
    <!-- App Shell -->
    <div class="app-container">
        <main class="main-content">

            <header class="top-bar" style="display:flex; justify-content:space-between; align-items:center; padding: 15px 20px; background: transparent; margin-bottom: 2rem;">
                
                <div class="header-left" style="display:flex; align-items:center;">
                    
                    <!-- ✅ CLEAN MENU BUTTON -->
                    <button 
                        class="menu-trigger" 
                        id="menuBtn" 
                        aria-label="Toggle sidebar"
                        type="button"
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
                        <img 
                            src="https://ui-avatars.com/api/?name=<?= $avatar_name ?>&background=273b6b&color=fff" 
                            alt="Avatar" 
                            style="width:100%; height:100%; object-fit:cover;">
                    </div>
                </div>

            </header>
            <!-- Top Header -->
            
                            

            <!-- Top Header -->
            

            <!-- Page body -->
            <div class="main-content-body">

                <div class="clay-card">
                    <form id="changePasswordForm" method="POST" <?php if($success) echo 'style="display:none;"'; ?>>
                        <div class="form-group">
                            <label for="currentPassword">Current Password</label>
                            <div class="input-wrapper">
                                <i class="fa-solid fa-key input-icon"></i>
                                <input type="password" id="currentPassword" name="currentPassword"
                                    placeholder="Enter current password" required>
                                <button type="button" class="toggle-password" tabindex="-1">
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="newPassword">New Password</label>
                            <div class="input-wrapper">
                                <i class="fa-solid fa-shield-halved input-icon"></i>
                                <input type="password" id="newPassword" name="newPassword"
                                    placeholder="Create new password" required>
                                <button type="button" class="toggle-password" tabindex="-1">
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                            </div>
                            <div class="password-strength">
                                <div class="strength-bar" id="strengthBar"></div>
                            </div>
                            <span class="strength-text" id="strengthText">Password strength</span>
                        </div>

                        <div class="form-group">
                            <label for="confirmPassword">Confirm New Password</label>
                            <div class="input-wrapper">
                                <i class="fa-solid fa-shield-check input-icon"></i>
                                <input type="password" id="confirmPassword" name="confirmPassword"
                                    placeholder="Confirm new password" required>
                                <button type="button" class="toggle-password" tabindex="-1">
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                            </div>
                            <span class="error-message" id="matchError">Passwords do not match</span>
                        </div>

                        <button type="submit" class="submit-btn">
                            <span>Change Password</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </button>

                        <div style="text-align:center; margin-top:20px;">
                            <a href="forgot_password.html"
                                style="font-size:13.5px; font-weight:600; color:var(--text-muted); text-decoration:none; transition:color 0.2s;"
                                onmouseover="this.style.color='var(--primary-color)'"
                                onmouseout="this.style.color='var(--text-muted)'">
                                <i class="fa-solid fa-circle-question" style="margin-right:5px;"></i>Forgot Password?
                            </a>
                        </div>
                    </form>

                    <div class="success-message" id="successMessage" <?php if($success) echo 'style="display:block;"'; ?>>
                        <div class="success-icon">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <h3>Password Updated!</h3>
                        <p>Your password has been successfully changed.</p>
                        <button class="back-link" onclick="location.reload()">Return to Dashboard</button>
                    </div>
                </div>

            </div>
        </main>
    </div><!-- /app-container -->

    <script src="faculty_change_password.js"></script>
    </body>

</html>]