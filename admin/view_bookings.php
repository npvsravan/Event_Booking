<?php
include("../includes/config.php");
include("../includes/auth.php");

if (!isLoggedInAdmin()) {
    redirect('login.php');
}

// Fetch bookings
$sql = "SELECT bookings.*, users.name AS username, events.title AS event_title, events.event_date
        FROM bookings 
        JOIN users ON bookings.user_id = users.id
        JOIN events ON bookings.event_id = events.id
        ORDER BY booking_date DESC";

$bookings = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Bookings</title>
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
      max-width: 1200px;
      margin: 2rem auto;
      padding: 1rem;
      background: rgba(255, 255, 255, 0.95);
      border-radius: 1rem;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
      backdrop-filter: blur(10px);
    }

    h2 {
      text-align: center;
      font-size: 1.8rem;
      color: #2d3748;
      margin-bottom: 1.5rem;
    }

    .filter-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.5rem;
      flex-wrap: wrap;
      gap: 1rem;
    }

    .search-bar input {
      width: 100%;
      max-width: 400px;
      padding: 0.75rem 1rem;
      border-radius: 0.5rem;
      border: 1px solid #d1d5db;
      font-size: 1rem;
      transition: border-color 0.3s, box-shadow 0.3s;
    }

    .search-bar input:focus {
      outline: none;
      border-color: #4f46e5;
      box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
    }

    .status-filter select {
      padding: 0.75rem;
      border-radius: 0.5rem;
      border: 1px solid #d1d5db;
      font-size: 1rem;
      transition: border-color 0.3s;
    }

    .status-filter select:focus {
      outline: none;
      border-color: #4f46e5;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      border-radius: 0.5rem;
      overflow: hidden;
    }

    th, td {
      padding: 1rem;
      text-align: center;
      border-bottom: 1px solid #e5e7eb;
    }

    th {
      background: linear-gradient(to right, #4f46e5, #7c3aed);
      color: white;
      font-weight: 600;
    }

    tr {
      transition: background 0.3s;
    }

    tr:hover {
      background: #f3f4f6;
    }

    .status-paid {
      color: #059669;
      font-weight: bold;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
    }

    .status-pending {
      color: #d97706;
      font-weight: bold;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
    }

    .back {
      text-align: center;
      margin-top: 1.5rem;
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

    .no-results {
      text-align: center;
      font-size: 1rem;
      color: #6b7280;
      padding: 2rem;
    }

    @media (max-width: 640px) {
      .container {
        margin: 1rem;
        padding: 1rem;
      }

      h2 {
        font-size: 1.5rem;
      }

      .filter-bar {
        flex-direction: column;
        align-items: stretch;
      }

      th, td {
        padding: 0.75rem;
        font-size: 0.9rem;
      }
    }
  </style>
</head>
<body>
  <div class="container animate__animated animate__fadeIn">
    <h2 class="animate__animated animate__bounceIn"><i class="fas fa-ticket-alt mr-2"></i>View Bookings</h2>

    <div class="filter-bar">
      <div class="search-bar">
        <input type="text" id="searchInput" placeholder="Search by username or event title...">
      </div>
      <div class="status-filter">
        <select id="statusFilter">
          <option value="">All Statuses</option>
          <option value="Completed">Completed</option>
          <option value="Pending">Pending</option>
        </select>
      </div>
    </div>

    <table id="bookingsTable">
      <thead>
        <tr>
          <th>Booking ID</th>
          <th>User Name</th>
          <th>Event</th>
          <th>Event Date</th>
          <th>Payment Status</th>
          <th>Booking Date</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($bookings->num_rows > 0): ?>
          <?php while($row = $bookings->fetch_assoc()): ?>
            <tr class="animate__animated animate__fadeIn" data-username="<?php echo htmlspecialchars(strtolower($row['username'])); ?>" data-event="<?php echo htmlspecialchars(strtolower($row['event_title'])); ?>" data-status="<?php echo strtolower($row['payment_status']); ?>">
              <td><?php echo $row['id']; ?></td>
              <td><?php echo htmlspecialchars($row['username']); ?></td>
              <td><?php echo htmlspecialchars($row['event_title']); ?></td>
              <td><?php echo $row['event_date']; ?></td>
              <td>
                <?php if ($row['payment_status'] == 'Completed'): ?>
                  <span class="status-paid"><i class="fas fa-check-circle"></i><?php echo $row['payment_status']; ?></span>
                <?php else: ?>
                  <span class="status-pending"><i class="fas fa-hourglass-half"></i><?php echo $row['payment_status']; ?></span>
                <?php endif; ?>
              </td>
              <td><?php echo $row['booking_date']; ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" class="no-results">No bookings found.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>

    <div class="back animate__animated animate__fadeIn">
      <a href="dashboard.php"><i class="fas fa-arrow-left mr-2"></i>Back to Dashboard</a>
    </div>
  </div>

  <script>
    // Search and filter functionality
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const rows = document.querySelectorAll('#bookingsTable tbody tr');

    function filterRows() {
      const searchTerm = searchInput.value.toLowerCase();
      const statusTerm = statusFilter.value.toLowerCase();
      let hasResults = false;

      rows.forEach(row => {
        const username = row.getAttribute('data-username');
        const event = row.getAttribute('data-event');
        const status = row.getAttribute('data-status');

        const matchesSearch = !searchTerm || username.includes(searchTerm) || event.includes(searchTerm);
        const matchesStatus = !statusTerm || status === statusTerm;

        if (matchesSearch && matchesStatus) {
          row.style.display = '';
          hasResults = true;
        } else {
          row.style.display = 'none';
        }
      });

      const noResultsRow = document.querySelector('.no-results');
      if (!hasResults && !noResultsRow) {
        const tbody = document.querySelector('#bookingsTable tbody');
        const noResults = document.createElement('tr');
        noResults.innerHTML = '<td colspan="6" class="no-results">No bookings found.</td>';
        tbody.appendChild(noResults);
      } else if (hasResults && noResultsRow) {
        noResultsRow.remove();
      }
    }

    searchInput.addEventListener('input', filterRows);
    statusFilter.addEventListener('change', filterRows);

    // Animate table rows on load
    const tableRows = document.querySelectorAll('#bookingsTable tbody tr');
    tableRows.forEach((row, index) => {
      row.style.animationDelay = `${index * 0.1}s`;
    });
  </script>
</body>
</html>