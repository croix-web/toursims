<?php
include_once 'includes/header.php';

if (isLoggedIn()) {
    redirect('index.php');
}

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = sanitize($conn, $_POST['username']);
    $email = sanitize($conn, $_POST['email']);
    $phone = sanitize($conn, $_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        // Check if email already exists
        $check_sql = "SELECT id FROM users WHERE email = '$email'";
        $check_result = $conn->query($check_sql);

        if ($check_result->num_rows > 0) {
            $error = "Email already registered!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // If `phone` is not present in users table, skip it to avoid query errors.
            $columnCheck = $conn->query("SELECT COUNT(*) as cnt FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'phone'")->fetch_assoc();
            $hasPhone = (isset($columnCheck['cnt']) && $columnCheck['cnt'] > 0);

            if ($hasPhone) {
                $sql = "INSERT INTO users (username, email, phone, password) VALUES ('$username', '$email', '$phone', '$hashed_password')";
            } else {
                $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$hashed_password')";
            }

            if ($conn->query($sql) === TRUE) {
                $_SESSION['success'] = "Registration successful! You can now login.";
                redirect('login.php');
            } else {
                $error = "Error: " . $conn->error;
            }
        }
    }
}
?>

<div class="card" style="max-width: 500px; margin: 2rem auto; background: #d3d3d3;">
    <div class="card-header"><?php echo $lang['register']; ?></div>
    
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="username"><?php echo $lang['username']; ?></label>
            <input type="text" name="username" id="username" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="email"><?php echo $lang['email']; ?></label>
            <input type="email" name="email" id="email" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="phone">Phone Number</label>
            <input type="text" name="phone" id="phone" class="form-control" placeholder="+250..." required>
        </div>
        <div class="form-group">
            <label for="password"><?php echo $lang['password']; ?></label>
            <input type="password" name="password" id="password" class="form-control" required>
        </div>
        <div class="form-group">
             <label for="confirm_password"><?php echo $lang['confirm_password']; ?></label>
            <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%;"><?php echo $lang['register']; ?></button>
    </form>
    <p style="text-align: center; margin-top: 1rem;">
        <?php echo $lang['already_have_account']; ?> <a href="login.php" style="color: var(--accent-color);"><?php echo $lang['login_here']; ?></a>
    </p>
</div>

<?php include_once 'includes/footer.php'; ?>

