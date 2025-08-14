<?php
include("../includes/config.php");
include("../includes/auth.php");

if (!isLoggedInUser()) {
    redirect('signin.php');
}

// Fetch ALL announcements without date filtering
$ads = $conn->query("SELECT * FROM upcoming_events ORDER BY event_date ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upcoming Announcements</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            padding: 2rem;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .ad-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 1rem;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
        }

        .ad-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .ad-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-top-left-radius: 1rem;
            border-top-right-radius: 1rem;
        }

        .ad-card-content {
            padding: 1.5rem;
        }

        .ad-card h3 {
            font-size: 1.5rem;
            color: #1f2937;
            margin-bottom: 0.5rem;
        }

        .ad-card p {
            color: #4b5563;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        .date-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: #3b82f6;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .back-btn {
            background: linear-gradient(45deg, #10b981, #34d399);
            transition: all 0.3s ease;
        }

        .back-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .no-announcements {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 1rem;
            padding: 2rem;
            text-align: center;
            color: #4b5563;
            font-size: 1.2rem;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-card {
            animation: fadeIn 0.5s ease-in-out;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-4xl font-bold text-center text-white mb-10">Upcoming Announcements</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if ($ads->num_rows > 0): ?>
                <?php while($row = $ads->fetch_assoc()): ?>
                    <div class="ad-card animate-card">
                        <div class="date-badge">
                            <?php 
                            $date = new DateTime($row['event_date']);
                            echo $date->format('M d, Y');
                            ?>
                        </div>
                        <?php if (!empty($row['image'])): ?>
                            <img src="../Uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="Announcement Image">
                        <?php else: ?>
                            <img src="https://images.unsplash.com/photo-1472289065668-ce650ac443d2" alt="Placeholder Image">
                        <?php endif; ?>
                        <div class="ad-card-content">
                            <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                            <p class="mb-2"><i class="fas fa-calendar-alt mr-2 text-blue-500"></i>
                                <?php echo htmlspecialchars($row['event_date']); ?>
                            </p>
                            <p><?php echo htmlspecialchars($row['description']); ?></p>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-announcements">
                    <i class="fas fa-info-circle mr-2"></i>
                    No upcoming announcements found.
                </div>
            <?php endif; ?>
        </div>

        <div class="text-center mt-10">
            <a href="dashboard.php" class="back-btn inline-flex items-center px-6 py-3 text-white rounded-lg font-semibold">
                <i class="fas fa-arrow-left mr-2"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <script>
        // Add scroll reveal animation for cards
        document.addEventListener('DOMContentLoaded', () => {
            const cards = document.querySelectorAll('.animate-card');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
            });
        });
    </script>
</body>
</html>