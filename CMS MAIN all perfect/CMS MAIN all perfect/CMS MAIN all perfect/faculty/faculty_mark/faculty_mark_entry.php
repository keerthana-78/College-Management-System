<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: ../../authentication/faculty_login/login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "studentdb", 3307);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$email = $_SESSION['email'];
$stmt  = $conn->prepare("SELECT * FROM faculty WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$faculty     = $stmt->get_result()->fetch_assoc();
$faculty_id  = (int)($faculty['id'] ?? 0);

/* Ensure allocation table exists */
$conn->query("CREATE TABLE IF NOT EXISTS faculty_class_allocations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    faculty_id INT NOT NULL,
    class_id INT NOT NULL,
    class_name VARCHAR(100) NOT NULL,
    subject_name VARCHAR(150) NOT NULL DEFAULT '',
    year VARCHAR(10) NOT NULL DEFAULT '',
    department VARCHAR(100) NOT NULL DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_faculty_class (faculty_id, class_name)
)");

/* ── 1. CREATE CLASS ──────────────────────────────────────── */
if (isset($_POST['class_name'], $_POST['class_id'], $_POST['subject_name'])) {
    header('Content-Type: application/json');

    $className   = preg_replace('/[^a-zA-Z0-9_]/', '', $_POST['class_name']);
    $classId     = (int)$_POST['class_id'];
    $subjectName = trim($_POST['subject_name']);

    $clsRow = $conn->query("SELECT year, department FROM classes WHERE class_id=$classId")->fetch_assoc();
    $year   = $clsRow['year']       ?? '';
    $dept   = $clsRow['department'] ?? '';

    $conn->query("CREATE TABLE IF NOT EXISTS `$className` (
        id INT AUTO_INCREMENT PRIMARY KEY,
        reg_no VARCHAR(20) UNIQUE,
        student_name VARCHAR(100),
        internal1 INT DEFAULT 0,
        internal2 INT DEFAULT 0,
        assignment1 INT DEFAULT 0,
        assignment2 INT DEFAULT 0
    )");

    /* Save allocation */
    $stA = $conn->prepare("INSERT INTO faculty_class_allocations
        (faculty_id,class_id,class_name,subject_name,year,department)
        VALUES (?,?,?,?,?,?)
        ON DUPLICATE KEY UPDATE subject_name=VALUES(subject_name),year=VALUES(year),department=VALUES(department)");
    $stA->bind_param("iissss", $faculty_id, $classId, $className, $subjectName, $year, $dept);
    $stA->execute();

    /* Insert students */
    $students = [];
    $stS = $conn->prepare("SELECT reg_no, first_name, last_name FROM students WHERE class_id=?");
    $stS->bind_param("i", $classId);
    $stS->execute();
    $resS = $stS->get_result();
    while ($r = $resS->fetch_assoc()) {
        $name = $r['first_name'] . ' ' . $r['last_name'];
        $ins  = $conn->prepare("INSERT IGNORE INTO `$className` (reg_no,student_name) VALUES (?,?)");
        $ins->bind_param("ss", $r['reg_no'], $name);
        $ins->execute();
        $students[] = ['reg_no' => $r['reg_no'], 'student_name' => $name];
    }

    echo json_encode(['status' => 'success', 'students' => $students]);
    exit();
}

/* ── 2. DELETE CLASS ──────────────────────────────────────── */
if (isset($_POST['delete_class'])) {
    $cn = preg_replace('/[^a-zA-Z0-9_]/', '', $_POST['delete_class']);
    $conn->query("DROP TABLE IF EXISTS `$cn`");
    $conn->query("DELETE FROM faculty_class_allocations WHERE class_name='$cn' AND faculty_id=$faculty_id");
    echo "deleted";
    exit();
}

/* ── 3. LOAD STUDENTS ─────────────────────────────────────── */
if (isset($_GET['load_class'])) {
    $cn  = preg_replace('/[^a-zA-Z0-9_]/', '', $_GET['load_class']);
    $res = $conn->query("SELECT * FROM `$cn`");
    $rows = [];
    if ($res) while ($r = $res->fetch_assoc()) $rows[] = $r;
    header('Content-Type: application/json');
    echo json_encode(['students' => $rows]);
    exit();
}

/* ── 4. UPDATE MARKS ──────────────────────────────────────── */
if (isset($_POST['update_mark'])) {
    $cn     = preg_replace('/[^a-zA-Z0-9_]/', '', $_POST['class_name']);
    $regNo  = $_POST['reg_no'];
    $col    = $_POST['column'];
    $val    = (int)$_POST['value'];
    $allowed = ['internal1','internal2','assignment1','assignment2'];
    if (!in_array($col, $allowed)) { echo "invalid"; exit(); }
    $st = $conn->prepare("UPDATE `$cn` SET `$col`=? WHERE reg_no=?");
    $st->bind_param("is", $val, $regNo);
    echo $st->execute() ? "updated" : "error";
    exit();
}

/* ── 5. FETCH ALLOCATIONS ─────────────────────────────────── */
if (isset($_GET['get_allocations'])) {
    $rows = [];
    $res  = $conn->query("SELECT * FROM faculty_class_allocations WHERE faculty_id=$faculty_id");
    if ($res) while ($r = $res->fetch_assoc()) $rows[] = $r;
    header('Content-Type: application/json');
    echo json_encode($rows);
    exit();
}

/* ── Classes list for modal ───────────────────────────────── */
$classesList = [];
$res = $conn->query("SELECT class_id, year, department, section FROM classes ORDER BY year, department");
if ($res) while ($r = $res->fetch_assoc()) $classesList[] = $r;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Faculty Mark Entry | CMS</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/feather-icons"></script>
  <link rel="stylesheet" href="style.css"/>
  <link rel="stylesheet" href="../shared/sidebar.css">
  <style>
    /* Create-class modal */
    .cm-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:9999;align-items:center;justify-content:center;}
    .cm-overlay.open{display:flex;}
    .cm-box{background:#fff;border-radius:20px;padding:32px;width:420px;max-width:95vw;
            box-shadow:12px 12px 28px rgba(163,177,198,.7),-12px -12px 28px #fff;}
    .cm-box h3{margin:0 0 20px;font-size:20px;font-weight:700;color:#374151;}
    .cm-field{margin-bottom:14px;}
    .cm-field label{display:block;font-size:13px;font-weight:600;color:#6b7280;margin-bottom:6px;}
    .cm-field input,.cm-field select{width:100%;padding:10px 14px;border:2px solid #e5e7eb;border-radius:10px;
        font-size:14px;outline:none;box-sizing:border-box;font-family:inherit;transition:border .2s;}
    .cm-field input:focus,.cm-field select:focus{border-color:#4e88e8;}
    .cm-btns{display:flex;gap:12px;justify-content:flex-end;margin-top:20px;}
    .cm-cancel{background:#f3f4f6;border:none;padding:10px 22px;border-radius:10px;cursor:pointer;font-weight:600;font-family:inherit;}
    .cm-submit{background:#374151;color:#fff;border:none;padding:10px 22px;border-radius:10px;cursor:pointer;font-weight:600;font-family:inherit;}
    /* Delete confirm modal */
    .del-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:9999;align-items:center;justify-content:center;}
    .del-overlay.open{display:flex;}
    .del-box{background:#fff;border-radius:20px;padding:32px;width:380px;max-width:95vw;
             box-shadow:12px 12px 28px rgba(163,177,198,.7),-12px -12px 28px #fff;}
    .del-box h3{margin:0 0 10px;font-size:20px;font-weight:700;color:#ef4444;}
    .del-box p{color:#6b7280;font-size:14px;margin-bottom:24px;}
    .del-btns{display:flex;gap:12px;justify-content:flex-end;}
    .del-cancel{background:#f3f4f6;border:none;padding:10px 22px;border-radius:10px;cursor:pointer;font-weight:600;font-family:inherit;}
    .del-confirm{background:#ef4444;color:#fff;border:none;padding:10px 22px;border-radius:10px;cursor:pointer;font-weight:600;font-family:inherit;}
  </style>
</head>
<body>
    <div class="sidebar-overlay" id="sidebarBackdrop"></div>
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo-container">
                <img src="PPG LOGO.png" alt="PPG Logo" class="sidebar-logo">
                <h2 class="brand-text">PPG Institute<br>of Technology</h2>
            </div>
            <button class="close-btn" id="closeSidebar">&times;</button>
        </div>
        <div class="divider"></div>
        <nav class="nav-section">
            <a href="../faculty_dashboard/faculty_dashboard.php" class="nav-link"><i data-feather="grid"></i><span>Dashboard</span></a>
            <a href="../faculty_student_list/faculty_student_list.php" class="nav-link"><i data-feather="users"></i><span>Student List</span></a>
            <a href="../faculty_attendance/faculty_attendance.php" class="nav-link"><i data-feather="clipboard"></i><span>Attendance Entry</span></a>
            <a href="../faculty_mark/faculty_mark_entry.php" class="nav-link active"><i data-feather="file-text"></i><span>Internal Marks</span></a>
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

  <div class="blob-bg"></div>
  <div class="main-wrapper">
    <div id="appContainer">
      <header class="top-bar clay-card">
        <div style="display:flex;justify-content:space-between;align-items:center;padding:15px 20px;background:transparent;">
            <button class="menu-trigger" id="menuBtn" aria-label="Toggle sidebar"
                style="background:#f1f4f9;border:none;width:44px;height:44px;border-radius:8px;display:flex;align-items:center;justify-content:center;cursor:pointer;color:#64748b;box-shadow:8px 8px 16px #d1d9e6,-8px -8px 16px #fff;transition:box-shadow .2s;">
                <i data-feather="menu"></i>
            </button>
        </div>
        <div class="top-bar-right">
          <!-- Edit button — only shown when a class is open -->
          <button id="editModeBtn" class="clay-btn" onclick="toggleEditMode()" style="display:none;">
            <i data-feather="edit-3"></i><span>Enable Editing</span>
          </button>
          <!-- Classes dropdown -->
          <div class="dropdown-wrapper">
            <button id="classesBtn" class="clay-btn">
              <i data-feather="book-open"></i><span>Classes</span><i data-feather="chevron-down"></i>
            </button>
            <div id="classesDropdown" class="clay-dropdown clay-card">
              <div class="dropdown-header">
                <h3>Your Classes</h3>
                <button class="btn-icon-add" onclick="openCreateModal()"><i data-feather="plus"></i></button>
              </div>
              <ul id="classList" class="class-list"><!-- filled by JS --></ul>
            </div>
          </div>
        </div>
      </header>

      <main id="mainContent">
        <!-- Welcome screen — shows classes + delete option -->
        <div id="welcomeView" class="clay-card welcome-screen">
          <div class="welcome-icon">📊</div>
          <h2>Faculty Portal</h2>
          <p>Choose a class from the dropdown to manage students and enter marks.</p>
          <div style="display:flex;gap:12px;justify-content:center;margin-top:8px;flex-wrap:wrap;">
            <button class="clay-btn btn-primary" onclick="openCreateModal()">
              <i data-feather="plus-circle"></i> Create New Class
            </button>
          </div>
          <!-- Class cards with delete button -->
          <div id="welcomeClassCards" style="margin-top:28px;display:flex;flex-wrap:wrap;gap:14px;justify-content:center;"></div>
        </div>

        <!-- Class editor -->
        <div id="classEditor" style="display:none;">
          <div class="class-header">
            <h2 id="currentClassNameDisplay">Class Name</h2>
            <div class="class-actions">
              <button class="clay-btn btn-secondary" onclick="exportCSV()"><i data-feather="download"></i> Export</button>
            </div>
          </div>
          <div class="tables-grid">

            <section class="table-section clay-card" id="i1Section">
              <div class="section-header">
                <h3 id="i1Title">Internal Exam 1</h3>
                <div class="section-controls edit-only" style="display:none;">
                  <button class="btn-small clay-btn" onclick="addColumn('i1')"><i data-feather="plus-circle"></i> Column</button>
                </div>
              </div>
              <div class="table-container">
                <table id="i1Table" class="clay-table"><thead><tr id="i1Header"></tr></thead><tbody id="i1Body"></tbody></table>
              </div>
            </section>

            <section class="table-section clay-card" id="i2Section">
              <div class="section-header">
                <h3 id="i2Title">Internal Exam 2</h3>
                <div class="section-controls edit-only" style="display:none;">
                  <button class="btn-small clay-btn" onclick="addColumn('i2')"><i data-feather="plus-circle"></i> Column</button>
                </div>
              </div>
              <div class="table-container">
                <table id="i2Table" class="clay-table"><thead><tr id="i2Header"></tr></thead><tbody id="i2Body"></tbody></table>
              </div>
            </section>

            <section class="table-section clay-card" id="a1Section">
              <div class="section-header">
                <h3 id="a1Title">Assignment 1</h3>
                <div class="section-controls edit-only" style="display:none;">
                  <button class="btn-small clay-btn" onclick="addColumn('a1')"><i data-feather="plus-circle"></i> Column</button>
                </div>
              </div>
              <div class="table-container">
                <table id="a1Table" class="clay-table"><thead><tr id="a1Header"></tr></thead><tbody id="a1Body"></tbody></table>
              </div>
            </section>

            <section class="table-section clay-card" id="a2Section">
              <div class="section-header">
                <h3 id="a2Title">Assignment 2</h3>
                <div class="section-controls edit-only" style="display:none;">
                  <button class="btn-small clay-btn" onclick="addColumn('a2')"><i data-feather="plus-circle"></i> Column</button>
                </div>
              </div>
              <div class="table-container">
                <table id="a2Table" class="clay-table"><thead><tr id="a2Header"></tr></thead><tbody id="a2Body"></tbody></table>
              </div>
            </section>

          </div>
        </div>
      </main>
    </div>
  </div>

  <div id="toast" class="clay-toast">Message</div>

  <!-- Create Class Modal -->
  <div class="cm-overlay" id="createClassModal">
    <div class="cm-box">
      <h3>✏️ Create New Class</h3>
      <div class="cm-field">
        <label>Class Name <small style="color:#9ca3af;">(letters/numbers/underscore only)</small></label>
        <input type="text" id="newClassName" placeholder="e.g. CSE_3B_2024">
      </div>
      <div class="cm-field">
        <label>Select Class from DB</label>
        <select id="newClassId">
          <option value="">-- Select Class --</option>
          <?php foreach ($classesList as $c): ?>
            <option value="<?= $c['class_id'] ?>">
              Year <?= $c['year'] ?> — <?= htmlspecialchars($c['department']) ?> — Section <?= htmlspecialchars($c['section']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="cm-field">
        <label>Subject You Are Handling</label>
        <input type="text" id="newSubjectName" placeholder="e.g. Data Structures">
      </div>
      <div class="cm-btns">
        <button class="cm-cancel" onclick="closeCreateModal()">Cancel</button>
        <button class="cm-submit" onclick="submitCreateClass()">Create Class</button>
      </div>
    </div>
  </div>

  <!-- Delete Confirm Modal -->
  <div class="del-overlay" id="deleteModal">
    <div class="del-box">
      <h3>🗑️ Delete Class?</h3>
      <p>Are you sure you want to delete <strong id="delClassName"></strong>? This will also drop the marks table.</p>
      <div class="del-btns">
        <button class="del-cancel" onclick="closeDeleteModal()">Cancel</button>
        <button class="del-confirm" onclick="confirmDelete()">Yes, Delete</button>
      </div>
    </div>
  </div>

  <script>
    const classesListPHP = <?php echo json_encode($classesList); ?>;
  </script>
  <script src="script.js"></script>
  <script>feather.replace();</script>
</body>
</html>
