<?php
session_start();

$conn = new mysqli("localhost", "root", "", "studentdb", 3307);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
if (isset($_POST['verify_password'])) {
    header('Content-Type: application/json');

    $class_id = (int)$_POST['class_id'];
    $password = $_POST['password'];

    $res = $conn->query("SELECT adviser_password FROM classes WHERE class_id=$class_id LIMIT 1");
    
    if ($res && $row = $res->fetch_assoc()) {

        // If using plain text
        // if ($password === $row['adviser_password'])

        // If using SHA2
        if (hash('sha256', $password) === $row['adviser_password']) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false]);
        }
    } else {
        echo json_encode(['success' => false]);
    }
    exit();
}

/* ── AJAX: MARK ATTENDANCE ─────────────────────────────────────
   Stores into the existing student_attendance table:
   columns: id, regno, date, hour, status, created_at, attended, total, attendance_percent
*/
if (isset($_POST['mark_attendance'])) {
    header('Content-Type: application/json');

    $regno  = $conn->real_escape_string($_POST['regno']);
    $status = ($_POST['status'] === 'present') ? 'present' : 'absent';
    $date   = $conn->real_escape_string($_POST['att_date']);
    $hour   = (int)($_POST['hour'] ?? 1);

    /* Re-calculate attended/total/percent by counting all rows for this student */
    $totRes = $conn->query("SELECT COUNT(*) AS total_rows,
        SUM(CASE WHEN status='present' THEN 1 ELSE 0 END) AS attended_rows
        FROM student_attendance WHERE regno='$regno'");
    $totRow  = $totRes ? $totRes->fetch_assoc() : ['total_rows'=>0,'attended_rows'=>0];
    $newTotal   = (int)$totRow['total_rows'] + 1;
    $newAttended = (int)$totRow['attended_rows'] + ($status==='present' ? 1 : 0);
    $newPct = $newTotal > 0 ? round(($newAttended/$newTotal)*100, 2) : 0;

    /* Upsert: unique on (regno, date, hour) */
    $sql = "INSERT INTO student_attendance (regno, date, hour, status, attended, total, attendance_percent)
            VALUES ('$regno','$date',$hour,'$status',$newAttended,$newTotal,$newPct)
            ON DUPLICATE KEY UPDATE
                status=VALUES(status),
                attended=VALUES(attended),
                total=VALUES(total),
                attendance_percent=VALUES(attendance_percent)";

    if ($conn->query($sql)) {
        echo json_encode(['success'=>true,'status'=>$status,'pct'=>$newPct]);
    } else {
        echo json_encode(['success'=>false,'error'=>$conn->error]);
    }
    exit();
}

/* ── AJAX: LOAD STUDENTS ──────────────────────────────────────── */
if (isset($_GET['load_students'])) {
    header('Content-Type: application/json');

    $class_id = (int)$_GET['class_id'];
    $date     = $conn->real_escape_string($_GET['att_date'] ?? date('Y-m-d'));
    $hour     = (int)($_GET['hour'] ?? 1);

    $students = [];
    $res = $conn->query(
        "SELECT s.student_id, s.reg_no, CONCAT(s.first_name,' ',s.last_name) AS name
         FROM students s WHERE s.class_id=$class_id ORDER BY s.reg_no");
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $rn = $conn->real_escape_string($row['reg_no']);
            $attRes = $conn->query(
                "SELECT status FROM student_attendance
                 WHERE regno='$rn' AND date='$date' AND hour=$hour LIMIT 1");
            $attRow = $attRes ? $attRes->fetch_assoc() : null;
            $row['today_status'] = $attRow['status'] ?? 'not_marked';
            $students[] = $row;
        }
    }
    echo json_encode(['students'=>$students]);
    exit();
}

/* ── PAGE RENDER ─────────────────────────────────────────────── */
$departments = [];
$res = $conn->query("SELECT DISTINCT department FROM classes ORDER BY department");
if ($res) while ($r = $res->fetch_assoc()) $departments[] = $r['department'];

$classesByDeptYear = [];
$res = $conn->query("SELECT class_id, department, year, section FROM classes ORDER BY department, year");
if ($res) while ($r = $res->fetch_assoc())
    $classesByDeptYear[$r['department']][$r['year']][] = $r;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Attendance – PPG Institute</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/feather-icons"></script>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* ── Login card ── */
        .master-wrap{display:flex;align-items:center;justify-content:center;min-height:80vh;}
        .master-card{background:#fff;border-radius:20px;padding:36px 40px;width:400px;max-width:95vw;
            box-shadow:8px 8px 24px #d1d9e6,-8px -8px 24px #fff;}
        .master-card h2{margin:0 0 6px;font-size:22px;color:#1e293b;font-weight:800;}
        .master-card p{margin:0 0 24px;color:#64748b;font-size:14px;}
        .form-row{margin-bottom:14px;}
        .form-row label{display:block;font-size:13px;font-weight:600;color:#475569;margin-bottom:6px;}
        .form-row select,
        .form-row input[type=date],
        .form-row input[type=number],
        .form-row input[type=password]  /* ✅ ADD THIS */
        {
            width:100%;
            padding:10px 14px;
            border:2px solid #e2e8f0;
            border-radius:10px;
            font-size:14px;
            outline:none;
            box-sizing:border-box;
            background:#f8fafc;
            font-family:inherit;
        }
        .form-row select:focus,.form-row input:focus{border-color:#2e3d5b;}
        .btn-enter{width:100%;padding:12px;background:#2e3d5b;color:#fff;border:none;border-radius:12px;
            font-size:15px;font-weight:700;cursor:pointer;margin-top:8px;transition:background .2s;font-family:inherit;}
        .btn-enter:hover{background:#1e2f58;}
        /* ── Attendance view ── */
        #attView{display:none;}
        .att-topbar{display:flex;align-items:center;gap:14px;margin-bottom:20px;flex-wrap:wrap;}
        .att-topbar h2{margin:0;font-size:20px;color:#1e293b;font-weight:700;}
        .badge{background:#e8edf7;color:#2e3d5b;border-radius:8px;padding:4px 12px;font-size:13px;font-weight:600;}
        .btn-back{background:#f1f4f9;border:none;border-radius:10px;padding:8px 16px;cursor:pointer;
            font-weight:600;display:flex;align-items:center;gap:6px;color:#475569;font-family:inherit;}
        .summary-row{display:flex;gap:14px;margin-bottom:18px;flex-wrap:wrap;}
        .sum-pill{padding:6px 18px;border-radius:20px;font-weight:700;font-size:14px;}
        .sum-t{background:#e0e7ff;color:#3730a3;}
        .sum-p{background:#dcfce7;color:#166534;}
        .sum-a{background:#fee2e2;color:#991b1b;}
        /* ── Student cards ── */
        .stu-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(290px,1fr));gap:12px;}
        .stu-card{background:#fff;border-radius:14px;padding:14px 18px;
            display:flex;align-items:center;justify-content:space-between;
            box-shadow:4px 4px 12px #d1d9e6,-4px -4px 12px #fff;
            border-left:5px solid #e2e8f0;transition:border-color .2s;}
        .stu-card.present{border-left-color:#22c55e;background:#f0fdf4;}
        .stu-card.absent {border-left-color:#ef4444;background:#fef2f2;}
        .stu-reg{font-size:12px;color:#64748b;}
        .stu-name{font-size:15px;font-weight:700;color:#1e293b;margin-top:2px;}
        .att-btns{display:flex;gap:8px;}
        .btn-p{padding:7px 14px;border:none;border-radius:8px;background:#22c55e;color:#fff;
            font-weight:700;cursor:pointer;font-size:13px;font-family:inherit;}
        .btn-a{padding:7px 14px;border:none;border-radius:8px;background:#ef4444;color:#fff;
            font-weight:700;cursor:pointer;font-size:13px;font-family:inherit;}
        .loading{color:#94a3b8;text-align:center;padding:40px;font-size:15px;}
    </style>
</head>
<body>
<div class="app-container">
    <main class="main-content" style="padding:24px;">
        <a href="faculty_attendance.php" style="display:inline-flex;align-items:center;gap:6px;color:#64748b;text-decoration:none;font-size:14px;margin-bottom:20px;">
            <i data-feather="arrow-left" style="width:16px;height:16px;"></i> Back to Attendance Entry
        </a>

        <!-- LOGIN PANEL (no subject field) -->
        <div id="loginView" class="master-wrap">
            <div class="master-card">
                <h2>🏫 Master Attendance</h2>
                <p>Select department, year, section and hour to mark attendance.</p>

                <div class="form-row">
                    <label>Department</label>
                    <select id="selDept" onchange="loadYears()">
                        <option value="">-- Select Department --</option>
                        <?php foreach ($departments as $d): ?>
                            <option value="<?= htmlspecialchars($d) ?>"><?= htmlspecialchars($d) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-row">
                    <label>Year</label>
                    <select id="selYear" onchange="loadSections()">
                        <option value="">-- Select Year --</option>
                    </select>
                </div>

                <div class="form-row" id="sectionRow" style="display:none;">
                    <label>Section / Class</label>
                    <select id="selClass">
                        <option value="">-- Select Section --</option>
                    </select>
                </div>

                <div class="form-row">
                    <label>Hour</label>
                    <select id="selHour">
                        <option value="1">Hour 1</option>
                        <option value="2">Hour 2</option>
                        <option value="3">Hour 3</option>
                        <option value="4">Hour 4</option>
                        <option value="5">Hour 5</option>
                        <option value="6">Hour 6</option>
                        <option value="7">Hour 7</option>
                        <option value="8">Hour 8</option>
                    </select>
                </div>

                <div class="form-row">
                    <label>Attendance Date</label>
                    <input type="date" id="attDate" value="<?= date('Y-m-d') ?>">
                </div>
                <div class="form-row">
                    <label>Password</label>
                    <div style="position:relative;">
                        <input type="password" id="classPassword" placeholder="Enter class password">
                        <span onclick="togglePass()" style="
                            position:absolute;
                            right:12px;
                            top:50%;
                            transform:translateY(-50%);
                            cursor:pointer;
                            font-size:13px;
                            color:#64748b;">👁</span>
                    </div>
                </div>

                <button class="btn-enter" onclick="enterClass()">Enter Class →</button>
            </div>
        </div>

        <!-- ATTENDANCE VIEW -->
        <div id="attView">
            <div class="att-topbar">
                <button class="btn-back" onclick="goBack()">
                    <i data-feather="arrow-left" style="width:16px;height:16px;"></i> Back
                </button>
                <h2 id="attTitle">Class Attendance</h2>
                <span class="badge" id="attDateBadge"></span>
                <span class="badge" id="attHourBadge"></span>
            </div>
            <div class="summary-row">
                <span class="sum-pill sum-t" id="sumT">Total: 0</span>
                <span class="sum-pill sum-p" id="sumP">Present: 0</span>
                <span class="sum-pill sum-a" id="sumA">Absent: 0</span>
            </div>
            <div id="stuGrid" class="stu-grid"><p class="loading">Loading students…</p></div>
        </div>
    </main>
</div>

<script>
const CD = <?php echo json_encode($classesByDeptYear, JSON_UNESCAPED_UNICODE); ?>;
let currentClassId = null;
let currentHour    = 1;
let currentDate    = '';
let statuses       = {}; // regno -> status

function loadYears() {
    const dept = document.getElementById('selDept').value;
    const sel  = document.getElementById('selYear');
    sel.innerHTML = '<option value="">-- Select Year --</option>';
    document.getElementById('sectionRow').style.display = 'none';
    if (dept && CD[dept]) {
        Object.keys(CD[dept]).sort().forEach(yr => {
            sel.innerHTML += `<option value="${yr}">Year ${yr}</option>`;
        });
    }
}

function loadSections() {
    const dept = document.getElementById('selDept').value;
    const yr   = document.getElementById('selYear').value;
    const sel  = document.getElementById('selClass');
    sel.innerHTML = '<option value="">-- Select Section --</option>';
    document.getElementById('sectionRow').style.display = 'none';
    if (dept && yr && CD[dept]?.[yr]) {
        CD[dept][yr].forEach(c => {
            sel.innerHTML += `<option value="${c.class_id}">Section ${c.section}</option>`;
        });
        document.getElementById('sectionRow').style.display = '';
    }
}
function togglePass() {
    const inp = document.getElementById('classPassword');
    inp.type = inp.type === 'password' ? 'text' : 'password';
}

function enterClass() {
    const dept    = document.getElementById('selDept').value;
    const yr      = document.getElementById('selYear').value;
    const classId = document.getElementById('selClass').value;
    const hour    = document.getElementById('selHour').value;
    const date    = document.getElementById('attDate').value;
    const password= document.getElementById('classPassword').value;

    if (!dept || !yr || !classId || !date || !password) {
        alert('Please fill in all fields.');
        return;
    }

    // 🔥 VERIFY PASSWORD FROM SERVER
    fetch('master_attendance.php', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: 'verify_password=1' +
              '&class_id=' + classId +
              '&password=' + encodeURIComponent(password)
    })
    .then(res => res.json())
    .then(data => {
        if (!data.success) {
            alert('Wrong password!');
            return;
        }

        // ✅ Continue if password correct
        currentClassId = classId;
        currentHour    = parseInt(hour);
        currentDate    = date;

        document.getElementById('loginView').style.display = 'none';
        document.getElementById('attView').style.display   = 'block';

        document.getElementById('attTitle').innerText = `${dept} — Year ${yr}`;
        document.getElementById('attDateBadge').innerText = '📅 ' + date;
        document.getElementById('attHourBadge').innerText = '🕐 Hour ' + hour;

        loadStudents();
        feather.replace();
    });
}

function goBack() {
    document.getElementById('loginView').style.display = 'flex';
    document.getElementById('attView').style.display   = 'none';
    statuses = {};
}

function loadStudents() {
    document.getElementById('stuGrid').innerHTML = '<p class="loading">Loading students…</p>';
    fetch(`master_attendance.php?load_students=1&class_id=${currentClassId}&att_date=${encodeURIComponent(currentDate)}&hour=${currentHour}`)
    .then(r => r.json())
    .then(data => {
        if (!data.students?.length) {
            document.getElementById('stuGrid').innerHTML = '<p class="loading">No students found for this class.</p>';
            return;
        }
        statuses = {};
        data.students.forEach(s => statuses[s.reg_no] = s.today_status);
        renderStudents(data.students);
    })
    .catch(console.error);
}

function renderStudents(students) {
    const grid = document.getElementById('stuGrid');
    grid.innerHTML = '';
    students.forEach(stu => {
        const st   = statuses[stu.reg_no] || 'not_marked';
        const card = document.createElement('div');
        card.className = 'stu-card ' + (st === 'present' ? 'present' : st === 'absent' ? 'absent' : '');
        card.id = 'card_' + stu.reg_no;
        card.innerHTML = `
            <div>
                <div class="stu-reg">${stu.reg_no}</div>
                <div class="stu-name">${stu.name}</div>
            </div>
            <div class="att-btns">
                <button class="btn-p" onclick="markAtt('${stu.reg_no}','present')">✅ Present</button>
                <button class="btn-a" onclick="markAtt('${stu.reg_no}','absent')">❌ Absent</button>
            </div>`;
        grid.appendChild(card);
    });
    updateSummary();
}

function markAtt(regno, status) {
    fetch('master_attendance.php', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: 'mark_attendance=1' +
              '&regno='    + encodeURIComponent(regno) +
              '&status='   + encodeURIComponent(status) +
              '&att_date=' + encodeURIComponent(currentDate) +
              '&hour='     + currentHour
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            statuses[regno] = status;
            const card = document.getElementById('card_' + regno);
            if (card) { card.classList.remove('present','absent'); card.classList.add(status); }
            updateSummary();
        }
    })
    .catch(console.error);
}

function updateSummary() {
    const vals    = Object.values(statuses);
    const total   = vals.length;
    const present = vals.filter(v=>v==='present').length;
    document.getElementById('sumT').innerText = 'Total: '   + total;
    document.getElementById('sumP').innerText = 'Present: ' + present;
    document.getElementById('sumA').innerText = 'Absent: '  + (total - present);
}
</script>
<script>feather.replace();</script>
</body>
</html>
