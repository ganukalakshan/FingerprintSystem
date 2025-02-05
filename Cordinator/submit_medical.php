<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bio";

// Create a connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $lecture_id = $_POST['lecture_id'];

    // Retrieve the user's role from the lecture table
    $role_query = "SELECT role FROM lecture WHERE lecture_id = '$lecture_id'";
    $role_result = $conn->query($role_query);

    if ($role_result->num_rows > 0) {
        $row = $role_result->fetch_assoc();
        $user_role = $row['role'];

        // Check if the user's role is 'coordinator'
        if ($user_role == 'cordinator') {
            // Sanitize and validate input data (you should enhance this based on your needs)
            $reference_no = $_POST['reference_no'];
            $student_id = $_POST['student_id'];
            $start_date = $_POST['start_date'];
            $end_date = $_POST['end_date'];
            $date_of_submission = $_POST['date_of_submission'];
            $status = $_POST['status'];
            $remark = $_POST['remark'];

            // Insert data into the database
            $sql = "INSERT INTO medical (reference_no, student_id, start_date, end_date, date_of_submission, lecture_id, status, remark)
                    VALUES ('$reference_no', '$student_id', '$start_date', '$end_date', '$date_of_submission', '$lecture_id', '$status', '$remark')";

if ($conn->query($sql) === TRUE) {
    echo "Medical record submitted successfully";
    // Redirect to MedicalSubmission.html after successful submission
    header("Location: MedicalSubmission.html");
    exit(); // Make sure to exit after redirecting
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

        } else {
            echo "You do not have the necessary privileges to submit medical records.";
        }
    } else {
        echo "User not found or role information unavailable.";
    }
}

$conn->close();
?>
