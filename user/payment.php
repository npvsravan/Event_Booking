<?php
include("../includes/config.php");
include("../includes/auth.php");

// Prevent caching
header("Cache-Control: no-cache, must-revalidate");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

// Check if user is logged in
if (!isLoggedInUser()) {
    header("Location: signin.php");
    exit;
}

// Check if booking_id is provided
if (!isset($_GET['booking_id'])) {
    header("Location: upcoming_events.php");
    exit;
}

$booking_id = intval($_GET['booking_id']);
$user_id = $_SESSION['user_id'];

$success = "";
$error = "";
$show_otp_form = false; // 🔵 Default: show payment form

// Check booking ownership
$stmt = $conn->prepare("SELECT * FROM bookings WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $booking_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows == 0) {
    die("Booking not found or unauthorized access!");
}
$stmt->close();

// Handle Payment and OTP Forms separately
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['pay_now'])) {
        // After clicking Proceed to OTP
        $show_otp_form = true; // 🔵 Show OTP form now
    } elseif (isset($_POST['otp_submit'])) {
        $entered_otp = $_POST['otp'];
        if ($entered_otp == '12345') {
            // Payment Successful
            $stmt = $conn->prepare("UPDATE bookings SET payment_status = 'Completed' WHERE id = ?");
            $stmt->bind_param("i", $booking_id);
            $stmt->execute();
            $stmt->close();
            header("Location: payment_success.php?booking_id=$booking_id");
            exit;
        } else {
            $error = "Invalid OTP! Please try again.";
            $show_otp_form = true; // Show OTP form again if wrong
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Secure Payment</title>

  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    body {
      background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1556740738-6b4a6d8b4b9b?auto=format&fit=crop&w=1920&q=80');
      background-size: cover;
      background-position: center;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Inter', sans-serif;
    }

    .card-container {
      background: rgba(255, 255, 255, 0.95);
      padding: 30px;
      border-radius: 1rem;
      box-shadow: 0 10px 30px rgba(0,0,0,0.3);
      width: 400px;
      text-align: center;
    }

    .error {
      color: #e3342f;
      background: #fddede;
      padding: 10px;
      margin-bottom: 15px;
      border-radius: 8px;
    }

    @media print {
      button, a {
        display: none;
      }
    }
  </style>

</head>

<body>

<div class="card-container">

  <h2 class="text-2xl font-bold text-blue-600 mb-6 flex items-center justify-center gap-2">
    <i class="fas fa-shield-alt"></i> Secure Payment
  </h2>

  <?php if ($error): ?>
    <div class="error">
      <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
    </div>
  <?php endif; ?>

  <?php if (!$show_otp_form): ?>
    <!-- 🔵 Show Payment Form -->
    <form method="post" class="space-y-4">
      <div class="text-left">
        <label class="font-medium">Card Number</label>
        <input type="text" name="card_number" placeholder="1234 5678 9012 3456" required
               class="w-full p-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <div class="flex gap-4">
        <div class="flex-1 text-left">
          <label class="font-medium">Expiry Date</label>
          <input type="text" name="expiry" placeholder="MM/YY" required
                 class="w-full p-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div class="flex-1 text-left">
          <label class="font-medium">CVV</label>
          <input type="text" name="cvv" placeholder="123" required
                 class="w-full p-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
      </div>

      <button type="submit" name="pay_now"
              class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition">
        Proceed to OTP
      </button>
    </form>

  <?php else: ?>
    <!-- 🔵 Show OTP Form -->
    <form method="post" class="space-y-5">
      <div class="text-left">
        <label class="font-medium">Enter OTP</label>
        <input type="text" name="otp" placeholder="One Time Password" required
               class="w-full p-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500">
      </div>

      <button type="submit" name="otp_submit"
              class="w-full bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 transition">
        Submit OTP
      </button>
    </form>

  <?php endif; ?>

</div>

</body>
</html>