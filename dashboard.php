<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];
$fullname = $_SESSION['fullname'];

// Get counts
$stmt = $pdo->query("SELECT COUNT(*) as total_residents FROM users WHERE role = 'resident'");
$total_residents = $stmt->fetch()['total_residents'];

$stmt = $pdo->query("SELECT COUNT(*) as total_announcements FROM announcements");
$total_announcements = $stmt->fetch()['total_announcements'];

// Recent announcements
$stmt = $pdo->query("SELECT * FROM announcements ORDER BY created_at DESC LIMIT 5");
$recent_announcements = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Barangay System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dashboard">
        <header class="top-bar">
            <h1>Barangay Management System</h1>
            <div class="user-info">
                Welcome, <?php echo htmlspecialchars($fullname); ?> (<?php echo ucfirst($role); ?>)
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </header>
        <div class="dashboard-container">
            <aside class="sidebar">
                <nav>
                    <ul>
                        <li><a href="dashboard.php">🏠 Dashboard</a></li>
                        <?php if ($role == 'admin'): ?>
                            <li><a href="manage_residents.php">👥 Manage Residents</a></li>
                            <li><a href="manage_announcements.php">📢 Manage Announcements</a></li>
                        <?php else: ?>
                            <li><a href="view_announcements.php">📢 Announcements</a></li>
                        <?php endif; ?>
                        <li><a href="profile.php">👤 My Profile</a></li>
                    </ul>
                </nav>
            </aside>
            <main class="main-content">
                <div class="stats">
                    <div class="stat-card">
                        <h3>Total Residents</h3>
                        <p><?php echo $total_residents; ?></p>
                    </div>
                    <div class="stat-card">
                        <h3>Announcements</h3>
                        <p><?php echo $total_announcements; ?></p>
                    </div>
                </div>
                <div class="recent-announcements">
                    <h2>Recent Announcements</h2>
                    <?php if (count($recent_announcements) > 0): ?>
                        <?php foreach ($recent_announcements as $ann): ?>
                            <div class="announcement-item">
                                <h4><?php echo htmlspecialchars($ann['title']); ?></h4>
                                <p><?php echo nl2br(htmlspecialchars(substr($ann['content'], 0, 150))); ?>...</p>
                                <small>Posted on: <?php echo date('F j, Y', strtotime($ann['created_at'])); ?></small>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No announcements yet.</p>
                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>
</body>
</html>