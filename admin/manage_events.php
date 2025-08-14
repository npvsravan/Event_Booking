<?php
include("../includes/config.php");
include("../includes/auth.php");

if (!isLoggedInAdmin()) {
    redirect('login.php');
}

// Handle Delete Action
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // First delete related bookings if any
    $stmt1 = $conn->prepare("DELETE FROM bookings WHERE event_id = ?");
    $stmt1->bind_param("i", $id);
    $stmt1->execute();
    $stmt1->close();

    // Now delete event
    $stmt2 = $conn->prepare("DELETE FROM events WHERE id = ?");
    $stmt2->bind_param("i", $id);

    if ($stmt2->execute()) {
        $stmt2->close();
        header("Location: manage_events.php?deleted=success");
        exit;
    } else {
        $stmt2->close();
        header("Location: manage_events.php?deleted=fail");
        exit;
    }
}

// Fetch Events
$events = $conn->query("SELECT * FROM events ORDER BY event_date ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Events</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
  <style>
    body {
      margin: 0;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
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

    .search-bar {
      display: flex;
      justify-content: center;
      margin-bottom: 1.5rem;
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

    .btn {
      padding: 0.5rem 1rem;
      border-radius: 0.5rem;
      color: white;
      text-decoration: none;
      font-size: 0.9rem;
      font-weight: 600;
      transition: background 0.3s, transform 0.2s;
    }

    .edit-btn {
      background: #f59e0b;
    }

    .edit-btn:hover {
      background: #d97706;
      transform: translateY(-2px);
    }

    .delete-btn {
      background: #dc2626;
    }

    .delete-btn:hover {
      background: #b91c1c;
      transform: translateY(-2px);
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
  </style>
</head>
<body>
<div class="container animate__animated animate__fadeIn">

  <h2 class="animate__animated animate__bounceIn"><i class="fas fa-tasks mr-2"></i> Manage Events</h2>

  <?php if (isset($_GET['deleted']) && $_GET['deleted'] == 'success'): ?>
    <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4 animate__animated animate__fadeIn">
      Event deleted successfully!
    </div>
  <?php elseif (isset($_GET['deleted']) && $_GET['deleted'] == 'fail'): ?>
    <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4 animate__animated animate__fadeIn">
      Failed to delete event!
    </div>
  <?php endif; ?>

  <div class="search-bar">
    <input type="text" id="searchInput" placeholder="Search events by title or location...">
  </div>

  <table id="eventsTable">
    <thead>
      <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Event Date</th>
        <th>Location</th>
        <th>Price (₹)</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($events->num_rows > 0): ?>
        <?php while($row = $events->fetch_assoc()): ?>
          <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['title']); ?></td>
            <td><?php echo htmlspecialchars($row['event_date']); ?></td>
            <td><?php echo htmlspecialchars($row['location']); ?></td>
            <td><?php echo number_format($row['price'], 2); ?></td>
            <td>
              <a href="edit_event.php?id=<?php echo $row['id']; ?>" class="btn edit-btn">Edit</a>
              <a href="manage_events.php?delete=<?php echo $row['id']; ?>" class="btn delete-btn" onclick="return confirm('Are you sure to delete?');">Delete</a>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr>
          <td colspan="6" class="text-center text-gray-500">No events found.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>

  <div class="back animate__animated animate__fadeIn">
    <a href="dashboard.php"><i class="fas fa-arrow-left mr-2"></i>Back to Dashboard</a>
  </div>

</div>

<script>
const searchInput = document.getElementById('searchInput');
const rows = document.querySelectorAll('#eventsTable tbody tr');

searchInput.addEventListener('input', function() {
  const term = this.value.toLowerCase();
  rows.forEach(row => {
    const title = row.children[1].textContent.toLowerCase();
    const location = row.children[3].textContent.toLowerCase();
    if (title.includes(term) || location.includes(term)) {
      row.style.display = '';
    } else {
      row.style.display = 'none';
    }
  });
});
</script>

</body>
</html>