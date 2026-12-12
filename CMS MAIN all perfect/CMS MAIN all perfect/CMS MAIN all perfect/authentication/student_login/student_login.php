<?php
session_start();

$conn = new mysqli("localhost", "root", "", "studentdb", 3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $regno = $_POST['regno'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM student_login WHERE regno='$regno' AND password='$password'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows == 1) {

        $row = $result->fetch_assoc();
        $_SESSION['name'] = $row['name'];
        $_SESSION['regno'] = $row['regno'];

        echo "<script>
        alert('Student Login Successful');
        window.location.href='http://localhost/cms%20main%20all%20perfect/CMS%20MAIN%20all%20perfect/CMS%20MAIN%20all%20perfect/CMS%20MAIN%20all%20perfect/student/student_dashboard/student_dashboard.php';
        </script>";

    } else {

        echo "<script>
        alert('Invalid Register Number or Password');
        window.location.href='student_login.html';
        </script>";
    }
}

$conn->close();
?>