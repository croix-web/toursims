<?php
include_once '../includes/header.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$error = '';
$success = '';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = sanitize($conn, $_GET['delete']);
    $sql = "DELETE FROM tours WHERE id = '$id'";
    if ($conn->query($sql) === TRUE) {
        $success = "Tour deleted successfully!";
    } else {
        $error = "Error deleting tour: " . $conn->error;
    }
}

// Handle Add
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_tour'])) {
    $name = sanitize($conn, $_POST['name']);
    $description = sanitize($conn, $_POST['description']); // Description might need HTML, but sanitizing for now
    $price = sanitize($conn, $_POST['price']);
    $duration = sanitize($conn, $_POST['duration']);
    $location = sanitize($conn, $_POST['location']);
    
// Image Upload
    $image = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_nam = basename($_FILES["image"]["name"]);
        $imageFileType = strtolower(pathinfo($file_nam,PATHINFO_EXTENSION));
        $unique_name = uniqid() . '.' . $imageFileType;
        $target_file = $target_dir . $unique_name;
        
        // Allow certain file formats
        $allowed = array("jpg", "jpeg", "png", "gif");
        if(!in_array($imageFileType, $allowed)) {
            $error = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        } else {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image = $unique_name;
            } else {
                $error = "Error uploading image.";
            }
        }
    }

    if (!$error) {
        $sql = "INSERT INTO tours (name, description, price, duration, location, image) VALUES ('$name', '$description', '$price', '$duration', '$location', '$image')";
        if ($conn->query($sql) === TRUE) {
            $success = "Tour added successfully!";
        } else {
            $error = "Error adding tour: " . $conn->error;
        }
    }
}

// Fetch Tours
$tours = $conn->query("SELECT * FROM tours ORDER BY created_at DESC");
?>

<div class="card">
    <div class="card-header"><?php echo $lang['manage_tours']; ?></div>
    
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <!-- Add Tour Form -->
    <details style="margin-bottom: 2rem; border: 1px solid #ddd; padding: 1rem; border-radius: 4px;">
        <summary style="cursor: pointer; font-weight: bold; color: var(--accent-color);"><?php echo $lang['add_new_tour']; ?></summary>
        <form method="POST" action="" enctype="multipart/form-data" style="margin-top: 1rem;">
            <div class="form-group">
                <label><?php echo $lang['tour_name']; ?></label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label><?php echo $lang['description']; ?></label>
                <textarea name="description" class="form-control" rows="3" required></textarea>
            </div>
            <div class="row" style="display: flex; gap: 1rem;">
                <div class="form-group" style="flex: 1;">
                    <label><?php echo $lang['price']; ?> ($)</label>
                    <input type="number" step="0.01" name="price" class="form-control" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label><?php echo $lang['duration']; ?></label>
                    <input type="text" name="duration" class="form-control" placeholder="e.g. 3 Days" required>
                </div>
            </div>
            <div class="form-group">
                <label><?php echo $lang['location']; ?></label>
                <input type="text" name="location" class="form-control" required>
            </div>
            <div class="form-group">
                <label><?php echo $lang['image']; ?></label>
                <input type="file" name="image" class="form-control">
            </div>
            <button type="submit" name="add_tour" class="btn btn-primary"><?php echo $lang['add_tour']; ?></button>
        </form>
    </details>

    <!-- Tours List -->
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f8f9fa; text-align: left;">
                <th style="padding: 1rem; border-bottom: 2px solid #ddd;"><?php echo $lang['image']; ?></th>
                <th style="padding: 1rem; border-bottom: 2px solid #ddd;"><?php echo $lang['tour_name']; ?></th>
                <th style="padding: 1rem; border-bottom: 2px solid #ddd;"><?php echo $lang['price']; ?></th>
                <th style="padding: 1rem; border-bottom: 2px solid #ddd;"><?php echo $lang['location']; ?></th>
                <th style="padding: 1rem; border-bottom: 2px solid #ddd;"><?php echo $lang['actions']; ?></th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $tours->fetch_assoc()): ?>
            <tr>
                <td style="padding: 1rem; border-bottom: 1px solid #ddd;">
                    <?php if($row['image']): ?>
                        <img src="../uploads/<?php echo $row['image']; ?>" width="50" style="border-radius: 4px;">
                    <?php else: ?>
                        No Image
                    <?php endif; ?>
                </td>
                <td style="padding: 1rem; border-bottom: 1px solid #ddd;"><?php echo $row['name']; ?></td>
                <td style="padding: 1rem; border-bottom: 1px solid #ddd;">$<?php echo $row['price']; ?></td>
                <td style="padding: 1rem; border-bottom: 1px solid #ddd;"><?php echo $row['location']; ?></td>
                <td style="padding: 1rem; border-bottom: 1px solid #ddd;">
                    <a href="edit_tour.php?id=<?php echo $row['id']; ?>" class="btn btn-secondary" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;"><?php echo $lang['edit']; ?></a>
                    <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-danger" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;" onclick="return confirm('<?php echo $lang['are_you_sure']; ?>')"><?php echo $lang['delete']; ?></a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include_once '../includes/footer.php'; ?>
