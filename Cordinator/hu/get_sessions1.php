<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bio";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM Session";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<tr>";
    echo "<th>Session Number</th>";
    echo "<th>Date</th>";
    echo "<th>Time</th>";
    echo "<th>Module ID</th>";
    echo "<th>Lecturer ID</th>";
    echo "</tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['session_number'] . "</td>";
        echo "<td>" . $row['date'] . "</td>";
        echo "<td>" . $row['time'] . "</td>";
        echo "<td>" . $row['module_id'] . "</td>";
        echo "<td>" . $row['lecturer_id'] . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='5'>No sessions found.</td></tr>";
}

$conn->close();
?>
