<?php
require_once 'config/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit();
}

$login = sanitizeInput($_POST['login'] ?? '');
$password = $_POST['password'] ?? '';
$remember_me = isset($_POST['remember_me']);

// Validate input
if (empty($login) || empty($password)) {
    header('Location: login.php?error=invalid_credentials');
    exit();
}

// Get user from database
$user = getUserByLogin($login);

if (!$user) {
    header('Location: login.php?error=invalid_credentials');
    exit();
}

// Verify password
if (!verifyPassword($password, $user['password'])) {
    header('Location: login.php?error=invalid_credentials');
    exit();
}

// Check if account is active
if ($user['status'] !== 'active') {
    header('Location: login.php?error=account_inactive');
    exit();
}

// Login user
loginUser($user);

// Handle remember me (optional - would need cookie implementation)
if ($remember_me) {
    // Set remember me cookie (you can implement this later)
}

// Redirect based on role
switch ($user['role']) {
    case 'seller':
        header('Location: seller-dashboard.php');
        break;
    case 'admin':
        header('Location: admin-dashboard.php');
        break;
    default:
        header('Location: index.php');
        break;
}
exit();
?>
