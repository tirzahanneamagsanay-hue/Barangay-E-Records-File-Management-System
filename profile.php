<?php
session_start();
require_once 'config/db.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $_POST['fullname'];
    $address = $_POST['address'];
    $contact = $_POST['contact'];
    $birthdate = $_POST['birthdate'];
    $gender = $_POST['gender'];
    $stmt = $pdo->prepare("UPDATE users SET fullname=?, address=?, contact=?, birthdate=?, gender=? WHERE id=?");
    if ($stmt->execute([$fullname, $address, $contact, $birthdate, $gender, $user_id])) {
        $_SESSION['fullname'] = $fullname;
        $message = "Profile updated successfully!";
        // refresh user data
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();
    } else {
        $message = "Update failed.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="form-card">
            <h2>Edit Profile</h2>
            <?php if ($message): ?>
                <div class="alert success"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            <form method="POST">
                <input type="text" name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
                <textarea name="address" rows="3" required><?php echo htmlspecialchars($user['address']); ?></textarea>
                <input type="text" name="contact" value="<?php echo htmlspecialchars($user['contact']); ?>" required>
                <label>Birthdate:</label>
                <input type="date" name="birthdate" value="<?php echo $user['birthdate']; ?>" required>
                <select name="gender" required>
                    <option value="Male" <?php echo $user['gender']=='Male'?'selected':''; ?>>Male</option>
                    <option value="Female" <?php echo $user['gender']=='Female'?'selected':''; ?>>Female</option>
                    <option value="Other" <?php echo $user['gender']=='Other'?'selected':''; ?>>Other</option>
                </select>
                <button type="submit">Update Profile</button>
                <a href="dashboard.php" class="cancel-link">Back to Dashboard</a>
            </form>
        </div>
    </div>
</body>
</html>