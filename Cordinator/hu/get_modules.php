<?php
// Assuming you have a database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bio";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Assuming you have received the semester, year, and degree parameters
$semester = $_GET["semester"];
$year = $_GET["year"];
$degreeName = $_GET["degree_name"];

// Construct and execute the SQL query to fetch relevant module names
$sql = "SELECT m.module_name
        FROM module m
        JOIN degree_program dp ON m.degree_id = dp.degree_id
        WHERE m.semester = $semester
          AND m.year = $year
          AND dp.degree_name = '$degreeName'";

$result = $conn->query($sql);

$modules = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $modules[] = $row["module_name"];
    }
}

// Return the module names as JSON response
header("Content-Type: application/json");
echo json_encode($modules);

$conn->close();
?>
