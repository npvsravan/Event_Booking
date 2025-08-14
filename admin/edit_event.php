<?php
include("../includes/config.php");
include("../includes/auth.php");

if (!isLoggedInAdmin()) {
    redirect('login.php');
}

if (!isset($_GET['id'])) {
    redirect('manage_events.php');
}

$id = intval($_GET['id']);
$event = $conn->query("SELECT * FROM events WHERE id=$id")->fetch_assoc();

if (!$event) {
    die("Event not found!");
}

// Handle Update
$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $event_date = $_POST['event_date'];
    $location = $conn->real_escape_string($_POST['location']);
    $price = $_POST['price'];

    $sql = "UPDATE events SET 
                title='$title', 
                description='$description', 
                event_date='$event_date', 
                location='$location', 
                price='$price'
            WHERE id=$id";

    if ($conn->query($sql)) {
        $success = "Event updated successfully!";
        // Refresh event details
        $event = $conn->query("SELECT * FROM events WHERE id=$id")->fetch_assoc();
    } else {
        $error = "Error updating event: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Event</title>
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
      background: url('https://images.unsplash.com/photo-1517457373958-b7bdd4587205?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') no-repeat center center fixed;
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

    .form-group input:not(:placeholder-shown) + label,
    .form-group textarea:not(:placeholder-shown) + label {
      top: -0.6rem;
      font-size: 0.85rem;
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
      text-align: center;
      margin-top: 1rem;
    }

    .back a {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      color: #4f46e5;
      text-decoration: none;
      font-size: 0.9rem;
      font-weight: 600;
      transition: color 0.3s;
    }

    .back a:hover {
      color: #4338ca;
    }

    /* Modal Styles */
    .modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.5);
      z-index: 20;
      align-items: center;
      justify-content: center;
    }

    .modal-content {
      background: white;
      padding: 2rem;
      border-radius: 1rem;
      text-align: center;
      max-width: 400px;
      width: 90%;
      animation: animate__zoomIn 0.3s ease;
    }

    .modal-content h3 {
      font-size: 1.5rem;
      color: #2d3748;
      margin-bottom: 1rem;
    }

    .modal-content button {
      padding: 0.6rem 1.2rem;
      border-radius: 0.5rem;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      margin: 0.5rem;
    }

    .modal-content .confirm {
      background: #4f46e5;
      color: white;
    }

    .modal-content .confirm:hover {
      background: #4338ca;
    }

    .modal-content .cancel {
      background: #6b7280;
      color: white;
    }

    .modal-content .cancel:hover {
      background: #4b5563;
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
    <h2 class="animate__animated animate__bounceIn"><i class="fas fa-edit mr-2"></i>Edit Event</h2>

    <?php if ($success) echo "<p class='message success animate__animated animate__fadeIn'>$success</p>"; ?>
    <?php if ($error) echo "<p class='message error animate__animated animate__fadeIn'>$error</p>"; ?>

    <form method="post" id="editEventForm">
      <div class="form-group">
        <input type="text" name="title" id="title" value="<?php echo htmlspecialchars($event['title']); ?>" placeholder=" " required>
        <label for="title">Event Title</label>
      </div>

      <div class="form-group">
        <textarea name="description" id="description" rows="4" placeholder=" " required><?php echo htmlspecialchars($event['description']); ?></textarea>
        <label for="description">Event Description</label>
      </div>

      <div class="form-group">
        <input type="date" name="event_date" id="event_date" value="<?php echo $event['event_date']; ?>" required>
        <label for="event_date">Event Date</label>
      </div>

      <div class="form-group">
        <input type="text" name="location" id="location" value="<?php echo htmlspecialchars($event['location']); ?>" placeholder=" " required>
        <label for="location">Location</label>
      </div>

      <div class="form-group">
        <input type="number" step="0.01" name="price" id="price" value="<?php echo $event['price']; ?>" placeholder=" " required>
        <label for="price">Ticket Price</label>
      </div>

      <button type="button" onclick="showConfirmModal()"><i class="fas fa-save mr-2"></i>Update Event</button>
    </form>

    <div class="back animate__animated animate__fadeIn">
      <a href="manage_events.php"><i class="fas fa-arrow-left mr-2"></i>Back to Manage Events</a>
    </div>
  </div>

  <!-- Confirmation Modal -->
  <div id="confirmModal" class="modal">
    <div class="modal-content">
      <h3>Confirm Update</h3>
      <p>Are you sure you want to update this event?</p>
      <button class="confirm" onclick="submitForm()">Yes, Update</button>
      <button class="cancel" onclick="hideConfirmModal()">Cancel</button>
    </div>
  </div>

  <script>
    // Show confirmation modal
    function showConfirmModal() {
      document.getElementById('confirmModal').style.display = 'flex';
    }

    // Hide confirmation modal
    function hideConfirmModal() {
      document.getElementById('confirmModal').style.display = 'none';
    }

    // Submit form
    function submitForm() {
      document.getElementById('editEventForm').submit();
    }

    // Close modal when clicking outside
    document.getElementById('confirmModal').addEventListener('click', function(e) {
      if (e.target === this) {
        hideConfirmModal();
      }
    });

    // Client-side form validation
    const form = document.getElementById('editEventForm');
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

    // Animate inputs on focus
    const inputs = document.querySelectorAll('.form-group input, .form-group textarea');
    inputs.forEach(input => {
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