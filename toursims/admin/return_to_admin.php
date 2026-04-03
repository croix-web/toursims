<?php
include_once '../includes/header.php';

// Only allow if we have impersonation info
if (!isset($_SESSION['impersonator_id'])) {
    redirect('../index.php');
}

$admin_id = (int) $_SESSION['impersonator_id'];
$admin_role = isset($_SESSION['impersonator_role']) ? $_SESSION['impersonator_role'] : 'admin';

// Restore session
$_SESSION['user_id'] = $admin_id;
$_SESSION['role'] = $admin_role;

unset($_SESSION['impersonator_id']);
unset($_SESSION['impersonator_role']);

$_SESSION['success'] = 'Returned to admin account.';
redirect('../admin/dashboard.php');
