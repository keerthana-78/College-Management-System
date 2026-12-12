<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 🗄️ DB CONNECTION
$conn = new mysqli("localhost", "root", "", "studentdb", 3307);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

//////////////////////////////////////////////////////////////
// 🔥 HANDLE APPROVE / REJECT (AJAX REQUEST)
//////////////////////////////////////////////////////////////
if (isset($_POST['action']) && isset($_POST['leave_id'])) {

    $leave_id = intval($_POST['leave_id']);
    $action = $_POST['action'];

    // ✅ SET STATUS
    if ($action === "approve") {
        $status = "Approved";
    } elseif ($action === "reject") {
        $status = "Rejected";
    } else {
        die("Invalid action");
    }

    // ✅ UPDATE QUERY
    $stmt = $conn->prepare("UPDATE leave_requests SET status = ? WHERE id = ?");
    if (!$stmt) {
        die("Prepare Error: " . $conn->error);
    }

    $stmt->bind_param("si", $status, $leave_id);

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "error: " . $stmt->error;
    }

    exit(); // 🚨 VERY IMPORTANT
}

//////////////////////////////////////////////////////////////
// 📊 FETCH LEAVE REQUESTS
//////////////////////////////////////////////////////////////
$leave_requests = [];

// ✅ FIXED TABLE + COLUMN NAMES
$sqlLeaves = "
    SELECT 
        l.id AS leave_id,
        s.firstname,
        s.lastname,
        s.regno,
        l.leave_type,
        l.start_date,
        l.end_date,
        l.total_days,
        l.reason,
        l.status,
        l.applied_date
    FROM leave_requests l
    INNER JOIN student_details s ON l.regno = s.regno
    WHERE l.status = 'Pending'
    ORDER BY l.id DESC
";

$resLeaves = $conn->query($sqlLeaves);

if (!$resLeaves) {
    die("Leave Query Error: " . $conn->error);
}

// ✅ FETCH DATA
while ($row = $resLeaves->fetch_assoc()) {
    $leave_requests[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Leave Approvals</title>
    <!-- Modern typography -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Feather Icons for premium minimalist SVGs -->
    <script src="https://unpkg.com/feather-icons"></script>
    <link rel="stylesheet" href="faculty_leave_approval.css">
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
            <a href="../faculty_leave_approval/faculty_leave_approval.php" class="nav-link active" id="nav-leave-approval">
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

    

    <div class="overlay" id="overlay"></div>

    <div class="main-content">
        <header class="top-bar" style="display:flex; justify-content:space-between; align-items:center; padding: 15px 20px; background: transparent; margin-bottom: 2rem;">
            
            <div class="header-left" style="display:flex; align-items:center;">
                
                <!-- ✅ CLEAN BUTTON -->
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
                    <img 
                        src="https://ui-avatars.com/api/?name=<?= $avatar_name ?>&background=273b6b&color=fff" 
                        alt="Avatar" 
                        style="width:100%; height:100%; object-fit:cover;">
                </div>
            </div>

        </header>
        

        <div class="page_container">
            <div class="card">
                <h2>Pending Student Leave Requests</h2>
                <div class="table-responsive">
                    <table id="studentsTable">
                        <thead>
                            <tr>
                                <th>Student Info</th>
                                <th>Leave Type</th>
                                <th>Duration</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="studentTableBody">
                        <?php
                        if (!empty($leave_requests)) {
                            foreach ($leave_requests as $req) {
                                $initials = strtoupper(substr($req['firstname'], 0, 1) . substr($req['lastname'], 0, 1));
                                
                                $status = $req['status'];
                                $statusClass = '';
                                if ($status == 'Pending') $statusClass = 'status-pending';
                                elseif ($status == 'Approved') $statusClass = 'status-approved';
                                elseif ($status == 'Rejected') $statusClass = 'status-rejected';

                                echo '<tr id="row-'.$req['leave_id'].'">
                                    <td>
                                        <div class="student-name-row">
                                            <div class="avatar-small">'.$initials.'</div>
                                            <div>
                                                <div class="name-text">'.$req['firstname'].' '.$req['lastname'].'</div>
                                                <div class="reg-number">'.$req['regno'].'</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="type-pill">'.ucfirst($req['leave_type']).'</span></td>
                                    <td>
                                        <div style="font-weight: 600;">'.date('d M', strtotime($req['start_date'])).' - '.date('d M', strtotime($req['end_date'])).'</div>
                                        <div style="font-size: 13px; color: #64748b;">'.$req['total_days'].' days</div>
                                    </td>
                                    <td>
                                        <div style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="'.htmlspecialchars($req['reason']).'">
                                            '.htmlspecialchars($req['reason']).'
                                        </div>
                                    </td>
                                    <td>
                                        <span class="status-badge '.$statusClass.'" id="status-'.$req['leave_id'].'">'.$status.'</span>
                                    </td>
                                    <td>
                                        <div class="action-buttons" id="actions-'.$req['leave_id'].'">';
                                        
                                if ($status == 'Pending') {
                                    echo '<button class="btn-approve" onclick="processLeave('.$req['leave_id'].', \'approve\')" title="Approve">
                                            <i data-feather="check"></i>
                                          </button>
                                          <button class="btn-reject" onclick="processLeave('.$req['leave_id'].', \'reject\')" title="Reject">
                                            <i data-feather="x"></i>
                                          </button>';
                                } else {
                                    echo '<span style="color:#94a3b8; font-size:14px; font-weight: 500;">Processed</span>';
                                }

                                echo '  </div>
                                    </td>
                                </tr>';
                            }
                        } else {
                            echo '<tr><td colspan="6" style="text-align:center; padding: 40px; font-weight: 500; font-size: 16px; color: #64748b;">No request yet</td></tr>';
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Script to render Feather Icons and Handle Logic -->
    <script src="faculty_leave_approval.js"></script>
    <script>feather.replace();</script>
</body>
</html>
