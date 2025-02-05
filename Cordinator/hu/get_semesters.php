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

// Fetch semesters from the database
$sql = "SELECT DISTINCT semester FROM module";
$result = $conn->query($sql);

$semesters = array();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $semesters[] = $row["semester"];
    }
}

$conn->close();

// Send the semesters as JSON response
header("Content-Type: application/json");
echo json_encode($semesters);
?>
