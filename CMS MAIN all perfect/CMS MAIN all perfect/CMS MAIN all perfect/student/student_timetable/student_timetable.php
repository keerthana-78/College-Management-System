<?php
session_start();

// ✅ Check login
if(!isset($_SESSION['regno'])){
    header("Location: ../../authentication/student_login.html");
    exit();
}

$regno = $_SESSION['regno'];

// ✅ DB Connection
$conn = new mysqli("localhost","root","","studentdb",3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ✅ Fetch student details
$department = "";
$year = "";
$student = [];

$stmt = $conn->prepare("SELECT * FROM student_details WHERE regno = ?");
$stmt->bind_param("s", $regno);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0){
    $student = $result->fetch_assoc();
    $department = $student['department'];
    $year = $student['year'];
}

$stmt->close();


// ===============================
// ✅ Fetch CLASS TIMETABLE
// ===============================

$classData = [];

$stmt = $conn->prepare("
    SELECT day, period, subject_name, staff_name
    FROM class_timetable
    WHERE department = ? AND year = ?
    ORDER BY FIELD(day,'Monday','Tuesday','Wednesday','Thursday','Friday'), period
");

$stmt->bind_param("si", $department, $year);
$stmt->execute();
$result = $stmt->get_result();

while($row = $result->fetch_assoc()){

    $day = $row['day'];
    $period = $row['period'];

    $classData[$day][$period] = [
        "subject" => $row['subject_name'],
        "staff" => $row['staff_name']
    ];
}

$stmt->close();


// ===============================
// ✅ Fetch EXAM TIMETABLE
// ===============================

$examData = [];

$stmt = $conn->prepare("
    SELECT exam_name, subject_name, exam_date, start_time, end_time
    FROM exam_timetable
    WHERE department = ? AND year = ?
    ORDER BY exam_date
");

$stmt->bind_param("si", $department, $year);
$stmt->execute();
$result = $stmt->get_result();

while($row = $result->fetch_assoc()){

    $examData[] = [
        "exam_name" => $row['exam_name'],
        "subject" => $row['subject_name'],
        "exam_date" => $row['exam_date'],
        "exam_time" => $row['start_time'] . " - " . $row['end_time']
    ];
}

$stmt->close();


// ===============================
// ✅ Fetch SUBJECT – STAFF DATA
// ===============================

$staffData = [];

$stmt = $conn->prepare("
    SELECT subject_name, staff_name
    FROM subject_staff
    WHERE department = ? AND year = ?
");

$stmt->bind_param("si", $department, $year);
$stmt->execute();
$result = $stmt->get_result();

while($row = $result->fetch_assoc()){
    $staffData[] = $row;
}

$stmt->close();

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Timetable Portal</title>
    <link rel="stylesheet" href="../theme.css">
    <link rel="stylesheet" href="student_timetable.css">
</head>

<body>
    <div class="app-layout">
        <!-- Sidebar Navigation -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <img src="ppg logo main.jpeg" alt="Logo" class="sidebar-logo">
                <h2>PPG Institute<br>of Technology</h2>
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
                <a href="../student_timetable/student_timetable.php" class="nav-link active">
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
        <div class="main-wrapper">
            <div class="top-bar">
                <button id="sidebar-toggle" class="sidebar-toggle-btn">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <line x1="3" y1="12" x2="21" y2="12"></line>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="3" y1="18" x2="21" y2="18"></line>
                    </svg>
                </button>
            </div>
            <div class="portal-container">
                <header class="header clay-card">
                    <h1>Student Timetable Portal</h1>
                </header>

                <nav class="nav-controls">
                    <button id="btn-class" class="clay-btn active">Class Timetable</button>
                    <button id="btn-exam" class="clay-btn">Exam Timetable</button>
                </nav>

                <main class="content-area">

    <!-- Class Timetable Section -->
    <section id="section-class" class="timetable-section clay-card active">
        <h2>Class Timetable</h2>

        <div class="table-container">
            <table id="table-class">
                <thead>
                    <tr>
                        <th>Day</th>
                        <th>Period 1</th>
                        <th>Period 2</th>
                        <th>Period 3</th>
                        <th>Period 4</th>
                        <th>Period 5</th>
                        <th>Period 6</th>
                        <th>Period 7</th>
                        <th>Period 8</th>
                    </tr>
                </thead>

                <tbody id="tbody-class">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <div id="loading-class" class="status-msg">Loading class timetable...</div>
        <div id="error-class" class="status-msg error hidden"></div>
        <div id="empty-class" class="status-msg empty hidden">No timetable available</div>


        <!-- Staff Roles Section -->
        <div class="staff-roles-container clay-card"
            style="margin: 2rem auto; max-width: 500px; display: flex; flex-direction: column; gap: 0.8rem; padding: 1.5rem;">

            <?php
            if(!empty($rolesData)){
                foreach($rolesData as $index => $row){
            ?>
                <div style="display: flex; justify-content: space-between;
                    <?php if($index != count($rolesData)-1){ ?>
                        border-bottom: 1px solid #e2e8f0; padding-bottom: 0.8rem;
                    <?php } ?>">

                    <span style="font-weight: 600; color: #4c1d95;">
                        <?php echo $row['name']; ?>
                    </span>

                    <span style="color: #64748b; font-weight: 500;">
                        <?php echo $row['role']; ?>
                    </span>
                </div>

            <?php
                }
            }else{
            ?>
                <div>No staff roles available</div>
            <?php
            }
            ?>
        </div>


        <!-- Subject Staff Table -->
        <div class="table-container" style="margin-top:20px;">
            <table>
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Staff Name</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    if(!empty($staffData)){
                        foreach($staffData as $row){
                    ?>
                        <tr>
                            <td>
                                <strong style="color: #2e1065;">
                                    <?php echo $row['subject_name']; ?>
                                </strong>
                            </td>
                            <td>
                                <span style="color: #6b21a8; font-weight: 600;">
                                    <?php echo $row['staff_name']; ?>
                                </span>
                            </td>
                        </tr>
                    <?php
                        }
                    }else{
                    ?>
                        <tr>
                            <td colspan="2">No subject teachers available</td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>

    </section>


    <!-- Exam Timetable Section -->
    <section id="section-exam" class="timetable-section clay-card hidden">
        <h2>Exam Timetable</h2>

        <div class="table-container">
            <table id="table-exam">
                <thead>
                    <tr>
                        <th>Exam Name</th>
                        <th>Subject (Code & Name)</th>
                        <th>Exam Date</th>
                        <th>Exam Time</th>
                        <th>Hall Allocation</th>
                    </tr>
                </thead>

                <tbody id="tbody-exam">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <div id="loading-exam" class="status-msg">Loading exam timetable...</div>
        <div id="error-exam" class="status-msg error hidden"></div>
        <div id="empty-exam" class="status-msg empty hidden">No timetable available</div>
    </section>

</main>
        <script>
            const classTimetable = <?php echo json_encode($classData); ?>;
        </script>

<script src="student_timetable.js"></script>
</body>
</html>