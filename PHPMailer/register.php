<?php
require 'path-to-phpmailer/PHPMailerAutoload.php'; // Adjust the path to PHPMailer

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
    // ... Your existing code for registration ...

    if ($result) {
        // Successfully inserted
        // Send a confirmation email
        $mail = new PHPMailer;

        // Configure email server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.example.com'; // Your SMTP server
        $mail->SMTPAuth = true;
        $mail->Username = 'your@example.com'; // Your SMTP username
        $mail->Password = 'your-password'; // Your SMTP password
        $mail->SMTPSecure = 'tls'; // Use 'ssl' or 'tls'
        $mail->Port = 587; // Port number

        $mail->setFrom('your@example.com', 'Your Name');
        $mail->addAddress($email); // The recipient's email address
        $mail->isHTML(true);

        $mail->Subject = 'Registration Confirmation';
        $mail->Body = 'Congratulations! You are now registered.';

        if ($mail->send()) {
            echo '<script>
                setTimeout(function() {
                    window.location.href = "fpreg.html"; // Redirect to fpreg.html
                }, 20); // Adjust the timeout as needed
            </script>';
            exit(); // Exit the PHP script
        } else {
            echo 'Error sending email: ' . $mail->ErrorInfo;
        }
    } else {
        // Failed to insert
        echo "Error: " . mysqli_error($conn);
    }
    
// ...

}

// Close the database connection
mysqli_close($conn);
?>
