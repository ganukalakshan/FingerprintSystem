<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bio";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $session_number = $_POST['session_number'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $module_id = $_POST['module_id'];
    $lecturer_id = $_POST['lecturer_id'];

    $sql = "INSERT INTO Session (session_number, date, time, module_id, lecturer_id)
            VALUES ('$session_number', '$date', '$time', '$module_id', '$lecturer_id')";

    if ($conn->query($sql) === FALSE) {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
