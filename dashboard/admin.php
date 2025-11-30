<?php
include '../includes/auth.php';
include '../includes/db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Dashboard</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 40px;
      background: #f0f2f5;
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
      margin-bottom: 40px;
    }

    h3 {
      color: #2c3e50;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin: 0 auto;
      background: #fff;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    th, td {
      padding: 12px 20px;
      text-align: left;
    }

    th {
      background-color: #2980b9;
      color: #fff;
    }

    tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    tr:hover {
      background-color: #f1f1f1;
    }

    a {
      text-decoration: none;
      color: #2980b9;
      font-weight: 600;
      margin: 0 5px;
    }

    a:hover {
      text-decoration: underline;
    }

    .container {
      max-width: 1000px;
      margin: 0 auto;
      position: relative;
    }

    .exit-btn {
      position: absolute;
      top: 40px;
      right: 40px;
      background-color: #e74c3c;
      color: #fff;
      padding: 10px 20px;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
      text-decoration: none;
      transition: background 0.3s ease;
    }

    .exit-btn:hover {
      background-color: #c0392b;
    }
  </style>
</head>
<body>
  <div class="container">
    <!-- Exit button -->
    <a href="../login.php" class="exit-btn">Logout</a>

    <h1>Admin Dashboard</h1>
    <p>Welcome, Admin! Here you can manage users and approve jobs.</p>

    <h3>Users</h3>
    <table>
      <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Action</th>
      </tr>
      <?php
      $result = $conn->query("SELECT * FROM users WHERE role IN ('recruiter', 'seeker')");
      while ($row = $result->fetch_assoc()) {
          echo "<tr>
              <td>".htmlspecialchars($row['name'])."</td>
              <td>".htmlspecialchars($row['email'])."</td>
              <td>".htmlspecialchars($row['role'])."</td>
              <td>
                <a href='../edit_user.php?id={$row['id']}'>Edit</a> |
                <a href='../delete_user.php?id={$row['id']}' onclick=\"return confirm('Are you sure you want to delete this user?');\">Delete</a>
              </td>
          </tr>";
      }
      ?>
    </table>
  </div>
</body>
</html>
