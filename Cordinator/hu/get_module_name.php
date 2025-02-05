<?php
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

if (isset($_GET['module_id'])) {
    $module_id = $_GET['module_id'];

    // Query the database to retrieve the module name
    $sql = "SELECT `module_name` FROM `module` WHERE `module_id` = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $module_id);
    $stmt->execute();
    $stmt->bind_result($module_name);
    
    if ($stmt->fetch()) {
        echo $module_name;
    } else {
        echo 'Module Not Found';
    }

    $stmt->close();
} else {
    echo 'Invalid Request';
}

// Close the database connection
$conn->close();
?>
