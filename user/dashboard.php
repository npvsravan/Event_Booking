<?php
include("../includes/config.php");
include("../includes/auth.php");

if (!isLoggedInUser()) {
    redirect('signin.php');
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Fetch total bookings
$result = $conn->query("SELECT COUNT(*) AS total FROM bookings WHERE user_id=$user_id");
$bookings = $result->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Dashboard</title>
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
      background: url('https://images.pexels.com/photos/2526105/pexels-photo-2526105.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1') no-repeat center center fixed;
      background-size: cover;
    }

    .container {
      max-width: 1200px;
      margin: 2rem auto;
      padding: 1rem;
      background: rgba(255, 255, 255, 0.95);
      border-radius: 1rem;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
      backdrop-filter: blur(10px);
    }

    .header {
      text-align: center;
      background: linear-gradient(to right, #4f46e5, #7c3aed);
      color: white;
      padding: 1.5rem;
      font-size: 1.8rem;
      border-radius: 0 0 1rem 1rem;
      margin-bottom: 2rem;
    }

    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1.5rem;
      padding: 0 1rem;
    }

    .card {
      background: white;
      border-radius: 1rem;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      padding: 1.5rem;
      text-align: center;
      cursor: pointer;
      transition: transform 0.3s, box-shadow 0.3s, background 0.3s;
      position: relative;
      overflow: hidden;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
      background: #f0f4ff;
    }

    .card-icon {
      font-size: 2rem;
      color: #4f46e5;
      margin-bottom: 0.5rem;
    }

    .card h3 {
      font-size: 1.4rem;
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
      margin-top: 2rem;
    }

    .logout a {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      background: #dc2626;
      color: white;
      padding: 0.6rem 1.2rem;
      text-decoration: none;
      border-radius: 0.5rem;
      font-size: 1rem;
      font-weight: 600;
      transition: background 0.3s, transform 0.2s;
    }

    .logout a:hover {
      background: #b91c1c;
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

    .modal-content p {
      font-size: 1rem;
      color: #4b5563;
      margin-bottom: 1.5rem;
    }

    .modal-content button {
      padding: 0.6rem 1.2rem;
      background: #4f46e5;
      color: white;
      border: none;
      border-radius: 0.5rem;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.3s;
    }

    .modal-content button:hover {
      background: #4338ca;
    }

    @media (max-width: 640px) {
      .container {
        margin: 1rem;
        padding: 1rem;
      }

      .header {
        font-size: 1.5rem;
        padding: 1rem;
      }

      .card {
        padding: 1rem;
      }

      .card h3 {
        font-size: 1.2rem;
      }

      .card p {
        font-size: 0.8rem;
      }
    }
  </style>
</head>
<body>
  <div class="container animate__animated animate__fadeIn">
    <div class="header animate__animated animate__bounceIn">
      <i class="fas fa-user-circle mr-2"></i>
      <span id="greeting">Welcome, <?php echo htmlspecialchars($user_name); ?> 🎉</span>
    </div>

    <div class="cards">
      <div class="card animate__animated animate__fadeIn" style="animation-delay: 0.2s" onclick="location.href='upcoming_events.php'">
        <i class="fas fa-calendar-alt card-icon"></i>
        <h3>View Events</h3>
        <p>Explore and Book Upcoming Events</p>
      </div>

      <div class="card animate__animated animate__fadeIn" style="animation-delay: 0.4s" onclick="location.href='upcoming_announcements.php'">
        <i class="fas fa-bullhorn card-icon"></i>
        <h3>View Announcements</h3>
        <p>Upcoming News & Ads</p>
      </div>

      <div class="card animate__animated animate__fadeIn" style="animation-delay: 0.6s" onclick="location.href='my_bookings.php'">
        <i class="fas fa-ticket-alt card-icon"></i>
        <h3>My Bookings (<?php echo $bookings; ?>)</h3>
        <p>See your event bookings</p>
      </div>
    </div>

    <div class="logout animate__animated animate__fadeIn" style="animation-delay: 0.8s">
      <a href="logout.php"><i class="fas fa-sign-out-alt mr-2"></i>Logout</a>
    </div>
  </div>

  <!-- Welcome Modal -->
  <div id="welcomeModal" class="modal">
    <div class="modal-content">
      <h3>Welcome to Your Dashboard!</h3>
      <p>Explore events, check announcements, or view your bookings. Enjoy your experience, <?php echo htmlspecialchars($user_name); ?>!</p>
      <button onclick="closeWelcomeModal()">Get Started</button>
    </div>
  </div>

  <script>
    // Dynamic greeting based on time of day
    const greetingElement = document.getElementById('greeting');
    const hour = new Date().getHours();
    let greeting = 'Welcome';
    if (hour < 12) greeting = 'Good Morning';
    else if (hour < 18) greeting = 'Good Afternoon';
    else greeting = 'Good Evening';
    greetingElement.textContent = `${greeting}, <?php echo htmlspecialchars($user_name); ?> 🎉`;

    // Show welcome modal on first visit
    const welcomeModal = document.getElementById('welcomeModal');
    if (!localStorage.getItem('welcomeShown')) {
      welcomeModal.style.display = 'flex';
      localStorage.setItem('welcomeShown', 'true');
    }

    function closeWelcomeModal() {
      welcomeModal.style.display = 'none';
    }

    // Close modal when clicking outside
    welcomeModal.addEventListener('click', function(e) {
      if (e.target === this) {
        closeWelcomeModal();
      }
    });

    // Card hover animation
    const cards = document.querySelectorAll('.card');
    cards.forEach(card => {
      card.addEventListener('mouseenter', () => {
        card.classList.add('animate__animated', 'animate__pulse');
      });
      card.addEventListener('mouseleave', () => {
        card.classList.remove('animate__animated', 'animate__pulse');
      });
    });
  </script>
</body>
</html>