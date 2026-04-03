<?php
include_once 'includes/header.php';

// Fetch Tours
$search = isset($_GET['search']) ? sanitize($conn, $_GET['search']) : '';
$sql = "SELECT * FROM tours WHERE name LIKE '%$search%' OR location LIKE '%$search%' ORDER BY created_at DESC";
$tours = $conn->query($sql);
?>

<div class="jumbotron" style="background: var(--primary-color); color: white; padding: 4rem 2rem; border-radius: 8px; text-align: center; margin-bottom: 2rem;">
    <h1><?php echo $lang['welcome_title']; ?></h1>
    <p><?php echo $lang['welcome_sub']; ?></p>
    
    <form action="" method="GET" style="margin-top: 2rem; display: flex; justify-content: center; gap: 0.5rem;">
        <input type="text" name="search" placeholder="<?php echo $lang['search_placeholder']; ?>" class="form-control" style="width: 300px;" value="<?php echo $search; ?>">
        <button type="submit" class="btn btn-secondary"><?php echo $lang['search_btn']; ?></button>
    </form>
</div>

<h2 style="margin-bottom: 1.5rem; color: var(--primary-color);"><?php echo $lang['available_tours']; ?></h2>

<div class="row" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 2rem;">
    <?php if ($tours->num_rows > 0): ?>
        <?php while($row = $tours->fetch_assoc()): ?>
        <div class="card" style="padding: 0; overflow: hidden; display: flex; flex-direction: column; background: #d3d3d3;">
            <?php if($row['image']): ?>
                <div style="height: 200px; overflow: hidden;">
                    <img src="uploads/<?php echo $row['image']; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
            <?php else: ?>
                <div style="height: 200px; background: #eee; display: flex; align-items: center; justify-content: center; color: #aaa;">No Image</div>
            <?php endif; ?>
            
            <div style="padding: 1.5rem; flex: 1; display: flex; flex-direction: column;">
                <h3 style="margin-top: 0;"><?php echo $row['name']; ?></h3>
                <p style="color: #666; font-size: 0.9rem; flex: 1;">
                    <?php echo substr($row['description'], 0, 100) . '...'; ?>
                </p>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1rem;">
                    <span style="font-weight: bold; font-size: 1.2rem; color: var(--accent-color);">$<?php echo $row['price']; ?></span>
                    <span style="font-size: 0.9rem; color: #888;"><?php echo $row['duration']; ?></span>
                </div>
                <a href="tour_details.php?id=<?php echo $row['id']; ?>" class="btn btn-primary" style="margin-top: 1rem; text-align: center;">View Details</a>
            </div>
        </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No tours found. Please check back later!</p>
    <?php endif; ?>
</div>

<?php include_once 'includes/footer.php'; ?>
