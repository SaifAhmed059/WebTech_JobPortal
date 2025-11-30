<?php
include '../includes/db.php';
include '../includes/auth.php';

if (!isset($_POST['job_id'])) {
    echo "<p style='color: red;'>Invalid job selection.</p>";
    echo "<a href='seeker.php'>Back to Dashboard</a>";
    exit();
}

$job_id = $_POST['job_id'];
$seeker_id = $_SESSION['user_id'];

// Check if CV is uploaded
$resume_check_sql = "SELECT resume FROM applications WHERE seeker_id = ? LIMIT 1";
$resume_stmt = $conn->prepare($resume_check_sql);
$resume_stmt->bind_param("i", $seeker_id);
$resume_stmt->execute();
$resume_result = $resume_stmt->get_result();
$resume_row = $resume_result->fetch_assoc();

if (!$resume_row || empty($resume_row['resume'])) {
    echo "<p style='color: red;'>You must upload your CV before applying.</p>";
    echo "<a href='seeker.php'>Back to Dashboard</a>";
    exit();
}

$resume_path = $resume_row['resume'];

// Prevent duplicate application for same job
$check_sql = "SELECT * FROM applications WHERE seeker_id = ? AND job_id = ?";
$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("ii", $seeker_id, $job_id);
$check_stmt->execute();
$check_stmt->store_result();

if ($check_stmt->num_rows > 0) {
    echo "<p style='color: orange;'>You have already applied for this job.</p>";
    echo "<a href='seeker.php'>Back to Dashboard</a>";
    exit();
}

// Insert the application
$insert_sql = "INSERT INTO applications (job_id, seeker_id, resume) VALUES (?, ?, ?)";
$insert_stmt = $conn->prepare($insert_sql);
$insert_stmt->bind_param("iis", $job_id, $seeker_id, $resume_path);

if ($insert_stmt->execute()) {
    echo "<p style='color: green;'>Apply done successfully!</p>";
} else {
    echo "<p style='color: red;'>Error applying for the job. Please try again.</p>";
}

echo "<br><br><a href='seeker.php'>Back to Dashboard</a>";
?>
