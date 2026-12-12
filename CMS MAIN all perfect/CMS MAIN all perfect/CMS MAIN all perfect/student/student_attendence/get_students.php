<?php
$conn = new mysqli("localhost", "root", "", "studentdb",3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT firstname, lastname FROM student_details";
$result = $conn->query($sql);

$students = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $students[] = $row['firstname'] . " " . $row['lastname'];
    }
}

echo json_encode($students);
$conn->close();
?>