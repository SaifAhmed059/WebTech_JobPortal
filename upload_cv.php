<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['cv']) && $_FILES['cv']['error'] == 0) {
        $allowed = ['pdf' => 'application/pdf'];
        $file_type = $_FILES['cv']['type'];
        $file_ext = pathinfo($_FILES['cv']['name'], PATHINFO_EXTENSION);

        if (!array_key_exists($file_ext, $allowed) || $allowed[$file_ext] != $file_type) {
            die("Only PDF files are allowed.");
        }

        $upload_dir = "uploads/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_name = "cv_" . $user_id . "_" . time() . ".pdf";
        $file_path = $upload_dir . $file_name;

        if (move_uploaded_file($_FILES['cv']['tmp_name'], $file_path)) {
            // Insert resume path into applications table if not already exists
            $check = $conn->prepare("SELECT id FROM applications WHERE seeker_id = ?");
            $check->bind_param("i", $user_id);
            $check->execute();
            $check->store_result();

            if ($check->num_rows == 0) {
                $insert = $conn->prepare("INSERT INTO applications (seeker_id, resume) VALUES (?, ?)");
                $insert->bind_param("is", $user_id, $file_path);
                $insert->execute();
            }

            header("Location: dashboard/seeker.php?upload=success");
            exit();
        } else {
            echo "Failed to upload CV.";
        }
    } else {
        echo "No file uploaded or an error occurred.";
    }
}
?>
