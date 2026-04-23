<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND role = 'resident'");
$stmt->execute([$id]);
$resident = $stmt->fetch();

if (!$resident) {
    header("Location: manage_residents.php");
    exit();
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $_POST['fullname'];
    $address = $_POST['address'];
    $contact = $_POST['contact'];
    $birthdate = $_POST['birthdate'];
    $gender = $_POST['gender'];
    $new_password = $_POST['password'];

    if (!empty($new_password)) {
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET fullname=?, address=?, contact=?, birthdate=?, gender=?, password=? WHERE id=?");
        $stmt->execute([$fullname, $address, $contact, $birthdate, $gender, $hashed, $id]);
    } else {
        $stmt = $pdo->prepare("UPDATE users SET fullname=?, address=?, contact=?, birthdate=?, gender=? WHERE id=?");
        $stmt->execute([$fullname, $address, $contact, $birthdate, $gender, $id]);
    }
    $message = "Resident updated successfully!";
    // Refresh data
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $resident = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Resident</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="form-card">
            <h2>Edit Resident</h2>
            <?php if ($message): ?>
                <div class="alert success"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            <form method="POST">
                <input type="text" name="fullname" value="<?php echo htmlspecialchars($resident['fullname']); ?>" required>
                <textarea name="address" rows="3" required><?php echo htmlspecialchars($resident['address']); ?></textarea>
                <input type="text" name="contact" value="<?php echo htmlspecialchars($resident['contact']); ?>" required>
                <label>Birthdate:</label>
                <input type="date" name="birthdate" value="<?php echo $resident['birthdate']; ?>" required>
                <select name="gender" required>
                    <option value="Male" <?php echo $resident['gender']=='Male'?'selected':''; ?>>Male</option>
                    <option value="Female" <?php echo $resident['gender']=='Female'?'selected':''; ?>>Female</option>
                    <option value="Other" <?php echo $resident['gender']=='Other'?'selected':''; ?>>Other</option>
                </select>
                <input type="password" name="password" placeholder="New password (leave blank to keep current)">
                <button type="submit">Update Resident</button>
                <a href="manage_residents.php" class="cancel-link">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>