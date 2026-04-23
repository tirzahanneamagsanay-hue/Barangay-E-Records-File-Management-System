<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$message = '';
// Add announcement
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_announcement'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $stmt = $pdo->prepare("INSERT INTO announcements (title, content, created_by) VALUES (?, ?, ?)");
    if ($stmt->execute([$title, $content, $_SESSION['user_id']])) {
        $message = "Announcement added.";
    } else {
        $message = "Failed to add.";
    }
}
// Delete announcement
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM announcements WHERE id = ?");
    $stmt->execute([$id]);
    $message = "Announcement deleted.";
}
// Fetch all
$stmt = $pdo->query("SELECT a.*, u.fullname FROM announcements a LEFT JOIN users u ON a.created_by = u.id ORDER BY a.created_at DESC");
$announcements = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Announcements</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dashboard">
        <header class="top-bar">
            <h1>Manage Announcements</h1>
            <div><a href="dashboard.php">← Dashboard</a> | <a href="logout.php">Logout</a></div>
        </header>
        <div class="container" style="padding:20px">
            <?php if ($message): ?>
                <div class="alert success"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            <div class="form-section">
                <h3>➕ New Announcement</h3>
                <form method="POST">
                    <input type="text" name="title" placeholder="Title" required style="width:100%; padding:8px; margin:5px 0">
                    <textarea name="content" rows="4" placeholder="Announcement content..." required style="width:100%"></textarea>
                    <button type="submit" name="add_announcement">Post Announcement</button>
                </form>
            </div>
            <div class="table-section">
                <h3>📢 All Announcements</h3>
                <table class="data-table">
                    <thead><tr><th>Title</th><th>Content</th><th>Posted By</th><th>Date</th><th>Action</th></tr></thead>
                    <tbody>
                        <?php foreach ($announcements as $ann): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($ann['title']); ?></td>
                            <td><?php echo htmlspecialchars(substr($ann['content'], 0, 80)); ?>...</td>
                            <td><?php echo htmlspecialchars($ann['fullname'] ?? 'Admin'); ?></td>
                            <td><?php echo date('M d, Y', strtotime($ann['created_at'])); ?></td>
                            <td><a href="manage_announcements.php?delete=<?php echo $ann['id']; ?>" onclick="return confirm('Delete?')" class="btn-delete">Delete</a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>