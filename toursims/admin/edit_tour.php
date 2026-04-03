<?php
include_once '../includes/header.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$id = isset($_GET['id']) ? sanitize($conn, $_GET['id']) : null;
if (!$id) {
    redirect('manage_tours.php');
}

$tour = $conn->query("SELECT * FROM tours WHERE id='$id'")->fetch_assoc();
if (!$tour) {
    echo "<div class='alert alert-danger'>Tour not found!</div>";
    include_once '../includes/footer.php';
    exit();
}

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = sanitize($conn, $_POST['name']);
    $description = sanitize($conn, $_POST['description']);
    $price = sanitize($conn, $_POST['price']);
    $duration = sanitize($conn, $_POST['duration']);
    $location = sanitize($conn, $_POST['location']);
    
    $image_update = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_nam = basename($_FILES["image"]["name"]);
        $imageFileType = strtolower(pathinfo($file_nam,PATHINFO_EXTENSION));
        $unique_name = uniqid() . '.' . $imageFileType;
        $target_file = $target_dir . $unique_name;
        
        $allowed = array("jpg", "jpeg", "png", "gif");
        if(!in_array($imageFileType, $allowed)) {
            $error = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        } else {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image_update = ", image='$unique_name'";
            } else {
                $error = "Error uploading image.";
            }
        }
    }

    if (!$error) {
        $sql = "UPDATE tours SET name='$name', description='$description', price='$price', duration='$duration', location='$location' $image_update WHERE id='$id'";

        if ($conn->query($sql) === TRUE) {
            $success = "Tour updated successfully!";
            // Refresh data
            $tour = $conn->query("SELECT * FROM tours WHERE id='$id'")->fetch_assoc();
        } else {
            $error = "Error updating tour: " . $conn->error;
        }
    }
}
?>

<div class="card">
    <div class="card-header"><?php echo $lang['edit_tour']; ?></div>
    
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST" action="" enctype="multipart/form-data">
        <div class="form-group">
            <label><?php echo $lang['tour_name']; ?></label>
            <input type="text" name="name" class="form-control" value="<?php echo $tour['name']; ?>" required>
        </div>
        <div class="form-group">
            <label><?php echo $lang['description']; ?></label>
            <textarea name="description" class="form-control" rows="3" required><?php echo $tour['description']; ?></textarea>
        </div>
        <div class="row" style="display: flex; gap: 1rem;">
            <div class="form-group" style="flex: 1;">
                <label><?php echo $lang['price']; ?> ($)</label>
                <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $tour['price']; ?>" required>
            </div>
            <div class="form-group" style="flex: 1;">
                <label><?php echo $lang['duration']; ?></label>
                <input type="text" name="duration" class="form-control" value="<?php echo $tour['duration']; ?>" required>
            </div>
        </div>
        <div class="form-group">
            <label><?php echo $lang['location']; ?></label>
            <input type="text" name="location" class="form-control" value="<?php echo $tour['location']; ?>" required>
        </div>
        <div class="form-group">
            <label><?php echo $lang['current_image']; ?></label><br>
            <?php if($tour['image']): ?>
                <img src="../uploads/<?php echo $tour['image']; ?>" width="100" style="margin-bottom: 0.5rem;"><br>
            <?php endif; ?>
            <label><?php echo $lang['change_image']; ?></label>
            <input type="file" name="image" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary"><?php echo $lang['update_tour']; ?></button>
        <a href="manage_tours.php" class="btn btn-secondary"><?php echo $lang['back']; ?></a>
    </form>
</div>

<?php include_once '../includes/footer.php'; ?>
