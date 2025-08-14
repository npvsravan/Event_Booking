<?php
include("../includes/config.php");
include("../includes/auth.php");

if (!isLoggedInUser()) {
    redirect('signin.php');
}

if (!isset($_GET['event_id'])) {
    redirect('upcoming_events.php');
}

$event_id = intval($_GET['event_id']);
$user_id = $_SESSION['user_id'];

// Check if event exists
$event_check = $conn->query("SELECT * FROM events WHERE id = $event_id");

if ($event_check->num_rows == 0) {
    die("Event not found!");
}

$event = $event_check->fetch_assoc();

// Create new booking (initially Payment Pending)
$conn->query("INSERT INTO bookings (user_id, event_id, payment_status) VALUES ($user_id, $event_id, 'Pending')");

$booking_id = $conn->insert_id;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Booking Confirmation</title>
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
      background: url('https://images.unsplash.com/photo-1511795409834-ef04bbd61622?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') no-repeat center center fixed;
      background-size: cover;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .container {
      background: rgba(255, 255, 255, 0.95);
      padding: 2rem;
      border-radius: 1rem;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
      width: 100%;
      max-width: 600px;
      backdrop-filter: blur(10px);
      margin: 1rem;
      text-align: center;
      position: relative;
      overflow: hidden;
    }

    .ticket-card {
      background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
      border: 2px dashed #4f46e5;
      border-radius: 0.75rem;
      padding: 1.5rem;
      margin-bottom: 1.5rem;
      position: relative;
      animation: ticketSlide 0.5s ease forwards;
    }

    @keyframes ticketSlide {
      from { transform: translateY(20px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }

    .ticket-card::before,
    .ticket-card::after {
      content: '';
      position: absolute;
      width: 20px;
      height: 20px;
      background: #fff;
      border-radius: 50%;
      border: 2px solid #4f46e5;
    }

    .ticket-card::before {
      top: -12px;
      left: -12px;
    }

    .ticket-card::after {
      bottom: -12px;
      right: -12px;
    }

    h2 {
      font-size: 1.8rem;
      color: #2d3748;
      margin-bottom: 1rem;
    }

    .event-details p {
      font-size: 1rem;
      color: #4b5563;
      margin: 0.5rem 0;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
    }

    .loader {
      border: 4px solid #f3f4f6;
      border-top: 4px solid #4f46e5;
      border-radius: 50%;
      width: 30px;
      height: 30px;
      animation: spin 1s linear infinite;
      display: inline-block;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    .redirect-message {
      font-size: 0.9rem;
      color: #6b7280;
      margin-top: 1rem;
    }

    .countdown {
      font-size: 1rem;
      font-weight: 600;
      color: #4f46e5;
      margin-top: 0.5rem;
    }

    .action-buttons {
      display: flex;
      gap: 1rem;
      justify-content: center;
      margin-top: 1rem;
    }

    .btn {
      padding: 0.6rem 1.2rem;
      border-radius: 0.5rem;
      font-size: 0.9rem;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.3s, transform 0.2s;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
    }

    .cancel-btn {
      background: #dc2626;
      color: white;
    }

    .cancel-btn:hover {
      background: #b91c1c;
      transform: translateY(-2px);
    }

    .back-btn {
      color: #4f46e5;
      text-decoration: none;
      font-size: 0.9rem;
      font-weight: 600;
    }

    .back-btn:hover {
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
      background: #dc2626;
      color: white;
    }

    .modal-content .confirm:hover {
      background: #b91c1c;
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

      .event-details p {
        font-size: 0.9rem;
      }

      .action-buttons {
        flex-direction: column;
      }
    }
  </style>
</head>
<body>
  <div class="container animate__animated animate__fadeIn">
    <h2 class="animate__animated animate__bounceIn"><i class="fas fa-ticket-alt mr-2"></i>Booking Confirmation</h2>

    <div class="ticket-card animate__animated animate__fadeIn" style="animation-delay: 0.2s">
      <div class="event-details">
        <p><i class="fas fa-calendar-alt"></i><strong>Event:</strong> <?php echo htmlspecialchars($event['title']); ?></p>
        <p><i class="fas fa-clock"></i><strong>Date:</strong> <?php echo $event['event_date']; ?></p>
        <p><i class="fas fa-map-marker-alt"></i><strong>Location:</strong> <?php echo htmlspecialchars($event['location']); ?></p>
        <p><i class="fas fa-rupee-sign"></i><strong>Price:</strong> ₹<?php echo number_format($event['price'], 2); ?></p>
        <p><i class="fas fa-id-badge"></i><strong>Booking ID:</strong> <?php echo $booking_id; ?></p>
      </div>
    </div>

    <div class="redirect-message animate__animated animate__fadeIn" style="animation-delay: 0.4s">
      <span class="loader"></span>
      <p>Redirecting to payment page in <span id="countdown">3</span> seconds...</p>
    </div>

    <div class="action-buttons animate__animated animate__fadeIn" style="animation-delay: 0.6s">
      <button class="btn cancel-btn" onclick="showCancelModal()"><i class="fas fa-times"></i>Cancel Booking</button>
      <a href="upcoming_events.php" class="btn back-btn"><i class="fas fa-arrow-left"></i>Back to Events</a>
    </div>
  </div>

  <!-- Cancel Confirmation Modal -->
  <div id="cancelModal" class="modal">
    <div class="modal-content">
      <h3>Confirm Cancellation</h3>
      <p>Are you sure you want to cancel this booking?</p>
      <button class="confirm" onclick="cancelBooking()">Yes, Cancel</button>
      <button class="cancel" onclick="hideCancelModal()">No, Keep Booking</button>
    </div>
  </div>

  <script>
    // Countdown timer
    let countdown = 3;
    const countdownElement = document.getElementById('countdown');
    const countdownInterval = setInterval(() => {
      countdown--;
      countdownElement.textContent = countdown;
      if (countdown <= 0) {
        clearInterval(countdownInterval);
        window.location.href = `payment.php?booking_id=<?php echo $booking_id; ?>`;
      }
    }, 1000);

    // Show cancel modal
    function showCancelModal() {
      clearInterval(countdownInterval); // Pause countdown
      document.getElementById('cancelModal').style.display = 'flex';
    }

    // Hide cancel modal
    function hideCancelModal() {
      document.getElementById('cancelModal').style.display = 'none';
      // Restart countdown
      countdown = 3;
      countdownElement.textContent = countdown;
      setInterval(() => {
        countdown--;
        countdownElement.textContent = countdown;
        if (countdown <= 0) {
          window.location.href = `payment.php?booking_id=<?php echo $booking_id; ?>`;
        }
      }, 1000);
    }

    // Cancel booking
    function cancelBooking() {
      // AJAX call to delete booking
      fetch('cancel_booking.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ booking_id: <?php echo $booking_id; ?> })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          window.location.href = 'upcoming_events.php';
        } else {
          alert('Error cancelling booking: ' + data.error);
        }
      })
      .catch(error => {
        alert('Error cancelling booking: ' + error);
      });
    }

    // Close modal when clicking outside
    document.getElementById('cancelModal').addEventListener('click', function(e) {
      if (e.target === this) {
        hideCancelModal();
      }
    });
  </script>
</body>
</html>