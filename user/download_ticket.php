<?php
include("../includes/config.php");
include("../includes/auth.php");

if (!isLoggedInUser()) {
    redirect('signin.php');
}

if (!isset($_GET['booking_id'])) {
    redirect('upcoming_events.php');
}

$booking_id = intval($_GET['booking_id']);
$user_id = $_SESSION['user_id'];

// Fetch booking details
$sql = "SELECT bookings.*, events.title, events.event_date, events.location
        FROM bookings 
        JOIN events ON bookings.event_id = events.id
        WHERE bookings.id = $booking_id AND bookings.user_id = $user_id";

$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Booking not found or unauthorized access!");
}

$ticket = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Download Your Event Ticket</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      background: url('https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') no-repeat center center fixed;
      background-size: cover;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Inter', sans-serif;
      overflow-y: auto;
    }

    .ticket-container {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 1.5rem;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
      width: 100%;
      max-width: 450px;
      overflow: hidden;
      transform: translateY(0);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      position: relative;
    }

    .ticket-container:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4);
    }

    .ticket-header {
      background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
      color: white;
      padding: 1.5rem;
      text-align: center;
      font-size: 1.75rem;
      font-weight: bold;
      border-radius: 1.5rem 1.5rem 0 0;
      position: relative;
      overflow: hidden;
    }

    .ticket-header::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: radial-gradient(circle at 30% 30%, rgba(255, 255, 255, 0.2), transparent);
      opacity: 0.5;
    }

    .ticket-body {
      padding: 2rem;
      font-size: 1rem;
      color: #1f2937;
    }

    .ticket-body p {
      display: flex;
      align-items: center;
      margin: 0.75rem 0;
      font-size: 1.1rem;
    }

    .ticket-body i {
      margin-right: 0.75rem;
      color: #3b82f6;
      width: 24px;
      text-align: center;
    }

    .status {
      background: #d1fae5;
      color: #065f46;
      padding: 0.75rem;
      border-radius: 0.5rem;
      margin-top: 1rem;
      font-weight: 600;
      text-align: center;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .status i {
      margin-right: 0.5rem;
    }

    .barcode {
      margin: 1.5rem 0;
      font-family: 'Libre Barcode 39', cursive;
      font-size: 2.5rem;
      text-align: center;
      color: #1f2937;
    }

    .footer {
      font-size: 0.75rem;
      color: #6b7280;
      text-align: center;
      padding: 1rem;
      background: rgba(243, 244, 246, 0.8);
    }

    .button-area {
      padding: 1.5rem;
      text-align: center;
      display: flex;
      justify-content: center;
      gap: 1rem;
    }

    .btn {
      background: linear-gradient(to right, #10b981, #059669);
      color: white;
      padding: 0.75rem 1.5rem;
      border-radius: 0.5rem;
      font-size: 1rem;
      font-weight: 500;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      transition: background 0.3s ease, transform 0.2s ease;
    }

    .btn:hover {
      background: linear-gradient(to right, #059669, #047857);
      transform: translateY(-2px);
    }

    .btn i {
      margin-right: 0.5rem;
    }

    .ticket-stub {
      position: absolute;
      bottom: -10px;
      left: 0;
      width: 100%;
      height: 20px;
      background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 10"><path d="M0 5 C 5 0, 5 10, 10 5 S 15 0, 20 5, 25 10, 30 5, 35 0, 40 5, 45 10, 50 5, 55 0, 60 5, 65 10, 70 5, 75 0, 80 5, 85 10, 90 5, 95 0, 100 5" fill="none" stroke="rgba(0,0,0,0.1)" stroke-width="2"/></svg>') repeat-x;
    }

    @media print {
      body {
        background: none;
      }
      .button-area {
        display: none;
      }
      .ticket-container {
        box-shadow: none;
        transform: none;
        max-width: 100%;
      }
      .ticket-stub {
        display: none;
      }
    }

    @media (max-width: 640px) {
      .ticket-container {
        margin: 1rem;
      }
      .ticket-header {
        font-size: 1.5rem;
      }
      .ticket-body p {
        font-size: 1rem;
      }
      .button-area {
        flex-direction: column;
      }
    }
  </style>
</head>
<body>
  <div class="ticket-container animate__animated animate__fadeIn" id="ticket">
    <div class="ticket-header">
      <i class="fas fa-ticket-alt mr-2"></i> Your Event Ticket
    </div>
    <div class="ticket-body">
      <p><i class="fas fa-calendar-alt"></i> <strong>Event:</strong> <?php echo htmlspecialchars($ticket['title']); ?></p>
      <p><i class="fas fa-clock"></i> <strong>Date:</strong> <?php echo htmlspecialchars($ticket['event_date']); ?></p>
      <p><i class="fas fa-map-marker-alt"></i> <strong>Location:</strong> <?php echo htmlspecialchars($ticket['location']); ?></p>
      <p><i class="fas fa-id-badge"></i> <strong>Booking ID:</strong> <?php echo $ticket['id']; ?></p>
      <div class="status"><i class="fas fa-check-circle"></i> Payment: <?php echo $ticket['payment_status']; ?></div>
      <div class="barcode"><?php echo strtoupper(uniqid('TICKET')); ?></div>
    </div>
    <div class="footer">
      Issued by Event Management System </a>
    </div>
    <div class="ticket-stub"></div>
  </div>

  <div class="button-area">
    <button class="btn" onclick="window.print()"><i class="fas fa-print"></i> Print Ticket</button>
    <a class="btn" href="dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"></script>
  <script>
    // Add subtle animation on button hover
    document.querySelectorAll('.btn').forEach(btn => {
      btn.addEventListener('mouseenter', () => {
        btn.classList.add('animate__animated', 'animate__pulse');
      });
      btn.addEventListener('animationend', () => {
        btn.classList.remove('animate__animated', 'animate__pulse');
      });
    });
  </script>
</body>
</html>