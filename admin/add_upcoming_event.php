<?php
include("../includes/config.php");
include("../includes/auth.php");

if (!isLoggedInAdmin()) {
    redirect('login.php');
}

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $event_date = $_POST['event_date'];

    // Handle image upload
    $image = "";
    if (isset($_FILES['image']) && $_FILES['image']['name'] != '') {
        $targetDir = "../Uploads/";
        $imageName = time() . "_" . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $imageName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $image = $imageName;
        } else {
            $error = "Error uploading image!";
        }
    }

    if ($error == "") {
        $sql = "INSERT INTO upcoming_events (title, description, event_date, image)
                VALUES ('$title', '$description', '$event_date', '$image')";

        if ($conn->query($sql)) {
            $success = "Upcoming announcement added successfully!";
        } else {
            $error = "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Upcoming Announcement</title>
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
      flex-direction: column;
      align-items: center;
      justify-content: center;
      background: url('https://images.unsplash.com/photo-1514525253161-7a46d19cd819?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') no-repeat center center fixed;
      background-size: cover;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .container {
      background: rgba(255, 255, 255, 0.95);
      padding: 2rem;
      border-radius: 1rem;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
      width: 100%;
      max-width: 500px;
      backdrop-filter: blur(10px);
      margin: 2rem 1rem;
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

    .form-group input,
    .form-group textarea {
      width: 100%;
      padding: 0.75rem 1rem;
      border-radius: 0.5rem;
      border: 1px solid #d1d5db;
      font-size: 1rem;
      transition: border-color 0.3s, box-shadow 0.3s;
    }

    .form-group input:focus,
    .form-group textarea:focus {
      outline: none;
      border-color: #7c3aed;
      box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.1);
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

    .form-group input[type="file"] {
      padding: 0.5rem;
    }

    .image-preview {
      margin-top: 0.5rem;
      max-width: 100%;
      max-height: 200px;
      border-radius: 0.5rem;
      display: none;
      border: 1px solid #e5e7eb;
    }

    button {
      width: 100%;
      padding: 0.75rem;
      background: linear-gradient(to right, #7c3aed, #db2777);
      color: white;
      border: none;
      border-radius: 0.5rem;
      font-size: 1.1rem;
      font-weight: 600;
      cursor: pointer;
      transition: transform 0.2s, background 0.3s;
    }

    button:hover {
      background: linear-gradient(to right, #6d28d9, #be185d);
      transform: translateY(-2px);
    }

    .message {
      text-align: center;
      margin-bottom: 1rem;
      font-size: 0.9rem;
      padding: 0.5rem;
      border-radius: 0.5rem;
    }

    .success {
      background: #d1fae5;
      color: #065f46;
    }

    .error {
      background: #fee2e2;
      color: #991b1b;
    }

    .back {
      margin-top: 1.5rem;
      text-align: center;
    }

    .back a {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      background: #10b981;
      color: white;
      padding: 0.6rem 1.2rem;
      text-decoration: none;
      border-radius: 0.5rem;
      font-size: 1rem;
      font-weight: 600;
      transition: background 0.3s, transform 0.2s;
    }

    .back a:hover {
      background: #059669;
      transform: translateY(-2px);
    }

    @media (max-width: 640px) {
      .container {
        padding: 1.5rem;
        margin: 1rem;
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
    <h2 class="animate__animated animate__bounceIn"><i class="fas fa-bullhorn mr-2"></i>Add Upcoming Announcement</h2>

    <?php if ($success) echo "<p class='message success animate__animated animate__fadeIn'>$success</p>"; ?>
    <?php if ($error) echo "<p class='message error animate__animated animate__fadeIn'>$error</p>"; ?>

    <form method="post" enctype="multipart/form-data" id="announcementForm">
      <div class="form-group">
        <input type="text" name="title" id="title" placeholder=" " required>
        <label for="title">Announcement Title</label>
      </div>

      <div class="form-group">
        <textarea name="description" id="description" rows="4" placeholder=" " required></textarea>
        <label for="description">Announcement Description</label>
      </div>

      <div class="form-group">
        <input type="date" name="event_date" id="event_date" required>
        <label for="event_date">Event Date</label>
      </div>

      <div class="form-group">
        <input type="file" name="image" id="image" accept="image/*" required>
        <label for="image">Announcement Image</label>
        <img id="imagePreview" class="image-preview" alt="Image Preview">
      </div>

      <button type="submit"><i class="fas fa-plus-circle mr-2"></i>Add Announcement</button>
    </form>
  </div>

  <div class="back animate__animated animate__fadeIn">
    <a href="dashboard.php"><i class="fas fa-arrow-left mr-2"></i>Back to Dashboard</a>
  </div>

  <script>
    // Image preview functionality
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');

    imageInput.addEventListener('change', function() {
      const file = this.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
          imagePreview.src = e.target.result;
          imagePreview.style.display = 'block';
        };
        reader.readAsDataURL(file);
      } else {
        imagePreview.style.display = 'none';
      }
    });

    // Client-side form validation
    const form = document.getElementById('announcementForm');
    form.addEventListener('submit', function(e) {
      const inputs = form.querySelectorAll('input[required], textarea[required]');
      let valid = true;

      inputs.forEach(input => {
        if (!input.value.trim()) {
          valid = false;
          input.style.borderColor = '#ef4444';
          input.classList.add('animate__animated', 'animate__shakeX');
          setTimeout(() => input.classList.remove('animate__animated', 'animate__shakeX'), 1000);
        } else {
          input.style.borderColor = '#d1d5db';
        }
      });

      if (!valid) {
        e.preventDefault();
        const errorMessage = document.createElement('p');
        errorMessage.className = 'message error animate__animated animate__shakeX';
        errorMessage.textContent = 'Please fill in all required fields.';
        form.prepend(errorMessage);
        setTimeout(() => errorMessage.remove(), 3000);
      }
    });

    // Animate form inputs on focus
    const inputs = document.querySelectorAll('.form-group input, .form-group textarea');
    inputs.forEach(input => {
      input.addEventListener('focus', () => {
        input.parentElement.classList.add('animate__animated', 'animate__pulse');
        setTimeout(() => {
          input.parentElement.classList.remove('animate__animated', 'animate__pulse');
        }, 1000);
      });

      // Floating label effect
      input.addEventListener('input', () => {
        const label = input.nextElementSibling;
        if (input.value.trim()) {
          label.style.transform = 'translateY(-0.6rem)';
          label.style.fontSize = '0.85rem';
        } else {
          label.style.transform = 'translateY(0)';
          label.style.fontSize = '1rem';
        }
      });
    });
  </script>
</body>
</html>