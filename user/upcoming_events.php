<?php
include("../includes/config.php");
include("../includes/auth.php");

if (!isLoggedInUser()) {
    redirect('signin.php');
}

// Fetch upcoming events
$today = date('Y-m-d');
$events = $conn->query("SELECT * FROM events WHERE event_date >= '$today' ORDER BY event_date ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Upcoming Events</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1514525253161-7a46d19cd819?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
      background-size: cover;
      background-attachment: fixed;
      background-position: center;
      color: #fff;
    }
    .event-card {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .event-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
    }
    .event-image {
      width: 100%;
      height: 200px;
      object-fit: cover;
      border-radius: 12px 12px 0 0;
    }
    .btn-primary {
      background: linear-gradient(45deg, #3b82f6, #60a5fa);
      transition: background 0.3s ease;
    }
    .btn-primary:hover {
      background: linear-gradient(45deg, #2563eb, #3b82f6);
    }
    .btn-danger {
      background: linear-gradient(45deg, #ef4444, #f87171);
    }
    .btn-danger:hover {
      background: linear-gradient(45deg, #dc2626, #ef4444);
    }
    .btn-success {
      background: linear-gradient(45deg, #22c55e, #4ade80);
    }
    .btn-success:hover {
      background: linear-gradient(45deg, #16a34a, #22c55e);
    }
  </style>
</head>
<body>
  <div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
      <h2 class="text-4xl font-bold text-center mb-12" data-aos="fade-up">Events</h2>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php if ($events->num_rows > 0): ?>
          <?php while($row = $events->fetch_assoc()): ?>
            <div class="event-card bg-white rounded-xl shadow-lg overflow-hidden" data-aos="fade-up" data-aos-delay="<?php echo (100 * ($row['id'] % 3)); ?>">
              <?php if ($row['image'] != ''): ?>
                <img class="event-image" src="../Uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="Event Image">
              <?php else: ?>
                <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                  <i class="fas fa-image text-gray-400 text-4xl"></i>
                </div>
              <?php endif; ?>
              <div class="p-6">
                <h3 class="text-xl font-semibold text-gray-800 mb-2"><?php echo htmlspecialchars($row['title']); ?></h3>
                <p class="text-gray-600 mb-2"><i class="fas fa-calendar-alt mr-2"></i><strong>Date:</strong> <?php echo $row['event_date']; ?></p>
                <p class="text-gray-600 mb-2"><i class="fas fa-map-marker-alt mr-2"></i><strong>Location:</strong> <?php echo htmlspecialchars($row['location']); ?></p>
                <p class="text-gray-600 mb-4"><i class="fas fa-ticket-alt mr-2"></i><strong>Price:</strong> ₹<?php echo number_format($row['price'], 2); ?></p>
                <form method="get" action="book_event.php">
                  <input type="hidden" name="event_id" value="<?php echo $row['id']; ?>">
                  <button type="submit" class="btn-primary w-full text-white font-semibold py-2 rounded-lg flex items-center justify-center">
                    <i class="fas fa-bookmark mr-2"></i> Book Now
                  </button>
                </form>
              </div>
            </div>
          <?php endwhile; ?>
        <?php else: ?>
          <div class="col-span-full text-center py-12">
            <p class="text-xl text-gray-300">No upcoming events found.</p>
          </div>
        <?php endif; ?>
      </div>

      <div class="flex justify-center space-x-4 mt-12">
        <a href="dashboard.php" class="btn-success text-white font-semibold py-3 px-6 rounded-lg flex items-center">
          <i class="fas fa-arrow-left mr-2"></i> Back to Dashboard
        </a>
        <a href="logout.php" class="btn-danger text-white font-semibold py-3 px-6 rounded-lg flex items-center">
          <i class="fas fa-sign-out-alt mr-2"></i> Logout
        </a>
      </div>
    </div>
  </div>

  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    AOS.init({
      duration: 800,
      once: true,
    });
  </script>
</body>
</html>