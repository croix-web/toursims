<?php
include_once '../includes/header.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

// Handle Status Update
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = sanitize($conn, $_GET['id']);
    $action = sanitize($conn, $_GET['action']);
    
    $status = ($action == 'confirm') ? 'confirmed' : 'cancelled';
    $sql = "UPDATE bookings SET status='$status' WHERE id='$id'";
    
    if ($conn->query($sql) && $status == 'confirmed') {
        // Fetch user phone number details
        $details_sql = "SELECT u.phone, u.username, t.name as tour_name 
                        FROM bookings b
                        JOIN users u ON b.user_id = u.id
                        JOIN tours t ON b.tour_id = t.id
                        WHERE b.id = '$id'";
        $details = $conn->query($details_sql)->fetch_assoc();
        
        if ($details && $details['phone']) {
            $msg = "Hello {$details['username']}, your booking for '{$details['tour_name']}' has been APPROVED! Pack your bags!";
            sendSMS($details['phone'], $msg);
        }
    }
    
    redirect('bookings.php');
}

$sql = "SELECT b.*, u.username, t.name as tour_name 
        FROM bookings b 
        JOIN users u ON b.user_id = u.id 
        JOIN tours t ON b.tour_id = t.id 
        ORDER BY b.booking_date DESC";
$result = $conn->query($sql);
?>

<div class="card">
    <div class="card-header"><?php echo $lang['all_bookings']; ?></div>
    
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f8f9fa; text-align: left;">
                <th style="padding: 1rem; border-bottom: 2px solid #ddd;"><?php echo $lang['user']; ?></th>
                <th style="padding: 1rem; border-bottom: 2px solid #ddd;"><?php echo $lang['tour']; ?></th>
                <th style="padding: 1rem; border-bottom: 2px solid #ddd;"><?php echo $lang['date']; ?></th>
                <th style="padding: 1rem; border-bottom: 2px solid #ddd;"><?php echo $lang['status']; ?></th>
                <th style="padding: 1rem; border-bottom: 2px solid #ddd;"><?php echo $lang['actions']; ?></th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td style="padding: 1rem; border-bottom: 1px solid #ddd;"><?php echo $row['username']; ?></td>
                    <td style="padding: 1rem; border-bottom: 1px solid #ddd;"><?php echo $row['tour_name']; ?></td>
                    <td style="padding: 1rem; border-bottom: 1px solid #ddd;"><?php echo date('M d, Y', strtotime($row['booking_date'])); ?></td>
                    <td style="padding: 1rem; border-bottom: 1px solid #ddd;">
                        <span style="padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem; background: <?php echo ($row['status']=='confirmed'?'#d4edda':($row['status']=='cancelled'?'#f8d7da':'#fff3cd')); ?>; color: <?php echo ($row['status']=='confirmed'?'#155724':($row['status']=='cancelled'?'#721c24':'#856404')); ?>;">
                            <?php echo $lang[$row['status']]; // Assuming 'confirmed', 'pending', 'cancelled' are keys in lang ?>
                        </span>
                    </td>
                    <td style="padding: 1rem; border-bottom: 1px solid #ddd;">
                        <?php if($row['status'] == 'pending'): ?>
                            <a href="?action=confirm&id=<?php echo $row['id']; ?>" class="btn btn-primary" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;"><?php echo $lang['confirm']; ?></a>
                            <a href="?action=cancel&id=<?php echo $row['id']; ?>" class="btn btn-danger" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;"><?php echo $lang['cancel']; ?></a>
                        <?php else: ?>
                            <?php echo $lang['action_taken']; ?>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5" style="padding: 1rem; text-align: center;"><?php echo $lang['no_bookings']; ?></td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include_once '../includes/footer.php'; ?>
