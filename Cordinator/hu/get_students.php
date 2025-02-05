<?php
// Replace with your database connection details
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bio";

// Get the selected batch from the query parameter
$selectedBatch = $_GET["batch"];

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch roll numbers of students based on the selected batch
$sql = "SELECT roll_number FROM student WHERE batch = '$selectedBatch'";
$result = $conn->query($sql);

$rollNumbers = array();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $rollNumbers[] = $row["roll_number"];
    }
}

$conn->close();

// Send the roll numbers as JSON response
header("Content-Type: application/json");
echo json_encode($rollNumbers);
?>
