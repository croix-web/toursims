<?php
include_once '../includes/header.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = 'User ID missing.';
    redirect('manage_users.php');
}

$id = (int) $_GET['id'];

// Detect whether `phone` exists in the users table to avoid SQL errors on older schemas.
$columnCheck = $conn->query("SELECT COUNT(*) AS cnt FROM INFORMATION_SCHEMA.COLUMNS " .
    "WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'phone'")->fetch_assoc();
$hasPhone = (isset($columnCheck['cnt']) && $columnCheck['cnt'] > 0);

$query = "SELECT id, username, email, role, created_at";
if ($hasPhone) {
    $query .= ", phone";
}
$query .= " FROM users WHERE id = ? LIMIT 1";

$stmt = $conn->prepare($query);
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();

if (!$user) {
    $_SESSION['error'] = 'User not found.';
    redirect('manage_users.php');
}
?>

<div class="card">
    <div class="card-header"><h2>User Profile</h2></div>
    <div class="card-body">
        <?php displayAlert(); ?>
        <p><strong><?php echo $lang['username'] ?? 'Username'; ?>:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
        <p><strong><?php echo $lang['email'] ?? 'Email'; ?>:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        <?php if ($hasPhone && isset($user['phone'])): ?>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
        <?php else: ?>
            <p><strong>Phone:</strong> N/A</p>
        <?php endif; ?>
        <p><strong>Role:</strong> <?php echo htmlspecialchars($user['role']); ?></p>
        <p><strong>Registered:</strong> <?php echo htmlspecialchars($user['created_at']); ?></p>

        <a href="manage_users.php" class="btn btn-secondary"><?php echo $lang['back'] ?? 'Back'; ?></a>
        <a href="login_as_user.php?id=<?php echo urlencode($user['id']); ?>" class="btn btn-warning" onclick="return confirm('Login as this user? You will be impersonating them.');">Login as User</a>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>
