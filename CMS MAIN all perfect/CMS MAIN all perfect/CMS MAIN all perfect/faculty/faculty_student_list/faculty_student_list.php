<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

$conn = new mysqli("localhost", "root", "", "studentdb", 3307);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$email      = $_SESSION['email'] ?? '';
$faculty_id = 0;
if ($email) {
    $fRes = $conn->query("SELECT id, name FROM faculty WHERE email='" . $conn->real_escape_string($email) . "' LIMIT 1");
    if ($fRes && $fRow = $fRes->fetch_assoc()) {
        $faculty_id = (int)$fRow['id'];
        $_SESSION['name'] = $fRow['name'];
    }
}

/* ── Fetch allocations for this faculty ──────────────────────── */
$allocations = [];
$resAlloc = $conn->query("SELECT fca.*, c.year, c.department, c.section
    FROM faculty_class_allocations fca
    LEFT JOIN classes c ON fca.class_id = c.class_id
    WHERE fca.faculty_id = $faculty_id");
if ($resAlloc) {
    while ($r = $resAlloc->fetch_assoc()) $allocations[] = $r;
}

/* ── Selected allocation ─────────────────────────────────────── */
$selected_alloc_id = $_GET['alloc_id'] ?? '';
$selected_alloc    = null;
$students          = [];

foreach ($allocations as $a) {
    if ($a['id'] == $selected_alloc_id) { $selected_alloc = $a; break; }
}

if ($selected_alloc) {
    $class_id   = (int)$selected_alloc['class_id'];
    $mark_table = preg_replace('/[^a-zA-Z0-9_]/', '', $selected_alloc['class_name']);

    $resS = $conn->query(
        "SELECT s.student_id, s.first_name, s.last_name, s.reg_no
         FROM students s WHERE s.class_id = $class_id ORDER BY s.reg_no");
    if ($resS) {
        while ($row = $resS->fetch_assoc()) {
            $reg = $conn->real_escape_string($row['reg_no']);

            /* ── Attendance from student_attendance (DB columns: regno, attended, total, attendance_percent) ── */
            $att_pct = 'N/A';
            $attRes  = $conn->query(
                "SELECT attended, total, attendance_percent FROM student_attendance
                 WHERE regno='$reg' ORDER BY id DESC LIMIT 1");
            if ($attRes && $attRow = $attRes->fetch_assoc()) {
                $att_pct = $attRow['attendance_percent'] !== null
                    ? $attRow['attendance_percent'] . '%'
                    : ($attRow['total'] > 0
                        ? round(($attRow['attended']/$attRow['total'])*100) . '%'
                        : '0%');
            }

            /* ── Marks from the class-specific mark table ── */
            $int1=$int2=$a1=$a2='N/A';
            $tblChk = $conn->query("SHOW TABLES LIKE '$mark_table'");
            if ($tblChk && $tblChk->num_rows > 0) {
                $mRes = $conn->query(
                    "SELECT internal1, internal2, assignment1, assignment2
                     FROM `$mark_table` WHERE reg_no='$reg' LIMIT 1");
                if ($mRes && $mRow = $mRes->fetch_assoc()) {
                    $int1 = $mRow['internal1'];
                    $int2 = $mRow['internal2'];
                    $a1   = $mRow['assignment1'];
                    $a2   = $mRow['assignment2'];
                }
            }

            $row['attendance'] = $att_pct;
            $row['int1'] = $int1; $row['int2'] = $int2;
            $row['a1']   = $a1;   $row['a2']   = $a2;
            $students[]  = $row;
        }
    }
}

/* ── Avatar ─────────────────────────────────────────────────── */
$local_user_name = $_SESSION['name'] ?? 'Faculty';
$clean_name  = preg_replace('/^Dr\.?\s*/i', '', $local_user_name);
$avatar_name = str_replace(' ', '+', $clean_name);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List - PPGIT</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/feather-icons"></script>
    <link rel="stylesheet" href="faculty_student_list.css">
    <link rel="stylesheet" href="../shared/sidebar.css">
    <style>
        /* ── Allocation selector pills ── */
        .alloc-bar {
            display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 24px; align-items: center;
        }
        .alloc-pill {
            display: inline-flex; flex-direction: column;
            padding: 10px 18px; border-radius: 12px; cursor: pointer;
            text-decoration: none; border: 2px solid transparent;
            background: #ffffff;
            box-shadow: 4px 4px 8px rgba(0,0,0,.07), -4px -4px 8px rgba(255,255,255,.9);
            transition: all .2s;
        }
        .alloc-pill:hover { transform: translateY(-2px); }
        .alloc-pill.active {
            border-color: #2e3d5b; background: #2e3d5b;
        }
        .alloc-pill .p-name { font-weight:700; font-size:14px; color:#1e293b; }
        .alloc-pill.active .p-name { color:#fff; }
        .alloc-pill .p-subj { font-size:12px; color:#64748b; margin-top:2px; }
        .alloc-pill.active .p-subj { color:rgba(255,255,255,.75); }
        .no-alloc {
            text-align:center; padding:60px 20px; color:#94a3b8;
        }
        .no-alloc a { color:#2e3d5b; font-weight:600; }
        /* Attendance colour coding */
        .att-green { color:#10b981; }
        .att-orange { color:#f59e0b; }
        .att-red { color:#ef4444; }
    </style>
</head>
<body>
    <div class="sidebar-overlay" id="sidebarBackdrop"></div>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo-container">
                <img src="PPG LOGO.png" alt="PPG Logo" class="sidebar-logo">
                <h2 class="brand-text">PPG Institute<br>of Technology</h2>
            </div>
            <button class="close-btn" id="closeSidebar" onclick="closeSidebar()">&times;</button>
        </div>
        <div class="divider"></div>
        <nav class="nav-section">
            <a href="../faculty_dashboard/faculty_dashboard.php" class="nav-link"><i data-feather="grid"></i><span>Dashboard</span></a>
            <a href="../faculty_student_list/faculty_student_list.php" class="nav-link active"><i data-feather="users"></i><span>Student List</span></a>
            <a href="../faculty_attendance/faculty_attendance.php" class="nav-link"><i data-feather="clipboard"></i><span>Attendance Entry</span></a>
            <a href="../faculty_mark/faculty_mark_entry.php" class="nav-link"><i data-feather="file-text"></i><span>Internal Marks</span></a>
            <a href="../faculty_timetable/faculty_timetable.php" class="nav-link"><i data-feather="calendar"></i><span>Timetable</span></a>
            <a href="../faculty_leave_request/faculty_leave_request.php" class="nav-link"><i data-feather="mail"></i><span>Leave Request</span></a>
            <a href="../faculty_leave_approval/faculty_leave_approval.php" class="nav-link"><i data-feather="check-square"></i><span>Leave Approval</span></a>
            <a href="../faculty_change_password/faculty_change_password.php" class="nav-link"><i data-feather="lock"></i><span>Change Password</span></a>
        </nav>
        <div class="sidebar-footer">
            <div class="divider-bottom"></div>
            <a href="../../authentication/student_login/student_login.html" class="nav-link logout-link"><i data-feather="log-out"></i><span>Logout</span></a>
        </div>
    </aside>

    <div class="app-wrapper">
        <header class="top-bar" style="display:flex;justify-content:space-between;align-items:center;padding:15px 20px;background:transparent;margin-bottom:2rem;">
            <div class="header-left" style="display:flex;align-items:center;">
                <button class="menu-trigger" id="menuBtn" aria-label="Toggle sidebar" onclick="openSidebar()"
                    style="background:#f1f4f9;border:none;width:44px;height:44px;border-radius:8px;display:flex;align-items:center;justify-content:center;cursor:pointer;color:#64748b;box-shadow:8px 8px 16px #d1d9e6,-8px -8px 16px #fff;transition:box-shadow .2s;margin-right:15px;">
                    <i data-feather="menu"></i>
                </button>
            </div>
            <div class="header-right" style="display:flex;align-items:center;">
                <div class="clay-avatar-small" style="width:44px;height:44px;border-radius:50%;overflow:hidden;box-shadow:8px 8px 16px #d1d9e6,-8px -8px 16px #fff;border:3px solid #fff;">
                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($avatar_name) ?>&background=273b6b&color=fff" alt="Avatar" style="width:100%;height:100%;object-fit:cover;">
                </div>
            </div>
        </header>

        <main class="main-content">

            <?php if (empty($allocations)): ?>
                <div class="no-alloc">
                    <i data-feather="info" style="width:48px;height:48px;margin-bottom:12px;"></i>
                    <p style="font-size:16px;font-weight:600;margin-bottom:8px;">No classes allocated yet.</p>
                    <p>Go to <a href="../faculty_mark/faculty_mark_entry.php">Internal Marks</a> and create a class first.</p>
                </div>
            <?php else: ?>

            <!-- Allocation pills (replaces year/dept dropdowns — uses actual allocated classes) -->
            <div class="controls-container" style="margin-bottom:16px;">
                <div class="filter-group" style="flex-wrap:wrap;">
                    <label class="filter-label">My Classes:</label>
                    <div class="alloc-bar">
                        <?php foreach ($allocations as $alloc): ?>
                            <a href="?alloc_id=<?= (int)$alloc['id'] ?>"
                               class="alloc-pill <?= ($selected_alloc_id == $alloc['id']) ? 'active' : '' ?>">
                                <span class="p-name">
                                    <?= htmlspecialchars($alloc['class_name']) ?>
                                    &nbsp;—&nbsp; Year <?= htmlspecialchars($alloc['year']) ?>
                                </span>
                                <span class="p-subj">
                                    <?= htmlspecialchars($alloc['department']) ?>
                                    &nbsp;|&nbsp; <?= htmlspecialchars($alloc['subject_name']) ?>
                                </span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <?php if (!$selected_alloc): ?>
                <p style="color:#94a3b8;padding:20px 0;">👆 Select one of your classes above to view students.</p>
            <?php else: ?>

            <!-- Data Table — original UI -->
            <div class="table-container">
                <table id="studentsTable">
                    <thead>
                        <tr>
                            <th>Student Info</th>
                            <th>Reg No.</th>
                            <th style="text-align:center;">Attendance</th>
                            <th style="text-align:center;">Assign 1<br>(/40)</th>
                            <th style="text-align:center;">Assign 2<br>(/40)</th>
                            <th style="text-align:center;">Int Assess 1<br>(/60)</th>
                            <th style="text-align:center;">Int Assess 2<br>(/60)</th>
                        </tr>
                    </thead>
                    <tbody id="studentTableBody">
                    <?php if (!empty($students)): ?>
                        <?php foreach ($students as $stu):
                            $initials = strtoupper(substr($stu['first_name'],0,1).substr($stu['last_name'],0,1));
                            $attNum   = (int)$stu['attendance'];
                            $attClass = $attNum >= 75 ? 'att-green' : ($attNum >= 60 ? 'att-orange' : 'att-red');
                        ?>
                        <tr>
                            <td>
                                <div class="student-name-row">
                                    <div class="avatar-small"><?= $initials ?></div>
                                    <span class="name-text"><?= htmlspecialchars($stu['first_name'].' '.$stu['last_name']) ?></span>
                                </div>
                            </td>
                            <td class="reg-number"><?= htmlspecialchars($stu['reg_no']) ?></td>
                            <td style="text-align:center;">
                                <span class="score-pill score-high <?= $attClass ?>"><?= htmlspecialchars($stu['attendance']) ?></span>
                            </td>
                            <td style="text-align:center;"><span class="score-pill score-high"><?= htmlspecialchars($stu['a1']) ?></span></td>
                            <td style="text-align:center;"><span class="score-pill score-high"><?= htmlspecialchars($stu['a2']) ?></span></td>
                            <td style="text-align:center;"><span class="score-pill score-high"><?= htmlspecialchars($stu['int1']) ?></span></td>
                            <td style="text-align:center;"><span class="score-pill score-high"><?= htmlspecialchars($stu['int2']) ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="7" style="text-align:center;color:#94a3b8;padding:40px;">No students found for this class.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php endif; ?>
            <?php endif; ?>

        </main>
    </div>

    <script src="faculty_student_list.js"></script>
    <script src="../shared/sidebar.js"></script>
    <script>feather.replace();</script>
</body>
</html>
