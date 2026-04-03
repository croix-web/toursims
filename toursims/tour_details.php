<?php
include_once 'includes/header.php';

$id = isset($_GET['id']) ? sanitize($conn, $_GET['id']) : null;
if (!$id) {
    redirect('index.php');
}

$tour = $conn->query("SELECT * FROM tours WHERE id='$id'")->fetch_assoc();
if (!$tour) {
    echo "<div class='alert alert-danger'>Tour not found!</div>";
    include_once 'includes/footer.php';
    exit();
}

// Handle Booking
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['book_now'])) {
    if (!isLoggedIn()) {
        redirect('login.php');
    }
    
    $user_id = $_SESSION['user_id'];
    $tour_id = $tour['id'];
    
    // Check if already booked
    $check = $conn->query("SELECT * FROM bookings WHERE user_id='$user_id' AND tour_id='$tour_id' AND status!='cancelled'");
    if ($check->num_rows > 0) {
        $error = "You have already booked this tour.";
    } else {
        $sql = "INSERT INTO bookings (user_id, tour_id) VALUES ('$user_id', '$tour_id')";
        if ($conn->query($sql)) {
            $_SESSION['success'] = "Booking request submitted successfully!";
            redirect('user/dashboard.php');
        } else {
            $error = "Error booking: " . $conn->error;
        }
    }
}
?>

<div class="card">
    <div style="display: flex; gap: 2rem; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 300px;">
            <?php if($tour['image']): ?>
                <img src="uploads/<?php echo $tour['image']; ?>" style="width: 100%; border-radius: 8px;">
            <?php else: ?>
                <div style="height: 300px; background: #eee; border-radius: 8px; display: flex; align-items: center; justify-content: center;">No Image</div>
            <?php endif; ?>
        </div>
        
        <div style="flex: 1; min-width: 300px;">
            <h1 style="margin-top: 0; color: var(--primary-color);"><?php echo $tour['name']; ?></h1>
            <p style="font-size: 1.25rem; font-weight: bold; color: var(--accent-color);">$<?php echo $tour['price']; ?></p>
            <p><strong><?php echo $lang['duration']; ?>:</strong> <?php echo $tour['duration']; ?></p>
            <p><strong><?php echo $lang['location']; ?>:</strong> <?php echo $tour['location']; ?></p>
            
            <hr>
            
            <h3><?php echo $lang['description']; ?></h3>
            <p><?php echo nl2br($tour['description']); ?></p>
            
            <?php if(isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <button type="submit" name="book_now" class="btn btn-primary" style="font-size: 1.2rem; padding: 1rem 2rem;"><?php echo $lang['book_now']; ?></button>
            </form>
        </div>
    </div>
</div>

<?php include_once 'includes/footer.php'; ?>
