<?php
include_once '../includes/header.php';

if (!isLoggedIn()) {
    redirect('../login.php');
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT b.*, t.name as tour_name, t.price 
        FROM bookings b 
        JOIN tours t ON b.tour_id = t.id 
        WHERE b.user_id = '$user_id' 
        ORDER BY b.booking_date DESC";
$result = $conn->query($sql);
?>

<div class="dashboard">
    <aside class="sidebar">
        <div class="brand">My Account</div>
        <nav>
            <a href="dashboard.php" class="active"><?php echo isset($lang['my_dashboard']) ? $lang['my_dashboard'] : 'My Dashboard'; ?></a>
            <a href="manage_profile.php">Manage Profile</a>
            <a href="../index.php"><?php echo $lang['home']; ?></a>
        </nav>
    </aside>

    <main class="dashboard-main">
        <div class="topbar">
            <h2><?php echo isset($lang['my_bookings']) ? $lang['my_bookings'] : 'My Bookings'; ?></h2>
        </div>

        <?php displayAlert(); ?>

        <div class="card">
            <div class="card-header"><?php echo $lang['my_bookings']; ?></div>

            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8f9fa; text-align: left;">
                        <th style="padding: 1rem; border-bottom: 2px solid #ddd;"><?php echo $lang['tour_name']; ?></th>
                        <th style="padding: 1rem; border-bottom: 2px solid #ddd;"><?php echo $lang['price']; ?></th>
                        <th style="padding: 1rem; border-bottom: 2px solid #ddd;"><?php echo $lang['booking_date']; ?></th>
                        <th style="padding: 1rem; border-bottom: 2px solid #ddd;"><?php echo $lang['status']; ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td style="padding: 1rem; border-bottom: 1px solid #ddd;"><?php echo $row['tour_name']; ?></td>
                            <td style="padding: 1rem; border-bottom: 1px solid #ddd;">$<?php echo $row['price']; ?></td>
                            <td style="padding: 1rem; border-bottom: 1px solid #ddd;"><?php echo date('M d, Y', strtotime($row['booking_date'])); ?></td>
                            <td style="padding: 1rem; border-bottom: 1px solid #ddd;">
                                 <span style="padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem; background: <?php echo ($row['status']=='confirmed'?'#d4edda':($row['status']=='cancelled'?'#f8d7da':'#fff3cd')); ?>; color: <?php echo ($row['status']=='confirmed'?'#155724':($row['status']=='cancelled'?'#721c24':'#856404')); ?>;">
                                    <?php echo $lang[$row['status']]; // Assuming keys exist ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" style="padding: 1rem; text-align: center;"><?php echo $lang['no_bookings']; ?> <a href="../index.php"><?php echo $lang['home']; ?></a></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </main>
</div>

<?php include_once '../includes/footer.php'; ?>
