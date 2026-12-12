<?php
session_start();
$conn = new mysqli("localhost", "root", "", "studentdb", 3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if user logged in
if (!isset($_SESSION['regno'])) {
    echo "<script>alert('Login required'); window.location='../../authentication/student_login/student_login.php';</script>";
    exit();
}

// Get logged-in student regno
$regno = $_SESSION['regno'];

$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $currentPassword = $_POST['currentPassword'];
    $newPassword = $_POST['newPassword'];
    $confirmPassword = $_POST['confirmPassword'];

    if ($newPassword != $confirmPassword) {
        echo "<script>alert('New passwords do not match');</script>";
    } else {

        $sql = "SELECT password FROM student_login WHERE regno='$regno'";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();

            if ($currentPassword == $row['password']) {

                $update = "UPDATE student_login SET password='$newPassword' WHERE regno='$regno'";

                if ($conn->query($update)) {
                    $success = true;
                } else {
                    echo "<script>alert('Error updating password');</script>";
                }

            } else {
                echo "<script>alert('Current password is incorrect');</script>";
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
    <title>Change Password</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../theme.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="student_change_password.css">
</head>

<body>
    <!-- Menu Toggle Button -->
    <button class="menu-btn" id="openSidebar">
        <!-- SVG matching the specific thick, rounded three-line menu icon -->
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
            stroke-linecap="round" stroke-linejoin="round">
            <line x1="4" y1="6" x2="20" y2="6"></line>
            <line x1="4" y1="12" x2="20" y2="12"></line>
            <line x1="4" y1="18" x2="20" y2="18"></line>
        </svg>
    </button>

    <!-- Sidebar Navigation (Left Side) -->
    <aside class="sidebar clay-dark" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo-container">
                <img src="logo.jpeg" alt="Logo" class="sidebar-logo">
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
            <a href="../student_change_password/student_change_password.php" class="nav-link active">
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
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z">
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

    <div class="container">
        <div class="clay-card">
            <div class="card-header">
                <div class="icon-wrapper">
                    <i class="fa-solid fa-lock"></i>
                </div>
                <h2>Secure Your Account</h2>
                <p>Update your password to keep your account safe.</p>
            </div>

    <form method="POST" action="" id="changePasswordForm">
    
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

        <!-- Optional: keep this if your JS handles strength -->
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
        </div>

        <button type="submit" class="submit-btn">
            <span>Change Password</span>
            <i class="fa-solid fa-arrow-right"></i>
        </button>

    </form>


<!-- ✅ PHP Success Message Trigger -->
<?php if ($success): ?>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            document.getElementById("successMessage").style.display = "block";
        });
    </script>
<?php endif; ?>


<div class="success-message" id="successMessage" style="display:none;">
    <div class="success-icon">
        <i class="fa-solid fa-check"></i>
    </div>
    <h3>Password Updated!</h3>
    <p>Your password has been successfully changed.</p>
    <button class="back-link" onclick="location.reload()">Return to Dashboard</button>
</div>

    <script src="student_change_password.js"></script>
</body>

</html>