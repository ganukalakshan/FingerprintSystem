<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bio";

// Create a connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check the connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'];
    $fingerPrint1 = $_POST['fingerPrint1'];
    $fingerPrint2 = $_POST['fingerPrint2'];

    // Insert biometric data
    $biometricSql = "INSERT INTO biometric (student_id, fingerPrint1, fingerPrint2)
                     VALUES ('$student_id', '$fingerPrint1', '$fingerPrint2')";
    
    $biometricResult = mysqli_query($conn, $biometricSql);

    if ($biometricResult) {
        // Successfully inserted biometric data
        echo '<script>
                setTimeout(function() {
                    window.location.href = "studentlogin.html"; // Redirect to login.html
                }, 20); // Redirect after 2 seconds (adjust the timeout as needed)
              </script>';
    } else {
        // Failed to insert biometric data
        echo "Error inserting biometric data: " . mysqli_error($conn);
    }
}

// Close the database connection
mysqli_close($conn);
?>
