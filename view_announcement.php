<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once 'config/db.php';
$stmt = $pdo->query("SELECT a.*, u.fullname FROM announcements a LEFT JOIN users u ON a.created_by = u.id ORDER BY a.created_at DESC");
$announcements = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Barangay Announcements</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dashboard">
        <header class="top-bar">
            <h1>Barangay Announcements</h1>
            <div><a href="dashboard.php">Back to Dashboard</a> | <a href="logout.php">Logout</a></div>
        </header>
        <div class="container announcements-page">
            <?php if (count($announcements) > 0): ?>
                <?php foreach ($announcements as $ann): ?>
                    <div class="announcement-card">
                        <h3><?php echo htmlspecialchars($ann['title']); ?></h3>
                        <p><?php echo nl2br(htmlspecialchars($ann['content'])); ?></p>
                        <small>Posted by <?php echo htmlspecialchars($ann['fullname'] ?? 'Admin'); ?> on <?php echo date('F j, Y', strtotime($ann['created_at'])); ?></small>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No announcements yet.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>