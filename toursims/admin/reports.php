<?php
include_once '../includes/header.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

// Date selection (default today)
$date = isset($_GET['date']) && !empty($_GET['date']) ? $_GET['date'] : date('Y-m-d');

$start = $date . ' 00:00:00';
$end = $date . ' 23:59:59';

// Totals
$totals_stmt = $conn->prepare("SELECT
    COUNT(*) as bookings_count,
    SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed_count,
    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_count,
    SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_count,
    IFNULL(SUM(t.price),0) as total_revenue
    FROM bookings b
    JOIN tours t ON b.tour_id = t.id
    WHERE b.booking_date BETWEEN ? AND ?");
$totals_stmt->bind_param('ss', $start, $end);
$totals_stmt->execute();
$totals = $totals_stmt->get_result()->fetch_assoc();

// Booking list
$list_stmt = $conn->prepare("SELECT b.id, b.booking_date, b.status, u.username, u.email, u.phone, t.name as tour_name, t.price
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN tours t ON b.tour_id = t.id
    WHERE b.booking_date BETWEEN ? AND ?
    ORDER BY b.booking_date DESC");
$list_stmt->bind_param('ss', $start, $end);
$list_stmt->execute();
$list_res = $list_stmt->get_result();

// CSV export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="daily_report_' . $date . '.csv"');

    $out = fopen('php://output', 'w');
    fputcsv($out, ['Booking ID','Booking Date','Status','Username','Email','Phone','Tour','Price']);
    while ($row = $list_res->fetch_assoc()) {
        fputcsv($out, [$row['id'], $row['booking_date'], $row['status'], $row['username'], $row['email'], $row['phone'], $row['tour_name'], $row['price']]);
    }
    fclose($out);
    exit();
}

?>

<div class="card">
    <div class="card-header"><h2>Daily Report</h2></div>
    <div class="card-body">
        <form method="GET" class="form-inline" style="display:flex; gap:0.5rem; align-items:center; margin-bottom:1rem;">
            <label for="date">Date:</label>
            <input type="date" id="date" name="date" value="<?php echo htmlspecialchars($date); ?>" class="form-control">
            <button type="submit" class="btn btn-primary">Generate</button>
            <a href="reports.php?date=<?php echo urlencode($date); ?>&export=csv" class="btn btn-secondary">Export CSV</a>
            <button type="button" class="btn btn-secondary" onclick="window.print();">Print</button>
        </form>

        <div style="display:flex; gap:1rem; margin-bottom:1rem;">
            <div class="card stat" style="padding:1rem;">
                <div>Bookings</div>
                <div class="stat-value"><?php echo (int) $totals['bookings_count']; ?></div>
            </div>
            <div class="card stat" style="padding:1rem;">
                <div>Confirmed</div>
                <div class="stat-value"><?php echo (int) $totals['confirmed_count']; ?></div>
            </div>
            <div class="card stat" style="padding:1rem;">
                <div>Pending</div>
                <div class="stat-value"><?php echo (int) $totals['pending_count']; ?></div>
            </div>
            <div class="card stat" style="padding:1rem;">
                <div>Revenue</div>
                <div class="stat-value">$<?php echo number_format($totals['total_revenue'], 2); ?></div>
            </div>
        </div>

        <h3>Bookings</h3>
        <?php if ($list_res && $list_res->num_rows > 0): ?>
            <table class="table" style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr style="background:#f1f1f1; text-align:left;">
                        <th>Booking ID</th>
                        <th>User</th>
                        <th>Phone</th>
                        <th>Tour</th>
                        <th>Price</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $list_res->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['id']); ?></td>
                            <td><?php echo htmlspecialchars($row['username']) . ' <br/><small>' . htmlspecialchars($row['email']) . '</small>'; ?></td>
                            <td><?php echo htmlspecialchars($row['phone']); ?></td>
                            <td><?php echo htmlspecialchars($row['tour_name']); ?></td>
                            <td>$<?php echo htmlspecialchars($row['price']); ?></td>
                            <td><?php echo htmlspecialchars($row['booking_date']); ?></td>
                            <td><?php echo htmlspecialchars($row['status']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No bookings for this date.</p>
        <?php endif; ?>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>
