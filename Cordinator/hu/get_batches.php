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

// Fetch distinct batch values from the student table
$sql = "SELECT DISTINCT batch FROM student";
$result = $conn->query($sql);

$batches = array();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $batches[] = $row["batch"];
    }
}

$conn->close();

// Send the batch values as JSON response
header("Content-Type: application/json");
echo json_encode($batches);
?>
