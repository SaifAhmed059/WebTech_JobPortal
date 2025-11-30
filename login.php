<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Login</title>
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

    .login-box {
      background: #fff;
      padding: 40px 50px;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      max-width: 400px;
      width: 100%;
    }

    .login-box h2 {
      text-align: center;
      margin-bottom: 30px;
      color: #2c3e50;
    }

    label {
      font-weight: 600;
      color: #34495e;
      display: block;
      margin-bottom: 6px;
    }

    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 10px 12px;
      margin-bottom: 5px;
      border: 1.5px solid #3498db;
      border-radius: 8px;
      font-size: 1rem;
      box-sizing: border-box;
      transition: border-color 0.3s ease;
    }

    input:focus {
      border-color: #2980b9;
      outline: none;
      box-shadow: 0 0 8px rgba(41, 128, 185, 0.3);
    }

    .error {
      color: red;
      font-size: 0.9rem;
      margin-bottom: 15px;
      display: none;
    }

    button,
    .homepage-btn {
      width: 100%;
      padding: 12px 0;
      background-color: #2980b9;
      border: none;
      border-radius: 8px;
      color: white;
      font-weight: 600;
      font-size: 1.1rem;
      cursor: pointer;
      transition: background-color 0.3s ease;
      text-decoration: none;
      display: inline-block;
      text-align: center;
      margin-top: 12px;
    }

    button:hover,
    .homepage-btn:hover {
      background-color: #1c5980;
    }
  </style>
</head>
<body>
  <div class="login-box">
    <h2>Login</h2>
    <form id="loginForm" method="POST" action="login_process.php">
      <label for="email">Email:</label>
      <input type="email" id="email" name="email" />
      <div id="emailError" class="error">Please enter your email.</div>

      <label for="password">Password:</label>
      <input type="password" id="password" name="password" />
      <div id="passwordError" class="error">Please enter your password.</div>

      <button type="submit">Login</button>
    </form>

    <!-- Homepage button -->
    <a href="/Jobportal_Assignment/index.php" class="homepage-btn">Homepage</a>
  </div>

  <script>
    const form = document.getElementById('loginForm');
    const email = document.getElementById('email');
    const password = document.getElementById('password');
    const emailError = document.getElementById('emailError');
    const passwordError = document.getElementById('passwordError');

    form.addEventListener('submit', function(e) {
      let valid = true;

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

      if (!valid) {
        e.preventDefault();
      }
    });
  </script>
</body>
</html>
