<?php
include("../includes/config.php");
include("../includes/auth.php");

if (!isLoggedInAdmin()) {
    redirect('login.php');
}

// Handle delete action
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);

    // Fetch image first to delete from folder
    $result = $conn->query("SELECT image FROM upcoming_events WHERE id = $delete_id");
    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        if (!empty($row['image']) && file_exists("../Uploads/" . $row['image'])) {
            unlink("../Uploads/" . $row['image']);
        }
    }

    // Delete from database
    $conn->query("DELETE FROM upcoming_events WHERE id = $delete_id");

    header("Location: manage_upcoming_announcements.php");
    exit;
}

// Fetch all upcoming announcements
$ads = $conn->query("SELECT * FROM upcoming_events ORDER BY event_date ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Upcoming Announcements</title>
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

    img {
      width: 120px;
      height: 80px;
      object-fit: cover;
      border-radius: 0.5rem;
      border: 1px solid #e5e7eb;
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

    .description {
      max-width: 200px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .description:hover {
      white-space: normal;
      overflow: visible;
      text-overflow: unset;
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

    .modal-content button,
    .modal-content a {
      padding: 0.6rem 1.2rem;
      border-radius: 0.5rem;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      margin: 0.5rem;
      text-decoration: none;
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

      th, td {
        padding: 0.75rem;
        font-size: 0.9rem;
      }

      .btn {
        padding: 0.4rem 0.8rem;
        font-size: 0.8rem;
      }

      img {
        width: 80px;
        height: 60px;
      }

      .description {
        max-width: 100px;
      }
    }
  </style>
</head>
<body>
  <div class="container animate__animated animate__fadeIn">
    <h2 class="animate__animated animate__bounceIn"><i class="fas fa-bullhorn mr-2"></i>Manage Upcoming Announcements</h2>

    <div class="search-bar">
      <input type="text" id="searchInput" placeholder="Search announcements by title or description...">
    </div>

    <table id="adsTable">
      <thead>
        <tr>
          <th>ID</th>
          <th>Image</th>
          <th>Title</th>
          <th>Date</th>
          <th>Description</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($ads->num_rows > 0): ?>
          <?php while($row = $ads->fetch_assoc()): ?>
            <tr class="animate__animated animate__fadeIn" data-title="<?php echo htmlspecialchars(strtolower($row['title'])); ?>" data-description="<?php echo htmlspecialchars(strtolower($row['description'])); ?>">
              <td><?php echo $row['id']; ?></td>
              <td>
                <?php if (!empty($row['image'])): ?>
                  <img src="../Uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="Ad Image">
                <?php else: ?>
                  No Image
                <?php endif; ?>
              </td>
              <td><?php echo htmlspecialchars($row['title']); ?></td>
              <td><?php echo htmlspecialchars($row['event_date']); ?></td>
              <td class="description"><?php echo htmlspecialchars($row['description']); ?></td>
              <td>
                <button class="btn delete-btn" onclick="showDeleteModal(<?php echo $row['id']; ?>)"><i class="fas fa-trash mr-1"></i>Delete</button>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" class="no-results">No upcoming announcements found.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>

    <div class="back animate__animated animate__fadeIn">
      <a href="dashboard.php"><i class="fas fa-arrow-left mr-2"></i>Back to Dashboard</a>
    </div>
  </div>

  <!-- Delete Confirmation Modal -->
  <div id="deleteModal" class="modal">
    <div class="modal-content">
      <h3>Confirm Deletion</h3>
      <p>Are you sure you want to delete this announcement?</p>
      <a id="confirmDelete" class="confirm">Yes, Delete</a>
      <button class="cancel" onclick="hideDeleteModal()">Cancel</button>
    </div>
  </div>

  <script>
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    const rows = document.querySelectorAll('#adsTable tbody tr');

    searchInput.addEventListener('input', function() {
      const searchTerm = this.value.toLowerCase();
      let hasResults = false;

      rows.forEach(row => {
        const title = row.getAttribute('data-title');
        const description = row.getAttribute('data-description');
        if (title.includes(searchTerm) || description.includes(searchTerm)) {
          row.style.display = '';
          hasResults = true;
        } else {
          row.style.display = 'none';
        }
      });

      const noResultsRow = document.querySelector('.no-results');
      if (!hasResults && !noResultsRow) {
        const tbody = document.querySelector('#adsTable tbody');
        const noResults = document.createElement('tr');
        noResults.innerHTML = '<td colspan="6" class="no-results">No announcements found.</td>';
        tbody.appendChild(noResults);
      } else if (hasResults && noResultsRow) {
        noResultsRow.remove();
      }
    });

    // Show delete modal
    function showDeleteModal(id) {
      const modal = document.getElementById('deleteModal');
      const confirmButton = document.getElementById('confirmDelete');
      confirmButton.href = `manage_upcoming_announcements.php?delete_id=${id}`;
      modal.style.display = 'flex';
    }

    // Hide delete modal
    function hideDeleteModal() {
      document.getElementById('deleteModal').style.display = 'none';
    }

    // Close modal when clicking outside
    document.getElementById('deleteModal').addEventListener('click', function(e) {
      if (e.target === this) {
        hideDeleteModal();
      }
    });

    // Animate table rows on load
    const tableRows = document.querySelectorAll('#adsTable tbody tr');
    tableRows.forEach((row, index) => {
      row.style.animationDelay = `${index * 0.1}s`;
    });
  </script>
</body>
</html>