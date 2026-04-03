<?php
include_once '../includes/header.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = 'User ID missing.';
    redirect('manage_users.php');
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("SELECT id, username, role FROM users WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();

if (!$user) {
    $_SESSION['error'] = 'User not found.';
    redirect('manage_users.php');
}

// Store current admin id so we can return later
if (!isset($_SESSION['impersonator_id'])) {
    $_SESSION['impersonator_id'] = $_SESSION['user_id'];
    $_SESSION['impersonator_role'] = $_SESSION['role'];
}

// Set session as the target user
$_SESSION['user_id'] = $user['id'];
// Force role to 'user' to avoid admin privileges while impersonating
$_SESSION['role'] = 'user';

$_SESSION['success'] = 'Now impersonating user: ' . $user['username'];
redirect('../user/dashboard.php');
