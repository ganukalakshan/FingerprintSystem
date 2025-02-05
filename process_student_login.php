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
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Validate and sanitize data if necessary
    // ...

    // Check if the email and password match the database
    $sql = "SELECT * FROM student WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $stored_password = $row['password'];

        if (password_verify($password, $stored_password)) {
            // Passwords match, user is authenticated
            // You can set session variables here if needed

            // Redirect to a dashboard or other page after successful login
            header("Location: Student\Studentindex.html"); // Replace with your desired page
            exit();
        } else {
            // Password does not match
            echo "Incorrect password";
        }
    } else {
        // User not found
        echo "User not found";
    }
}

// Close the database connection
mysqli_close($conn);
?>
