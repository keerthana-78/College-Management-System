<?php
session_start();

$conn = new mysqli("localhost","root","","studentdb",3307);

$regno = $_SESSION['regno'];

$studentQuery = "SELECT department, year FROM student_details WHERE regno='$regno'";
$result = $conn->query($studentQuery);
$student = $result->fetch_assoc();

$department = $student['department'];
$year = $student['year'];

$sql = "SELECT exam_name, subject_code, subject_name, exam_date,
        CONCAT(TIME_FORMAT(start_time, '%h:%i %p'), ' - ', TIME_FORMAT(end_time, '%h:%i %p')) AS exam_time,
        COALESCE(hall, 'Main Exam Hall') AS hall
        FROM exam_timetable
        WHERE (department = '$department' OR department IN (SELECT dept_short FROM departments WHERE dept_name = '$department'))
          AND year = '$year' 
          AND status = 'Published'
        ORDER BY exam_date, start_time";

$result = $conn->query($sql);

$data = [];

if ($result) {
    while($row = $result->fetch_assoc()){
        $dt = new DateTime($row['exam_date']);
        $dateStr = $dt->format('d-M-Y') . ' (' . $dt->format('D') . ')';
        $subDisplay = !empty($row['subject_code']) ? $row['subject_code'] . ' - ' . $row['subject_name'] : $row['subject_name'];
        
        $data[] = [
            "exam_name" => $row['exam_name'],
            "subject" => $subDisplay,
            "exam_date" => $dateStr,
            "exam_time" => $row['exam_time'],
            "hall" => $row['hall']
        ];
    }
}

echo json_encode($data);
?>