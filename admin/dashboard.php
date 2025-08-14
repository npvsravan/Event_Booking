<?php
include("../includes/config.php");
include("../includes/auth.php");

if (!isLoggedInAdmin()) {
    redirect('login.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - Event Booking</title>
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
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: url('https://images.unsplash.com/photo-1516541196182-6bdb0516ed5d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') no-repeat center center fixed;
      background-size: cover;
    }

    .header {
      background: linear-gradient(to right, #4f46e5, #7c3aed);
      padding: 1.5rem;
      color: white;
      text-align: center;
      font-size: 1.8rem;
      font-weight: bold;
      position: sticky;
      top: 0;
      z-index: 10;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
    }

    .container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1.5rem;
      padding: 2rem;
      max-width: 1200px;
      margin: 0 auto;
    }

    .card {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 1rem;
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
      padding: 1.5rem;
      text-align: center;
      cursor: pointer;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      backdrop-filter: blur(5px);
      position: relative;
      overflow: hidden;
    }

    .card:hover {
      transform: translateY(-8px) rotateX(5deg);
      box-shadow: 0 12px 25px rgba(0, 0, 0, 0.3);
      background: rgba(255, 255, 255, 1);
    }

    .card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(45deg, rgba(79, 70, 229, 0.1), rgba(124, 58, 237, 0.1));
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    .card:hover::before {
      opacity: 1;
    }

    .card i {
      font-size: 2.5rem;
      color: #4f46e5;
      margin-bottom: 0.75rem;
    }

    .card h3 {
      font-size: 1.25rem;
      color: #2d3748;
      margin: 0.5rem 0;
    }

    .card p {
      font-size: 0.9rem;
      color: #6b7280;
      margin: 0;
    }

    .logout {
      text-align: center;
      padding: 2rem 0;
    }

    .logout button {
      background: linear-gradient(to right, #dc2626, #b91c1c);
      color: white;
      padding: 0.75rem 1.5rem;
      border: none;
      border-radius: 0.5rem;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: transform 0.2s, background 0.3s;
    }

    .logout button:hover {
      background: linear-gradient(to right, #b91c1c, #991b1b);
      transform: translateY(-2px);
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
      .header {
        font-size: 1.5rem;
        padding: 1rem;
      }

      .container {
        grid-template-columns: 1fr;
        padding: 1rem;
      }

      .card {
        padding: 1rem;
      }

      .card h3 {
        font-size: 1.1rem;
      }

      .card p {
        font-size: 0.85rem;
      }
    }
  </style>
</head>
<body>
  <div class="header animate__animated animate__fadeInDown">
    <i class="fas fa-tachometer-alt mr-2"></i>Admin Dashboard
  </div>

  <div class="container">
    <div class="card animate__animated animate__fadeIn" style="animation-delay: 0.1s" onclick="location.href='add_event.php'">
      <i class="fas fa-calendar-plus"></i>
      <h3>Add Event</h3>
      <p>Create a new upcoming event</p>
    </div>

    <div class="card animate__animated animate__fadeIn" style="animation-delay: 0.2s" onclick="location.href='add_upcoming_event.php'">
      <i class="fas fa-bullhorn"></i>
      <h3>Add Upcoming Ads</h3>
      <p>Create upcoming announcements</p>
    </div>

    <div class="card animate__animated animate__fadeIn" style="animation-delay: 0.3s" onclick="location.href='manage_events.php'">
      <i class="fas fa-tasks"></i>
      <h3>Manage Events</h3>
      <p>View / Edit / Delete Events</p>
    </div>

    <div class="card animate__animated animate__fadeIn" style="animation-delay: 0.4s" onclick="location.href='manage_upcoming_announcements.php'">
      <i class="fas fa-list-alt"></i>
      <h3>Manage Upcoming Ads</h3>
      <p>View / Edit / Delete Announcements</p>
    </div>

    <div class="card animate__animated animate__fadeIn" style="animation-delay: 0.5s" onclick="location.href='view_bookings.php'">
      <i class="fas fa-ticket-alt"></i>
      <h3>View Bookings</h3>
      <p>See all bookings made by users</p>
    </div>

    <div class="card animate__animated animate__fadeIn" style="animation-delay: 0.6s" onclick="location.href='view_users.php'">
      <i class="fas fa-users"></i>
      <h3>View Users</h3>
      <p>List of registered users</p>
    </div>
  </div>

  <div class="logout animate__animated animate__fadeIn" style="animation-delay: 0.7s">
    <button onclick="showLogoutModal()">Logout</button>
  </div>

  <!-- Logout Confirmation Modal -->
  <div id="logoutModal" class="modal">
    <div class="modal-content animate__animated">
      <h3>Confirm Logout</h3>
      <p>Are you sure you want to log out?</p>
      <form method="post" action="logout.php" style="display: inline;">
        <button type="submit" class="confirm">Yes, Logout</button>
      </form>
      <button class="cancel" onclick="hideLogoutModal()">Cancel</button>
    </div>
  </div>

  <script>
    // Show logout modal
    function showLogoutModal() {
      document.getElementById('logoutModal').style.display = 'flex';
    }

    // Hide logout modal
    function hideLogoutModal() {
      document.getElementById('logoutModal').style.display = 'none';
    }

    // Close modal when clicking outside
    document.getElementById('logoutModal').addEventListener('click', function(e) {
      if (e.target === this) {
        hideLogoutModal();
      }
    });

    // Animate cards on load
    const cards = document.querySelectorAll('.card');
    cards.forEach((card, index) => {
      card.style.animationDelay = `${index * 0.1}s`;
    });
  </script>
</body>
</html>