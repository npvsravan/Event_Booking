<?php
include("../includes/config.php");
include("../includes/auth.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $_SESSION['admin_logged_in'] = true;
        redirect('dashboard.php');
    } else {
        $error = "Invalid Credentials";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login</title>
  <!-- Tailwind CSS CDN -->
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <!-- Font Awesome for Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Animate.css for Animations -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
  <style>
    body {
      margin: 0;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: url('https://images.unsplash.com/photo-1516321310764-9592001f5c02?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') no-repeat center center fixed;
      background-size: cover;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .container {
      background: rgba(255, 255, 255, 0.95);
      padding: 2rem;
      border-radius: 1rem;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
      width: 100%;
      max-width: 400px;
      backdrop-filter: blur(10px);
      margin: 1rem;
    }

    h2 {
      text-align: center;
      font-size: 1.8rem;
      color: #2d3748;
      margin-bottom: 1.5rem;
    }

    .form-group {
      position: relative;
      margin-bottom: 1.5rem;
    }

    .form-group input {
      width: 100%;
      padding: 0.75rem 2.5rem 0.75rem 1rem;
      border-radius: 0.5rem;
      border: 1px solid #d1d5db;
      font-size: 1rem;
      transition: border-color 0.3s, box-shadow 0.3s;
    }

    .form-group input:focus {
      outline: none;
      border-color: #4f46e5;
      box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
    }

    .form-group label {
      position: absolute;
      top: -0.6rem;
      left: 1rem;
      background: white;
      padding: 0 0.25rem;
      font-size: 0.85rem;
      color: #4b5563;
      transition: all 0.2s;
    }

    .form-group input:not(:placeholder-shown) + label {
      top: -0.6rem;
      font-size: 0.85rem;
    }

    .form-group .icon {
      position: absolute;
      top: 50%;
      right: 1rem;
      transform: translateY(-50%);
      color: #6b7280;
      font-size: 1.2rem;
    }

    .form-group .toggle-password {
      cursor: pointer;
    }

    button {
      width: 100%;
      padding: 0.75rem;
      background: linear-gradient(to right, #4f46e5, #7c3aed);
      color: white;
      border: none;
      border-radius: 0.5rem;
      font-size: 1.1rem;
      font-weight: 600;
      cursor: pointer;
      transition: transform 0.2s, background 0.3s;
    }

    button:hover {
      background: linear-gradient(to right, #4338ca, #6d28d9);
      transform: translateY(-2px);
    }

    .back-button {
      background: linear-gradient(to right, #6b7280, #4b5563);
      margin-top: 1rem;
    }

    .back-button:hover {
      background: linear-gradient(to right, #4b5563, #374151);
      transform: translateY(-2px);
    }

    .error {
      text-align: center;
      margin-bottom: 1rem;
      font-size: 0.9rem;
      padding: 0.5rem;
      border-radius: 0.5rem;
      background: #fee2e2;
      color: #991b1b;
    }

    @media (max-width: 640px) {
      .container {
        padding: 1.5rem;
        margin: 0.5rem;
      }

      h2 {
        font-size: 1.5rem;
      }

      button {
        font-size: 1rem;
      }
    }
  </style>
</head>
<body>
  <div class="container animate__animated animate__fadeIn">
    <h2 class="animate__animated animate__bounceIn"><i class="fas fa-user-shield mr-2"></i>Admin Login</h2>

    <?php if (isset($error)) echo "<p class='error animate__animated animate__shakeX'>$error</p>"; ?>

    <form method="post" id="loginForm">
      <div class="form-group">
        <input type="text" name="username" id="username" placeholder=" " required>
        <label for="username">Username</label>
        <i class="fas fa-user icon"></i>
      </div>

      <div class="form-group">
        <input type="password" name="password" id="password" placeholder=" " required>
        <label for="password">Password</label>
        <i class="fas fa-eye icon toggle-password" id="togglePassword"></i>
      </div>

      <button type="submit"><i class="fas fa-sign-in-alt mr-2"></i>Login</button>
      <a href="../index.php"><button type="button" class="back-button"><i class="fas fa-home mr-2"></i>Back to Home</button></a>
    </form>
  </div>

  <script>
    // Password visibility toggle
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    togglePassword.addEventListener('click', function() {
      const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
      passwordInput.setAttribute('type', type);
      this.classList.toggle('fa-eye');
      this.classList.toggle('fa-eye-slash');
    });

    // Client-side form validation
    const form = document.getElementById('loginForm');
    form.addEventListener('submit', function(e) {
      const username = document.getElementById('username').value.trim();
      const password = document.getElementById('password').value.trim();

      if (!username || !password) {
        e.preventDefault();
        const errorMessage = document.createElement('p');
        errorMessage.className = 'error animate__animated animate__shakeX';
        errorMessage.textContent = 'Please fill in all fields.';
        form.prepend(errorMessage);
        setTimeout(() => errorMessage.remove(), 3000);

        if (!username) {
          document.getElementById('username').style.borderColor = '#ef4444';
        }
        if (!password) {
          document.getElementById('password').style.borderColor = '#ef4444';
        }
      }
    });

    // Reset border color on input
    const inputs = document.querySelectorAll('input');
    inputs.forEach(input => {
      input.addEventListener('input', () => {
        input.style.borderColor = '#d1d5db';
      });

      // Animate on focus
      input.addEventListener('focus', () => {
        input.parentElement.classList.add('animate__animated', 'animate__pulse');
        setTimeout(() => {
          input.parentElement.classList.remove('animate__animated', 'animate__pulse');
        }, 1000);
      });
    });
  </script>
</body>
</html>