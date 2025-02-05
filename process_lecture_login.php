<?php
session_start(); // Start a session to store user data

$servername = "localhost"; // Replace with your database server name
$username = "root"; // Replace with your database username
$password = ""; // Replace with your database password
$dbname = "bio"; // Replace with your database name

// Create a connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check the connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Validate and sanitize data if necessary
    // ...

    // Check if the email, password, and role match the database
    $sql = "SELECT * FROM lecture WHERE email = '$email' AND role = '$role'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $stored_password = $row['password'];

        if (password_verify($password, $stored_password)) {
            // Passwords match, user is authenticated
            $_SESSION['lecture_name'] = $row['initial_with_name']; // Store the lecturer's name in the session

            if ($role === 'lecture') {
                // Redirect to lecture dashboard or page
                header("Location: Lecturerindex.html");
                exit();
            } elseif ($role === 'cordinator') {
                // Redirect to coordinator dashboard or page
                header("Location: Cordinator\cordinatorindex.html");
                exit();
            }
        } else {
            // Password does not match
            echo "Incorrect password";
        }
    } else {
        // User not found or role mismatch
        echo "Invalid credentials";
    }
}

// Close the database connection
mysqli_close($conn);
?>
