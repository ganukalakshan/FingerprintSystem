<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bio";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$lecture_id = isset($_GET['lecture_id']) ? $_GET['lecture_id'] : '';

if (!empty($lecture_id)) {
    $sql = "SELECT * FROM medical WHERE lecture_id = '$lecture_id'";
    $result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Medical Submissions</title>
    <link rel="stylesheet" type="text/css" href="styley.css">
</head>
<body>
<a href="MedicalSubmission.html" class="back-button">Medical Submission Form</a>
    
    <form action="view_submissions.php" method="get">
        <label for="lecture_id">Enter Lecture ID:</label>
        <input type="text" name="lecture_id" required>
        <input type="submit" value="View Submissions">
    </form>
    
    <?php if (!empty($lecture_id) && $result->num_rows > 0): ?>
        <table>
            <tr>
                <th>Reference No</th>
                <th>Student ID</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Date of Submission</th>
                <th>Approved By</th>
                <th>Status</th>
                <th>Remark</th>
            </tr>
            
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['reference_no'] ?></td>
                    <td><?= $row['student_id'] ?></td>
                    <td><?= $row['start_date'] ?></td>
                    <td><?= $row['end_date'] ?></td>
                    <td><?= $row['date_of_submission'] ?></td>
                    <td><?= $row['lecture_id'] ?></td>
                    <td><?= $row['status'] ?></td>
                    <td><?= $row['remark'] ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php elseif (!empty($lecture_id) && $result->num_rows == 0): ?>
        <p>No submissions found for the provided lecture ID.</p>
    <?php endif; ?>
    
</body>
</html>


<?php
$conn->close();
?>
