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

// Fetch years from the database
$sql = "SELECT DISTINCT year FROM module";
$result = $conn->query($sql);

$years = array();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $years[] = $row["year"];
    }
}

$conn->close();

// Send the years as JSON response
header("Content-Type: application/json");
echo json_encode($years);
?>
