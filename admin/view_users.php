<?php
include("../includes/config.php");
include("../includes/auth.php");

if (!isLoggedInAdmin()) {
    redirect('login.php');
}

// Fetch all users
$users = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Users</title>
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
      cursor: pointer;
      position: relative;
    }

    th:hover {
      background: linear-gradient(to right, #4338ca, #6d28d9);
    }

    th .sort-icon {
      margin-left: 0.5rem;
      font-size: 0.8rem;
      opacity: 0.7;
    }

    tr {
      transition: background 0.3s;
    }

    tr:hover {
      background: #f3f4f6;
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

      th, td {
        padding: 0.75rem;
        font-size: 0.9rem;
      }
    }
  </style>
</head>
<body>
  <div class="container animate__animated animate__fadeIn">
    <h2 class="animate__animated animate__bounceIn"><i class="fas fa-users mr-2"></i>View Users</h2>

    <div class="search-bar">
      <input type="text" id="searchInput" placeholder="Search users by name or email...">
    </div>

    <table id="usersTable">
      <thead>
        <tr>
          <th data-sort="id">User ID<i class="fas fa-sort sort-icon"></i></th>
          <th data-sort="name">Name<i class="fas fa-sort sort-icon"></i></th>
          <th data-sort="email">Email<i class="fas fa-sort sort-icon"></i></th>
          <th data-sort="created_at">Joined On<i class="fas fa-sort sort-icon"></i></th>
        </tr>
      </thead>
      <tbody>
        <?php if ($users->num_rows > 0): ?>
          <?php while($row = $users->fetch_assoc()): ?>
            <tr class="animate__animated animate__fadeIn" data-name="<?php echo htmlspecialchars(strtolower($row['name'])); ?>" data-email="<?php echo htmlspecialchars(strtolower($row['email'])); ?>">
              <td><?php echo $row['id']; ?></td>
              <td><?php echo htmlspecialchars($row['name']); ?></td>
              <td><?php echo htmlspecialchars($row['email']); ?></td>
              <td><?php echo $row['created_at']; ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="4" class="no-results">No users found.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>

    <div class="back animate__animated animate__fadeIn">
      <a href="dashboard.php"><i class="fas fa-arrow-left mr-2"></i>Back to Dashboard</a>
    </div>
  </div>

  <script>
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    const rows = document.querySelectorAll('#usersTable tbody tr');

    searchInput.addEventListener('input', function() {
      const searchTerm = this.value.toLowerCase();
      let hasResults = false;

      rows.forEach(row => {
        const name = row.getAttribute('data-name');
        const email = row.getAttribute('data-email');
        if (name.includes(searchTerm) || email.includes(searchTerm)) {
          row.style.display = '';
          hasResults = true;
        } else {
          row.style.display = 'none';
        }
      });

      const noResultsRow = document.querySelector('.no-results');
      if (!hasResults && !noResultsRow) {
        const tbody = document.querySelector('#usersTable tbody');
        const noResults = document.createElement('tr');
        noResults.innerHTML = '<td colspan="4" class="no-results">No users found.</td>';
        tbody.appendChild(noResults);
      } else if (hasResults && noResultsRow) {
        noResultsRow.remove();
      }
    });

    // Sorting functionality
    const headers = document.querySelectorAll('#usersTable th');
    headers.forEach(header => {
      header.addEventListener('click', () => {
        const sortKey = header.getAttribute('data-sort');
        const sortIcon = header.querySelector('.sort-icon');
        const isAscending = !sortIcon.classList.contains('fa-sort-up');
        
        // Toggle sort icon
        headers.forEach(h => h.querySelector('.sort-icon').className = 'fas fa-sort sort-icon');
        sortIcon.className = `fas ${isAscending ? 'fa-sort-up' : 'fa-sort-down'} sort-icon`;

        // Get all rows
        const tbody = document.querySelector('#usersTable tbody');
        const rowsArray = Array.from(tbody.querySelectorAll('tr'));

        // Sort rows
        rowsArray.sort((a, b) => {
          let aValue = a.querySelector(`td:nth-child(${Array.from(headers).indexOf(header) + 1})`).textContent;
          let bValue = b.querySelector(`td:nth-child(${Array.from(headers).indexOf(header) + 1})`).textContent;

          if (sortKey === 'id') {
            aValue = parseInt(aValue);
            bValue = parseInt(bValue);
          } else if (sortKey === 'created_at') {
            aValue = new Date(aValue);
            bValue = new Date(bValue);
          }

          if (isAscending) {
            return aValue > bValue ? 1 : -1;
          } else {
            return aValue < bValue ? 1 : -1;
          }
        });

        // Re-append sorted rows
        tbody.innerHTML = '';
        rowsArray.forEach(row => tbody.appendChild(row));
      });
    });

    // Animate table rows on load
    const tableRows = document.querySelectorAll('#usersTable tbody tr');
    tableRows.forEach((row, index) => {
      row.style.animationDelay = `${index * 0.1}s`;
    });
  </script>
</body>
</html>