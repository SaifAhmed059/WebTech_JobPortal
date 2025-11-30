<?php
session_start();
include '../includes/db.php'; // adjust path as needed

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $recruiter_id = $_SESSION['user_id']; // assuming session is storing recruiter id

    if (!empty($title) && !empty($description)) {
        $stmt = $conn->prepare("INSERT INTO jobs (title, description, recruiter_id, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("ssi", $title, $description, $recruiter_id);
        
        if ($stmt->execute()) {
            header("Location: recruiter.php?post=success");
            exit();
        } else {
            echo "Failed to post job.";
        }

        $stmt->close();
    } else {
        echo "Please fill all fields.";
    }
}

$conn->close();
?>




<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Post Job Centered</title>
<style>
  html, body {
    height: 100%;
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f0f8ff;
  }

  body {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
  }

  .container {
    background: #fff;
    padding: 40px 50px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    max-width: 500px;
    width: 100%;
    box-sizing: border-box;
  }

  h2 {
    text-align: center;
    color: #2c3e50;
    margin-bottom: 30px;
    font-weight: 700;
  }

  label {
    font-weight: 600;
    color: #34495e;
    display: block;
    margin-bottom: 8px;
    font-size: 1rem;
  }

  input[type="text"],
  textarea {
    width: 100%;
    padding: 10px 12px;
    border: 1.5px solid #3498db;
    border-radius: 8px;
    font-size: 1rem;
    box-sizing: border-box;
    transition: border-color 0.3s ease;
  }

  input[type="text"]:focus,
  textarea:focus {
    border-color: #2980b9;
    outline: none;
    box-shadow: 0 0 8px rgba(41, 128, 185, 0.3);
  }

  textarea {
    resize: vertical;
    min-height: 120px;
  }

  button, .back-btn {
    width: 100%;
    display: block;
    text-align: center;
    padding: 12px 0;
    background-color: #2980b9;
    border: none;
    border-radius: 8px;
    color: white;
    font-weight: 600;
    font-size: 1.1rem;
    cursor: pointer;
    margin-top: 15px;
    text-decoration: none;
    transition: background-color 0.3s ease;
  }

  button:hover, .back-btn:hover {
    background-color: #1c5980;
  }

</style>
</head>
<body>

  <div class="container">
    <h2>Post a New Job</h2>
    <form method="post" action="">
      <label for="title">Job Title</label>
      <input type="text" id="title" name="title" placeholder="Enter job title" required />

      <label for="description" style="margin-top: 20px;">Job Description</label>
      <textarea id="description" name="description" placeholder="Write job description here..." required></textarea>

      <button type="submit">Post Job</button>
    </form>

    <!-- Back button AFTER the Post Job button, same style -->
    <a href="recruiter.php" class="back-btn">← Back to Dashboard</a>
  </div>

</body>
</html>
