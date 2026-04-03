<?php
include_once '../includes/header.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

// Get counts
$start_date = date('Y-m-d 00:00:00');
$end_date = date('Y-m-d 23:59:59');

$users_count = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='user'")->fetch_assoc()['count'];
$tours_count = $conn->query("SELECT COUNT(*) as count FROM tours")->fetch_assoc()['count'];
$bookings_count = $conn->query("SELECT COUNT(*) as count FROM bookings")->fetch_assoc()['count'];
?>

<div class="row" style="display: flex; gap: 1rem; margin-bottom: 2rem;">
    <div class="card" style="flex: 1; text-align: center; background: #d3d3d3;">
        <h3><?php echo $lang['total_users']; ?></h3>
        <p style="font-size: 2rem; font-weight: bold; color: var(--accent-color);"><?php echo $users_count; ?></p>
    </div>
    <div class="card" style="flex: 1; text-align: center; background: #d3d3d3;">
        <h3><?php echo $lang['total_tours']; ?></h3>
        <p style="font-size: 2rem; font-weight: bold; color: var(--secondary-color);"><?php echo $tours_count; ?></p>
    </div>
    <div class="card" style="flex: 1; text-align: center; background: #d3d3d3;">
        <h3><?php echo $lang['total_bookings']; ?></h3>
        <p style="font-size: 2rem; font-weight: bold; color: #27ae60;"><?php echo $bookings_count; ?></p>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header"><?php echo $lang['admin_actions']; ?></div>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <a href="manage_tours.php" class="btn btn-primary"><?php echo $lang['manage_tours']; ?></a>
                <a href="bookings.php" class="btn btn-primary"><?php echo $lang['view_bookings']; ?></a>
                <a href="manage_users.php" class="btn btn-primary">Manage Users</a>
                <a href="reports.php" class="btn btn-primary">Daily Reports</a>
                <a href="../user/manage_profile.php" class="btn btn-primary">Manage Profile</a>
                <!-- <a href="reports.php" class="btn btn-secondary">Generate Reports</a> -->
            </div>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>
