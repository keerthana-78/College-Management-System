<?php

$conn = new mysqli("localhost","root","","studentdb",3307);

$sql = "SELECT * FROM class_timetable";
$result = $conn->query($sql);

$data = [];

while($row = $result->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);

?>