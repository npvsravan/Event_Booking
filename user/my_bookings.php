<?php
include("../includes/config.php");
include("../includes/auth.php");

if (!isLoggedInUser()) {
    redirect('signin.php');
}

$user_id = $_SESSION['user_id'];

// Fetch user bookings
$sql = "SELECT bookings.*, events.title AS event_title, events.event_date
        FROM bookings
        JOIN events ON bookings.event_id = events.id
        WHERE bookings.user_id = $user_id
        ORDER BY booking_date DESC";

$bookings = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Bookings</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/heroicons@2.1.1/dist/heroicons.min.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('https://images.unsplash.com/photo-1516321497487-e288fb19713f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
      background-size: cover;
      background-attachment: fixed;
      background-position: center;
      min-height: 100vh;
    }
    .table-container {
      max-height: 600px;
      overflow-y: auto;
      scrollbar-width: thin;
    }
    .table-container::-webkit-scrollbar {
      width: 8px;
    }
    .table-container::-webkit-scrollbar-track {
      background: #f1f1f1;
      border-radius: 4px;
    }
    .table-container::-webkit-scrollbar-thumb {
      background: #888;
      border-radius: 4px;
    }
    .modal {
      transition: opacity 0.3s ease-in-out, transform 0.3s ease-in-out;
    }
  </style>
</head>
<body class="text-gray-800">
  <div class="container mx-auto px-4 py-8">
    <h2 class="text-3xl font-bold text-white text-center mb-8">My Bookings</h2>

    <div class="bg-white rounded-2xl shadow-2xl table-container">
      <table class="w-full text-left">
        <thead class="bg-indigo-600 text-white sticky top-0">
          <tr>
            <th class="py-4 px-6 font-semibold cursor-pointer" onclick="sortTable(0)">Booking ID <svg class="inline w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4"></path></svg></th>
            <th class="py-4 px-6 font-semibold cursor-pointer" onclick="sortTable(1)">Event <svg class="inline w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4"></path></svg></th>
            <th class="py-4 px-6 font-semibold cursor-pointer" onclick="sortTable(2)">Event Date <svg class="inline w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4"></path></svg></th>
            <th class="py-4 px-6 font-semibold">Payment Status</th>
            <th class="py-4 px-6 font-semibold cursor-pointer" onclick="sortTable(4)">Booking Date <svg class="inline w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4"></path></svg></th>
            <th class="py-4 px-6 font-semibold">Ticket</th>
          </tr>
        </thead>
        <tbody id="bookings-table">
          <?php if ($bookings->num_rows > 0): ?>
            <?php while($row = $bookings->fetch_assoc()): ?>
              <tr class="hover:bg-gray-50 transition-colors duration-200">
                <td class="py-4 px-6"><?php echo $row['id']; ?></td>
                <td class="py-4 px-6"><?php echo htmlspecialchars($row['event_title']); ?></td>
                <td class="py-4 px-6"><?php echo $row['event_date']; ?></td>
                <td class="py-4 px-6">
                  <?php if ($row['payment_status'] == 'Completed'): ?>
                    <span class="text-green-600 font-medium flex items-center">
                      <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                      Completed
                    </span>
                  <?php else: ?>
                    <span class="text-orange-500 font-medium flex items-center">
                      <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l1.5 1.5"></path></svg>
                      Pending
                    </span>
                  <?php endif; ?>
                </td>
                <td class="py-4 px-6"><?php echo $row['booking_date']; ?></td>
                <td class="py-4 px-6">
                  <?php if ($row['payment_status'] == 'Completed'): ?>
                    <button onclick="showModal(<?php echo $row['id']; ?>)" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition-colors duration-200 flex items-center">
                      <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                      Download
                    </button>
                  <?php else: ?>
                    <span class="text-gray-400">-</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" class="py-8 px-6 text-center text-gray-500">You have no bookings yet.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="mt-8 text-center">
      <a href="dashboard.php" class="inline-flex items-center bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition-colors duration-200">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        Back to Dashboard
      </a>
    </div>
  </div>

  <!-- Modal -->
  <div id="ticketModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-white rounded-2xl p-8 max-w-md w-full modal transform scale-95 opacity-0">
      <h3 class="text-2xl font-semibold text-gray-800 mb-4">Download Ticket</h3>
      <p class="text-gray-600 mb-6">Are you sure you want to download the ticket for this booking?</p>
      <div class="flex justify-end space-x-4">
        <button onclick="closeModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300">Cancel</button>
        <a id="downloadLink" href="#" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Download</a>
      </div>
    </div>
  </div>

  <script>
    function showModal(bookingId) {
      const modal = document.getElementById('ticketModal');
      const downloadLink = document.getElementById('downloadLink');
      downloadLink.href = `download_ticket.php?booking_id=${bookingId}`;
      modal.classList.remove('hidden');
      setTimeout(() => {
        modal.querySelector('.modal').classList.remove('scale-95', 'opacity-0');
        modal.querySelector('.modal').classList.add('scale-100', 'opacity-100');
      }, 10);
    }

    function closeModal() {
      const modal = document.getElementById('ticketModal');
      modal.querySelector('.modal').classList.add('scale-95', 'opacity-0');
      modal.querySelector('.modal').classList.remove('scale-100', 'opacity-100');
      setTimeout(() => {
        modal.classList.add('hidden');
      }, 300);
    }

    function sortTable(columnIndex) {
      const table = document.getElementById('bookings-table');
      const rows = Array.from(table.rows);
      const isAscending = table.dataset.sortOrder !== 'asc';
      table.dataset.sortOrder = isAscending ? 'asc' : 'desc';

      rows.sort((a, b) => {
        let aValue = a.cells[columnIndex].textContent.trim();
        let bValue = b.cells[columnIndex].textContent.trim();

        if (columnIndex === 2 || columnIndex === 4) { // Date columns
          aValue = new Date(aValue);
          bValue = new Date(bValue);
        } else if (columnIndex === 0) { // Booking ID
          aValue = parseInt(aValue);
          bValue = parseInt(bValue);
        }

        if (isAscending) {
          return aValue > bValue ? 1 : -1;
        } else {
          return aValue < bValue ? 1 : -1;
        }
      });

      table.innerHTML = '';
      rows.forEach(row => table.appendChild(row));
    }
  </script>
</body>
</html>