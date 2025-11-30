<?php
session_start();
include '../includes/auth.php';
include '../includes/db.php';

$recruiter_id = $_SESSION['user_id'];

// Get applications where job belongs to this recruiter
$sql = "
  SELECT 
    a.id AS application_id,
    a.resume,
    a.applied_at,
    a.status,
    j.title AS job_title,
    u.name AS seeker_name
  FROM applications a
  JOIN jobs j ON a.job_id = j.id
  JOIN users u ON a.seeker_id = u.id
  WHERE j.recruiter_id = ?
  ORDER BY a.applied_at DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $recruiter_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Applications</title>
  <style>
    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f0f0; padding: 20px; }
    .container { background: white; padding: 30px; border-radius: 10px; max-width: 900px; margin: auto; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    h2 { color: #2c3e50; margin-bottom: 20px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { padding: 12px; border: 1px solid #ccc; text-align: left; }
    th { background-color: #f4f4f4; }
    a.btn { padding: 6px 12px; background: #2980b9; color: white; border-radius: 5px; text-decoration: none; }
    a.btn:hover { background: #1c5980; }
  </style>
</head>
<body>
  <div class="container">
    <h2>Applications to Your Jobs</h2>

    <?php if ($result->num_rows > 0): ?>
      <table>
        <thead>
          <tr>
            <th>Job Title</th>
            <th>Applicant Name</th>
            <th>CV</th>
            <th>Status</th>
            <th>Applied On</th>
          </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><strong><?= htmlspecialchars($row['job_title']) ?></strong></td>
            <td><?= htmlspecialchars($row['seeker_name']) ?></td>
            <td>
              <a class="btn" href="../<?= htmlspecialchars($row['resume']) ?>" target="_blank">View CV</a>
            </td>
            <td><?= htmlspecialchars($row['status']) ?></td>
            <td><?= htmlspecialchars($row['applied_at']) ?></td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p>No one has applied to your jobs yet.</p>
    <?php endif; ?>
  </div>
</body>
</html>
