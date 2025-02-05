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
    $initial_with_name = $_POST['initial_with_name'];
    $degree_name = $_POST['degree_name']; // Get the selected degree name

    // Retrieve the corresponding degree_id from the degree_program table
    $query = "SELECT degree_id FROM degree_program WHERE degree_name = '$degree_name'";
    $result = mysqli_query($conn, $query);

    if (!$result) {
        echo "Error: " . mysqli_error($conn);
        exit();
    }

    $row = mysqli_fetch_assoc($result);
    $degree_id = $row['degree_id'];

    $batch = $_POST['batch'];
    $dob = $_POST['DOB'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash the password for security

    // Validate and sanitize data if necessary
    // ...

    $allowed_domain = "@saegis.ac.lk";
    if (substr($email, -strlen($allowed_domain)) !== $allowed_domain) {
        echo "Please enter a valid @saegis.ac.lk email address";
        exit();
    }

    // Insert data into the database
    $sql = "INSERT INTO student (student_id, initial_with_name, degree_id, batch, dob, gender, email, password)
            VALUES ('$student_id', '$initial_with_name', '$degree_id', '$batch', '$dob', '$gender', '$email', '$password')";

    // Execute the query
    $result = mysqli_query($conn, $sql);

    // ...

    if ($result) {
        // Successfully inserted
        echo '<script>
            setTimeout(function() {
                window.location.href = "fpreg.html"; // Redirect to fpreg.html
            }, 20); // Adjust the timeout as needed
        </script>';
        exit(); // Exit the PHP script
    } else {
        // Failed to insert
        echo "Error: " . mysqli_error($conn);
    }
    
// ...

}

// Close the database connection
mysqli_close($conn);
?>
