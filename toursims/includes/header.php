<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once __DIR__ . '/db.php';
include_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toursims - Travel Management</title>
    <link rel="stylesheet" href="/toursims/assets/css/style.css">
</head>
<body>

    <nav class="navbar">
    <!-- Place your logo image at: assets/images/logo.png -->
    <a href="/toursims/index.php" class="navbar-brand">
        <img src="/toursims/assets/images/logo4.JPG" alt="Toursims logo" class="logo"  />
        <span class="brand-text">TOURSIMS</span>
    </a>
    <ul class="navbar-nav">
        <li><a href="/toursims/index.php"><?php echo $lang['home']; ?></a></li>
        
        <?php if (isLoggedIn()): ?>
            <?php if (isset($_SESSION['impersonator_id'])): ?>
                <li><a href="/toursims/admin/return_to_admin.php">Return to Admin</a></li>
            <?php endif; ?>
            <?php if (isAdmin()): ?>
                <li><a href="/toursims/admin/dashboard.php"><?php echo $lang['admin_panel']; ?></a></li>
            <?php else: ?>
                <li><a href="/toursims/user/dashboard.php"><?php echo $lang['my_dashboard']; ?></a></li>
            <?php endif; ?>
            <li><a href="/toursims/logout.php"><?php echo $lang['logout']; ?></a></li>
        <?php else: ?>
            <li><a href="/toursims/login.php"><?php echo $lang['login']; ?></a></li>
            <li><a href="/toursims/register.php"><?php echo $lang['register']; ?></a></li>
        <?php endif; ?>
        
        <li style="margin-left: 1rem;">
            <form action="" method="GET" style="display:inline;">
                <select name="lang" onchange="this.form.submit()" style="padding: 0.2rem; border-radius: 5px; border: 50PX;">
                    <option value="en" <?php if($current_lang == 'en') echo 'selected'; ?>>English</option>
                    <option value="rw" <?php if($current_lang == 'rw') echo 'selected'; ?>>Kinyarwanda</option>
                    <option value="fr" <?php if($current_lang == 'fr') echo 'selected'; ?>>Français</option>
                    <option value="sw" <?php if($current_lang == 'sw') echo 'selected'; ?>>Kiswahili</option>
                </select>
                <!-- Preserve existing search params if any (simple hack for now) -->
                <?php if(isset($_GET['search'])): ?>
                    <input type="hidden" name="search" value="<?php echo htmlspecialchars($_GET['search']); ?>">
                <?php endif; ?>
            </form>
        </li>
    </ul>
</nav>
<div class="container main-content">
