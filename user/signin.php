<?php
include("../includes/config.php");
include("../includes/auth.php");

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $conn->real_escape_string($_POST['email']);
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        $_SESSION['user_logged_in'] = true;
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid Email or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Login</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1557683316-973673baf926?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Inter', sans-serif;
    }

    .container {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 1rem;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
      width: 100%;
      max-width: 450px;
      padding: 2.5rem;
      transform: translateY(0);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .container:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
    }

    .input-group {
      position: relative;
      margin-bottom: 1.5rem;
    }

    .input-group input {
      padding-right: 3rem;
      transition: border-color 0.5rem ease;
    }

    .input-group i {
      position: absolute;
      right: 1rem;
      top: 50%;
      transform: translateY(-50%);
      color: #6b7280;
      cursor: pointer;
    }

    .btn-primary {
      background: linear-gradient(45deg, #3b82f6, #60a5fa);
      transition: background 0.3s ease, transform 0.2s ease;
    }

    .btn-primary:hover {
      background: linear-gradient(45deg, #2563eb, #3b82f6);
      transform: translateY(-2px);
    }

    .btn-secondary {
      background: linear-gradient(45deg, #6b7280, #9ca3af);
      transition: background 0.3s ease, transform 0.2s ease;
    }

    .btn-secondary:hover {
      background: linear-gradient(45deg, #4b5563, #6b7280);
      transform: translateY(-2px);
    }

    .message {
      animation: fadeIn 0.5s ease-in-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .error {
      background-color: #fee2e2;
      color: #dc2626;
    }

    .success {
      background-color: #dcfce7;
      color: #16a34a;
    }
  </style>
</head>
<body>
  <div class="container mx-auto">
    <h2 class="text-3xl font-bold text-center text-gray-800 mb-6">Welcome Back</h2>

    <?php if ($success) echo "<p class='message success p-3 rounded-lg mb-4'>$success</p>"; ?>
    <?php if ($error) echo "<p class='message error p-3 rounded-lg mb-4'>$error</p>"; ?>

    <form method="post">
      <div class="input-group">
        <input type="email" name="email" placeholder="Email Address" required
               class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        <i class="fas fa-envelope"></i>
      </div>

      <div class="input-group">
        <input type="password" name="password" id="password" placeholder="Password" required
               class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        <i class="fas fa-eye toggle-password"></i>
      </div>

      <button type="submit" class="w-full btn-primary text-white py-3 rounded-lg font-semibold text-lg">
        Login
      </button>
    </form>

    <div class="text-center mt-4">
      <p class="text-gray-600">Don't have an account? 
        <a href="signup.php" class="text-blue-600 hover:underline font-medium">Sign Up Here</a>
      </p>

      <a href="../index.php"><button type="button" class="back-button"><i class="fas fa-home mr-2"></i>Back to Home</button></a>
    </div>
  </div>

  <script>
    document.querySelectorAll('.toggle-password').forEach(icon => {
      icon.addEventListener('click', () => {
        const input = icon.previousElementSibling;
        input.type = input.type === 'password' ? 'text' : 'password';
        icon.classList.toggle('fa-eye');
        icon.classList.toggle('fa-eye-slash');
      });
    });
  </script>
</body>
</html>