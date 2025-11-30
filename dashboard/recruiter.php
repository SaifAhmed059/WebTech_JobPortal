<?php
session_start();
include '../includes/auth.php';
include '../includes/db.php';

$recruiter_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Recruiter Dashboard</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f4f6f8;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 1000px;
      margin: 40px auto;
      padding: 20px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .nav {
      display: flex;
      justify-content: flex-start;
      gap: 20px;
      background-color: #4CAF50;
      padding: 15px 25px;
      border-radius: 8px;
      margin-bottom: 30px;
    }

    .nav a {
      color: #fff;
      text-decoration: none;
      font-weight: 600;
      transition: color 0.3s;
    }

    .nav a:hover {
      color: #d4f5d0;
    }

    h1 {
      color: #333;
      margin-bottom: 10px;
    }

    p {
      color: #555;
      margin-bottom: 25px;
    }

    .job {
      background: #fafafa;
      border: 1px solid #ddd;
      border-left: 5px solid #4CAF50;
      padding: 20px;
      margin-bottom: 20px;
      border-radius: 8px;
      transition: box-shadow 0.3s;
    }

    .job:hover {
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .job h3 {
      margin: 0 0 10px;
      color: #333;
    }

    .job p {
      margin: 5px 0;
      color: #555;
    }

    .btn {
      display: inline-block;
      padding: 8px 16px;
      margin-top: 10px;
      background-color: #4CAF50;
      color: #fff;
      border: none;
      border-radius: 5px;
      font-size: 0.95rem;
      cursor: pointer;
      text-decoration: none;
      transition: background-color 0.3s;
    }

    .btn:hover {
      background-color: #45a049;
    }

    .btn-warning {
      background-color: #ff9800;
    }

    .btn-warning:hover {
      background-color: #e68900;
    }

    .btn-danger {
      background-color: #f44336;
    }

    .btn-danger:hover {
      background-color: #d32f2f;
    }

    .btn-small {
      padding: 6px 12px;
      font-size: 0.85rem;
    }
  </style>
</head>
<body>

  <div class="container">
    <div class="nav">
      <a href="post_job.php">Post Job</a>
      <a href="recruiter.php">View Applications</a>
      <a href="../login.php">Logout</a>
    </div>

    <h1>Recruiter Dashboard</h1>
    <p>Welcome, Recruiter! Here are your posted jobs:</p>

    <?php
    $sql = "SELECT * FROM jobs WHERE recruiter_id = ? ORDER BY created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $recruiter_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0):
      while ($job = $result->fetch_assoc()): ?>
        <div class="job">
          <h3><?= htmlspecialchars($job['title']); ?></h3>
          <p><strong>Location:</strong> <?= htmlspecialchars($job['location']); ?></p>
          <p><strong>Salary:</strong> <?= htmlspecialchars($job['salary']); ?></p>
          <p><?= nl2br(htmlspecialchars($job['description'])); ?></p>

          <a href="edit_job.php?id=<?= $job['id'] ?>" class="btn btn-warning btn-small">Edit</a>
          <a href="delete_job.php?id=<?= $job['id'] ?>" class="btn btn-danger btn-small"
             onclick="return confirm('Are you sure you want to delete this job?');">Delete</a>
        </div>
    <?php endwhile; else: ?>
      <p>You haven’t posted any jobs yet.</p>
    <?php endif; ?>
  </div>

</body>
</html>
