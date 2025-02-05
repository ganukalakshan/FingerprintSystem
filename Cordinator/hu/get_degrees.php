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

// Fetch degree names from the "degree_program" table
$sql = "SELECT degree_name FROM degree_program";
$result = $conn->query($sql);

$degrees = array();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $degrees[] = $row["degree_name"];
    }
}

$conn->close();

// Send the degree names as JSON response
header("Content-Type: application/json");
echo json_encode($degrees);
?>
