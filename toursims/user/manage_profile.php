<?php
include_once '../includes/header.php';

if (!isLoggedIn()) {
    redirect('../login.php');
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Detect whether `phone` exists in users table (backwards compatibility).
$columnCheck = $conn->query("SELECT COUNT(*) AS cnt FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'phone'")->fetch_assoc();
$hasPhone = (isset($columnCheck['cnt']) && $columnCheck['cnt'] > 0);

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $new_username = sanitize($conn, $_POST['username'] ?? '');
    $new_email = sanitize($conn, $_POST['email'] ?? '');
    $new_phone = sanitize($conn, $_POST['phone'] ?? '');

    if (empty($new_username) || empty($new_email)) {
        $error = 'Username and email are required.';
    } else {
        // Check if email is used by another user
        $check = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1");
        $check->bind_param('si', $new_email, $user_id);
        $check->execute();
        $check_res = $check->get_result();

        if ($check_res && $check_res->num_rows > 0) {
            $error = 'Email is already in use by another account.';
        } else {
            if ($hasPhone) {
                $up = $conn->prepare("UPDATE users SET username = ?, email = ?, phone = ? WHERE id = ?");
                $up->bind_param('sssi', $new_username, $new_email, $new_phone, $user_id);
            } else {
                $up = $conn->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
                $up->bind_param('ssi', $new_username, $new_email, $user_id);
            }

            if ($up->execute()) {
                $success = 'Profile updated successfully.';
            } else {
                $error = 'Failed to update profile.';
            }
        }
    }
}

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (empty($current) || empty($new) || empty($confirm)) {
        $error = 'Please fill all password fields.';
    } elseif ($new !== $confirm) {
        $error = 'New passwords do not match.';
    } else {
        $stmt = $conn->prepare("SELECT password FROM users WHERE id = ? LIMIT 1");
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res->fetch_assoc();

        if (!$row || !password_verify($current, $row['password'])) {
            $error = 'Current password is incorrect.';
        } else {
            $hash = password_hash($new, PASSWORD_DEFAULT);
            $up = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $up->bind_param('si', $hash, $user_id);
            if ($up->execute()) {
                $success = 'Password updated successfully.';
            } else {
                $error = 'Failed to update password.';
            }
        }
    }
}

// Fetch user info
$query = "SELECT username, email, created_at";
if ($hasPhone) {
    $query .= ", phone";
}
$query .= " FROM users WHERE id = ? LIMIT 1";

$stmt = $conn->prepare($query);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();
if (!$hasPhone) {
    $user['phone'] = ''; // Keep template compatible.
}
?>

<div class="card" style="max-width:600px; margin:2rem auto;">
    <div class="card-header"><h2>Manage Profile</h2></div>
    <div class="card-body">
        <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>

        <h3>Edit Profile</h3>
        <form method="POST" action="">
            <input type="hidden" name="update_profile" value="1">
            <div class="form-group">
                <label for="username"><?php echo $lang['username'] ?? 'Username'; ?></label>
                <input type="text" name="username" id="username" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" required>
            </div>
            <div class="form-group">
                <label for="email"><?php echo $lang['email'] ?? 'Email'; ?></label>
                <input type="email" name="email" id="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>
            <?php if ($hasPhone): ?>
                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="text" name="phone" id="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>">
                </div>
            <?php endif; ?>
            <button type="submit" class="btn btn-primary">Save Profile</button>
        </form>

        <hr />
        <h3>Reset Password</h3>
        <form method="POST" action="">
            <input type="hidden" name="change_password" value="1">
            <div class="form-group">
                <label for="current_password">Current Password</label>
                <input type="password" name="current_password" id="current_password" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="new_password">New Password</label>
                <input type="password" name="new_password" id="new_password" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirm New Password</label>
                <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Change Password</button>
        </form>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>
