<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Register</title>
  <style>
    html, body {
      height: 100%;
      margin: 0;
      padding: 0;
      background: #f0f8ff;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .register-box {
      background: #fff;
      padding: 40px 50px;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      max-width: 400px;
      width: 100%;
      text-align: center;
    }

    .register-box h2 {
      margin-bottom: 30px;
      color: #2c3e50;
    }

    label {
      font-weight: 600;
      color: #34495e;
      display: block;
      margin-bottom: 6px;
      text-align: left;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"],
    select {
      width: 100%;
      padding: 10px 12px;
      margin-bottom: 5px;
      border: 1.5px solid #3498db;
      border-radius: 8px;
      font-size: 1rem;
      box-sizing: border-box;
      transition: border-color 0.3s ease;
    }

    input:focus,
    select:focus {
      border-color: #2980b9;
      outline: none;
      box-shadow: 0 0 8px rgba(41, 128, 185, 0.3);
    }

    .error {
      color: red;
      font-size: 0.9rem;
      margin-bottom: 10px;
      display: none;
      text-align: left;
    }

    button {
      width: 100%;
      padding: 12px 0;
      background-color: #2980b9;
      border: none;
      border-radius: 8px;
      color: white;
      font-weight: 600;
      font-size: 1.1rem;
      cursor: pointer;
      margin-top: 10px;
      transition: background-color 0.3s ease;
    }

    button:hover {
      background-color: #1c5980;
    }

    .homepage-btn {
      display: inline-block;
      margin-top: 15px;
      text-decoration: none;
      background: #27ae60;
      padding: 12px 20px;
      border-radius: 8px;
      color: #fff;
      font-weight: 600;
      transition: background 0.3s ease;
    }

    .homepage-btn:hover {
      background: #1e8449;
    }
  </style>
</head>
<body>
  <div class="register-box">
    <h2>Create an Account</h2>
    <form id="registerForm" method="POST" action="register_process.php">
      <label for="name">Name:</label>
      <input type="text" id="name" name="name" />
      <div id="nameError" class="error">Please enter your name.</div>

      <label for="email">Email:</label>
      <input type="email" id="email" name="email" />
      <div id="emailError" class="error">Please enter your email.</div>

      <label for="password">Password:</label>
      <input type="password" id="password" name="password" />
      <div id="passwordError" class="error">Please enter your password.</div>

      <label for="role">Role:</label>
      <select id="role" name="role">
        <option value="">-- Select Role --</option>
        <option value="seeker">Job Seeker</option>
        <option value="recruiter">Recruiter</option>
        <option value="admin">Admin</option>
      </select>
      <div id="roleError" class="error">Please select a role.</div>

      <button type="submit">Register</button>
    </form>

    <!-- Homepage button BELOW the form -->
    <a href="/Jobportal_Assignment/index.php" class="homepage-btn">Homepage</a>
  </div>

  <script>
    const form = document.getElementById('registerForm');
    const name = document.getElementById('name');
    const email = document.getElementById('email');
    const password = document.getElementById('password');
    const role = document.getElementById('role');

    const nameError = document.getElementById('nameError');
    const emailError = document.getElementById('emailError');
    const passwordError = document.getElementById('passwordError');
    const roleError = document.getElementById('roleError');

    form.addEventListener('submit', function(e) {
      let valid = true;

      if (name.value.trim() === '') {
        nameError.style.display = 'block';
        valid = false;
      } else {
        nameError.style.display = 'none';
      }

      if (email.value.trim() === '') {
        emailError.style.display = 'block';
        valid = false;
      } else {
        emailError.style.display = 'none';
      }

      if (password.value.trim() === '') {
        passwordError.style.display = 'block';
        valid = false;
      } else {
        passwordError.style.display = 'none';
      }

      if (role.value.trim() === '') {
        roleError.style.display = 'block';
        valid = false;
      } else {
        roleError.style.display = 'none';
      }

      if (!valid) {
        e.preventDefault();
      }
    });
  </script>
</body>
</html>
