<?php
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
    $lecture_id = $_POST['lecture_id'];
    $role = $_POST['role'];
    $initial_with_name = $_POST['initial_with_name'];
    $DOB = $_POST['DOB'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash the password for security

    // Validate and sanitize data if necessary
    // ...

    // Check if the email domain is valid
    $allowed_domain = "@saegis.ac.lk";
    if (substr($email, -strlen($allowed_domain)) !== $allowed_domain) {
        echo "Please enter a valid @saegis.ac.lk email address";
        exit();
    }

    // Insert data into the database
    $sql = "INSERT INTO lecture (lecture_id, role, initial_with_name, DOB, gender, email, password)
            VALUES ('$lecture_id', '$role', '$initial_with_name', '$DOB', '$gender', '$email', '$password')";

    // Execute the query
    $result = mysqli_query($conn, $sql);

    if ($result) {
        // Successfully inserted
        header("Location: lecturelogin.html"); // Redirect to lecturelogin.html
        exit();
    } else {
        // Failed to insert
        echo "Error: " . mysqli_error($conn);
    }
}

// Close the database connection
mysqli_close($conn);
?>
