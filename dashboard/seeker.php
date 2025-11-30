<?php
include '../includes/auth.php';
include '../includes/db.php';

$user_id = $_SESSION['user_id'];

// Handle CV upload message
$upload_msg = '';
if (isset($_GET['upload']) && $_GET['upload'] === 'success') {
    $upload_msg = "<p style='color:green;'>CV uploaded successfully!</p>";
}

// Fetch jobs
$jobs_sql = "SELECT * FROM jobs WHERE status='approved' ORDER BY created_at DESC";
$jobs_result = $conn->query($jobs_sql);

// Check if CV exists for this user
$cv_sql = "SELECT resume FROM applications WHERE seeker_id = ? LIMIT 1";
$cv_stmt = $conn->prepare($cv_sql);
$cv_stmt->bind_param("i", $user_id);
$cv_stmt->execute();
$cv_stmt->store_result();
$cv_exists = $cv_stmt->num_rows > 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Job Seeker Dashboard</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f4f6f8;
      margin: 0;
      padding: 40px;
      position: relative;
    }

    h1 {
      text-align: center;
      color: #2c3e50;
      margin-bottom: 10px;
    }

    p {
      text-align: center;
      color: #555;
    }

    h3, h2 {
      color: #2c3e50;
    }

    .upload-section, .jobs-section {
      max-width: 800px;
      margin: 30px auto;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.05);
    }

    .job {
      border: 1px solid #ddd;
      border-left: 5px solid #2980b9;
      padding: 20px;
      border-radius: 8px;
      margin-bottom: 20px;
      background: #fff;
      transition: box-shadow 0.3s ease;
    }

    .job:hover {
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .btn {
      padding: 10px 20px;
      background-color: #2980b9;
      color: #fff;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
      transition: background 0.3s ease;
      text-decoration: none;
      display: inline-block;
    }

    .btn:hover {
      background-color: #1f6390;
    }

    .btn-danger {
      background-color: #e74c3c;
    }

    .btn-danger:hover {
      background-color: #c0392b;
    }

    .exit-btn {
      position: absolute;
      top: 40px;
      right: 40px;
    }

    input[type="file"] {
      margin: 10px 0;
    }

    form {
      margin-top: 10px;
    }
  </style>
</head>
<body>

  <!-- Exit Button -->
  <a href="../login.php" class="btn btn-danger exit-btn">Logout</a>

  <h1>Job Seeker Dashboard</h1>
  <p>Welcome, Job Seeker!</p>

  <div class="upload-section">
    <h3>Upload Your CV (PDF only):</h3>
    <?php echo $upload_msg; ?>
    <?php if (!$cv_exists): ?>
      <form method="POST" action="../upload_cv.php" enctype="multipart/form-data">
        <input type="file" name="cv" accept="application/pdf" required><br>
        <button type="submit" class="btn">Upload CV</button>
      </form>
    <?php else: ?>
      <p style='color:green; text-align:center;'>CV already uploaded. You can apply for jobs below.</p>
    <?php endif; ?>
  </div>

  <div class="jobs-section">
    <h2>Available Jobs</h2>
    <?php if ($jobs_result->num_rows > 0):
      while ($job = $jobs_result->fetch_assoc()): ?>
        <div class="job">
          <h3><?= htmlspecialchars($job['title']); ?></h3>
          <p><strong>Location:</strong> <?= htmlspecialchars($job['location']); ?></p>
          <p><strong>Salary:</strong> <?= htmlspecialchars($job['salary']); ?></p>
          <p><?= nl2br(htmlspecialchars($job['description'])); ?></p>
          <?php if ($cv_exists): ?>
            <form method="POST" action="apply.php" onsubmit="return confirm('Are you sure you want to apply?');">
              <input type="hidden" name="job_id" value="<?= $job['id']; ?>">
              <button type="submit" class="btn">Apply</button>
            </form>
          <?php else: ?>
            <p style='color:red;'>Upload your CV to apply for jobs.</p>
          <?php endif; ?>
        </div>
    <?php endwhile; else: ?>
      <p>No job postings available right now.</p>
    <?php endif; ?>
  </div>

</body>
</html>
