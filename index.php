<?php
session_start();
if (isset($_SESSION['user_role'])) {
    if ($_SESSION['user_role'] === 'admin') {
        header("Location: dashboard/admin.php");
    } elseif ($_SESSION['user_role'] === 'recruiter') {
        header("Location: dashboard/recruiter.php");
    } else {
        header("Location: dashboard/seeker.php");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Job Portal</title>
    <link rel="stylesheet" href="assets/css/index.css">
</head>
<body>
    <div class="hero">
        <div class="hero-content">
            <h1>Welcome to <span>Job Portal</span></h1>
            <p>Find your dream job or hire top talent easily!</p>
            <div class="buttons">
                <a href="login.php" class="btn">Login</a>
                <a href="register.php" class="btn btn-secondary">Register</a>
            </div>
        </div>
    </div>
</body>
</html>
