<?php
// Replace with your database connection details
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bio";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch coordinator lecture IDs where the role is "coordinator"
$sql = "SELECT lecture_id FROM lecture WHERE role = 'cordinator'";
$result = $conn->query($sql);

$lectureIds = array();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $lectureIds[] = $row["lecture_id"];
    }
}

$conn->close();

// Send the lecture IDs as JSON response
header("Content-Type: application/json");
echo json_encode($lectureIds);
?>
