<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$message = '';
$msg_type = '';

// Handle Add Resident
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_resident'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $fullname = trim($_POST['fullname']);
    $address = trim($_POST['address']);
    $contact = trim($_POST['contact']);
    $birthdate = $_POST['birthdate'];
    $gender = $_POST['gender'];

    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        $message = "Username already exists!";
        $msg_type = "error";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, password, fullname, address, contact, birthdate, gender, role) VALUES (?, ?, ?, ?, ?, ?, ?, 'resident')");
        if ($stmt->execute([$username, $hashed, $fullname, $address, $contact, $birthdate, $gender])) {
            $message = "Resident added successfully!";
            $msg_type = "success";
        } else {
            $message = "Failed to add resident.";
            $msg_type = "error";
        }
    }
}

// Handle Delete Resident
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'resident'");
    if ($stmt->execute([$id])) {
        $message = "Resident deleted successfully.";
        $msg_type = "success";
    } else {
        $message = "Delete failed.";
        $msg_type = "error";
    }
}

// Fetch all residents
$stmt = $pdo->prepare("SELECT * FROM users WHERE role = 'resident' ORDER BY created_at DESC");
$stmt->execute();
$residents = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Residents - Admin</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dashboard">
        <header class="top-bar">
            <h1>Manage Residents</h1>
            <div><a href="dashboard.php" class="back-link">← Back to Dashboard</a> | <a href="logout.php">Logout</a></div>
        </header>
        <div class="container" style="padding: 20px;">
            <?php if ($message): ?>
                <div class="alert <?php echo $msg_type; ?>"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <div class="form-section">
                <h3>➕ Add New Resident</h3>
                <form method="POST" class="inline-form">
                    <input type="text" name="username" placeholder="Username" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <input type="text" name="fullname" placeholder="Full Name" required>
                    <input type="text" name="address" placeholder="Address" required>
                    <input type="text" name="contact" placeholder="Contact" required>
                    <input type="date" name="birthdate" required>
                    <select name="gender" required>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                    <button type="submit" name="add_resident">Add Resident</button>
                </form>
            </div>

            <div class="table-section">
                <h3>📋 Resident List</h3>
                <table class="data-table">
                    <thead>
                        <tr><th>ID</th><th>Username</th><th>Full Name</th><th>Contact</th><th>Address</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($residents as $r): ?>
                        <tr>
                            <td><?php echo $r['id']; ?></td>
                            <td><?php echo htmlspecialchars($r['username']); ?></td>
                            <td><?php echo htmlspecialchars($r['fullname']); ?></td>
                            <td><?php echo htmlspecialchars($r['contact']); ?></td>
                            <td><?php echo htmlspecialchars(substr($r['address'], 0, 30)); ?>...</td>
                            <td>
                                <a href="edit_resident.php?id=<?php echo $r['id']; ?>" class="btn-edit">Edit</a>
                                <a href="manage_residents.php?delete=<?php echo $r['id']; ?>" class="btn-delete" onclick="return confirm('Delete this resident?')">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>