<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bio";

// Create connection
$connection = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

// Retrieve session data from the Session table
$sql = "SELECT * FROM Session";
$result = $connection->query($sql);

$sessions = [];
while ($row = $result->fetch_assoc()) {
    $sessions[] = $row;
}

echo json_encode($sessions);

$connection->close();
?>
