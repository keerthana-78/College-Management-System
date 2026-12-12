<?php
session_start();

$conn = new mysqli("localhost","root","","studentdb",3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$student = null;
$results = [];
$pass = 0;
$arrear = 0;

if(isset($_POST['regno']) && isset($_POST['dob'])){

    $regno = $_POST['regno'];
    $dob = $_POST['dob'];

    // Fetch student info using prepared statement
    $stmt = $conn->prepare("SELECT firstname, lastname, profile_course 
                            FROM student_details 
                            WHERE regno=? AND dob=?");
    $stmt->bind_param("ss",$regno,$dob);
    $stmt->execute();

    $result = $stmt->get_result();

    if($result->num_rows > 0){

        $student = $result->fetch_assoc();

        // Fetch result subjects
        $stmt2 = $conn->prepare("SELECT sub_code, subject_name, grade, result, semester
                                 FROM student_results
                                 WHERE regno=?");
        $stmt2->bind_param("s",$regno);
        $stmt2->execute();

        $res2 = $stmt2->get_result();

        while($row = $res2->fetch_assoc()){

            $results[] = $row;

            if($row['result'] == "PASS"){
                $pass++;
            }else{
                $arrear++;
            }
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPGIT Results Portal</title>
    <link rel="stylesheet" href="../theme.css">
    <link rel="stylesheet" href="student_result.css">
</head>

<body>

    <button class="menu-btn" id="openSidebar">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#2c3e50" stroke-width="2.5"
            stroke-linecap="round" stroke-linejoin="round">
            <line x1="4" y1="7" x2="20" y2="7"></line>
            <line x1="4" y1="12" x2="20" y2="12"></line>
            <line x1="4" y1="17" x2="20" y2="17"></line>
        </svg>
    </button>

    <!-- Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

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
            <a href="../student_result/student_result.php" class="nav-link active">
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

    <div class="clay-container">
        <div class="header">
            <h1>PPGIT</h1>
            <p>Student Examination Results Portal</p>
        </div>

        <form method="POST" id="resultForm">
            <div class="form-group">
                <label for="regNo">Register Number</label>
                <input type="text" name="regno" id="regNo" class="form-control" placeholder="Enter Registration No" required>
            </div>

            <div class="form-group">
                <label for="dob">Date of Birth</label>
                <input type="date" name="dob" id="dob" class="form-control" required>
            </div>

            <button type="submit" class="btn-submit">Check Results</button>
        </form>

        <div class="loading" id="loading">
            <div class="spinner"></div>
            <p style="margin-top: 15px; color: #7f8c8d; font-weight: 500;">Fetching results...</p>
        </div>

        <?php if($student): ?>
        <div class="results-section" id="resultsSection">

            <div class="student-info">

                <p>Register No: <span><?php echo $regno; ?></span></p>

                <p>Name:
                <span>
                <?php echo $student['firstname']." ".$student['lastname']; ?>
                </span>
                </p>

                <p>Programme:
                <span>
                <?php echo $student['profile_course']; ?>
                </span>
                </p>

                <p>Semester:
                <span>
                <?php echo $results[0]['semester'] ?? ''; ?>
                </span>
                </p>

            </div>

            <div style="overflow-x: auto;">
                <table class="results-table">
                    <thead>
                        <tr>
                            <th>Sub Code</th>
                            <th>Subject Name</th>
                            <th>Grade</th>
                            <th>Result</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php
                    $pass = 0;
                    $arrear = 0;

                    if(!empty($results)){

                    foreach($results as $row){

                    if($row['result']=="PASS"){
                    $pass++;
                    $status = "status-pass"; 
                    }else{
                    $arrear++;
                    $status = "status-fail";
                    }

                    echo "<tr>
                    <td data-label='Sub Code'>{$row['sub_code']}</td>
                    <td data-label='Subject Name'>{$row['subject_name']}</td>
                    <td data-label='Grade'>{$row['grade']}</td>
                    <td data-label='Result' class='$status'>{$row['result']}</td>
                    </tr>";
                    }

                    }
                    ?>

                    </tbody>
                </table>
            </div>

            <div class="overall-result">
                <div class="result-counts">
                    <span class="count-badge">Pass <strong class="text-success"><?php echo $pass; ?></strong></span>
                    <span class="count-badge">Arrear <strong class="text-danger"><?php echo $arrear; ?></strong></span>
                </div>

                <h3>Overall Result:
                <span class="<?php echo ($arrear==0)?'status-pass':'status-fail'; ?>">
                <?php echo ($arrear==0)?'PASS':'FAIL'; ?>
                </span>
                </h3>
            </div>

            <button class="btn-print" onclick="window.print()">Print Result</button>

        </div>
        <?php endif; ?>

</div>

<script src="student_result.js"></script>
</body>
</html>