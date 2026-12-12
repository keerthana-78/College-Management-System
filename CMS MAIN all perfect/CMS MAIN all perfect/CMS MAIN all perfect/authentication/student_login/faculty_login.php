<?php
session_start();

$conn = new mysqli("localhost", "root", "", "studentdb", 3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if(isset($_POST['email'])){

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role = strtoupper(trim($_POST['role']));

    // ================= COE LOGIN =================
    if($role == "COE"){

        $sql = "SELECT * FROM coe_login
                WHERE TRIM(email)='$email'
                AND TRIM(password)='$password'
                AND UPPER(TRIM(role))='COE'";

        $result = $conn->query($sql);

        if(!$result){
            die("Query Error: " . $conn->error);
        }

        if ($result->num_rows > 0) {

            $row = $result->fetch_assoc();

            $_SESSION['name']  = $row['name'];
            $_SESSION['role']  = $row['role'];
            $_SESSION['email'] = $row['email'];

            echo "<script>
            alert('COE Login Successful');
            window.location.href='../../COE/coe_dashboard/coe_dashboard.php';
            </script>";

        } else {

            echo "<script>
            alert('Invalid COE Login Credentials');
            window.location='student_login.html';
            </script>";
        }

    }

    // ================= FACULTY LOGIN =================
    else{

        $sql = "SELECT * FROM faculty_login
                WHERE TRIM(email)='$email'
                AND TRIM(password)='$password'
                AND UPPER(TRIM(role))='$role'";

        $result = $conn->query($sql);

        if(!$result){
            die("Query Error: " . $conn->error);
        }

        if ($result->num_rows > 0) {

            $row = $result->fetch_assoc();

            $_SESSION['name']  = $row['name'];
            $_SESSION['role']  = $row['role'];
            $_SESSION['email'] = $row['email'];

            echo "<script>
            alert('Faculty Login Successful');
            window.location.href='../../faculty/faculty_dashboard/faculty_dashboard.php';
            </script>";

        } else {

            echo "<script>
            alert('Invalid Faculty Login Credentials');
            window.location='student_login.html';
            </script>";
        }
    }
}

$conn->close();
?>