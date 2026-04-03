<?php
include_once '../includes/header.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

// Fetch users
$result = $conn->query("SELECT id, username, email, role, created_at FROM users ORDER BY id DESC");
?>

<div class="card">
    <div class="card-header"><h2>Manage Users</h2></div>
    <div class="card-body">
        <?php displayAlert(); ?>
        <?php if ($result && $result->num_rows > 0): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th><?php echo $lang['username'] ?? 'Username'; ?></th>
                        <th><?php echo $lang['email'] ?? 'Email'; ?></th>
                        <th><?php echo $lang['actions'] ?? 'Actions'; ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($user = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['id']); ?></td>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td>
                                <a href="view_user.php?id=<?php echo urlencode($user['id']); ?>" class="btn btn-sm btn-secondary">View Profile</a>
                                <a href="login_as_user.php?id=<?php echo urlencode($user['id']); ?>" class="btn btn-sm btn-warning" onclick="return confirm('Login as this user? You will be impersonating them.');">Login as User</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No users found.</p>
        <?php endif; ?>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>
