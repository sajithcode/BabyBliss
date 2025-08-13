<?php
require_once 'config/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit();
}

// Get and sanitize form data
$first_name = sanitizeInput($_POST['first_name'] ?? '');
$last_name = sanitizeInput($_POST['last_name'] ?? '');
$username = sanitizeInput($_POST['username'] ?? '');
$email = sanitizeInput($_POST['email'] ?? '');
$phone = sanitizeInput($_POST['phone'] ?? '');
$role = sanitizeInput($_POST['role'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';
$agree_terms = isset($_POST['agree_terms']);

// Build query string for form preservation
$query_params = http_build_query([
    'first_name' => $first_name,
    'last_name' => $last_name,
    'username' => $username,
    'email' => $email,
    'phone' => $phone,
    'role' => $role
]);

// Validate required fields
if (empty($first_name) || empty($last_name) || empty($username) || empty($email) || empty($role) || empty($password)) {
    header("Location: register.php?error=missing_fields&$query_params");
    exit();
}

// Validate email format
if (!isValidEmail($email)) {
    header("Location: register.php?error=invalid_email&$query_params");
    exit();
}

// Validate passwords match
if ($password !== $confirm_password) {
    header("Location: register.php?error=password_mismatch&$query_params");
    exit();
}

// Validate password length
if (strlen($password) < 6) {
    header("Location: register.php?error=password_too_short&$query_params");
    exit();
}

// Validate role
if (!in_array($role, ['client', 'seller'])) {
    header("Location: register.php?error=invalid_role&$query_params");
    exit();
}

// Check if terms are agreed
if (!$agree_terms) {
    header("Location: register.php?error=terms_not_agreed&$query_params");
    exit();
}

// Check if username already exists
if (usernameExists($username)) {
    header("Location: register.php?error=username_exists&$query_params");
    exit();
}

// Check if email already exists
if (emailExists($email)) {
    header("Location: register.php?error=email_exists&$query_params");
    exit();
}

// Create user data array
$userData = [
    'username' => $username,
    'email' => $email,
    'password' => $password,
    'first_name' => $first_name,
    'last_name' => $last_name,
    'phone' => !empty($phone) ? $phone : null,
    'role' => $role
];

// Create user
try {
    if (createUser($userData)) {
        header('Location: login.php?success=registered');
        exit();
    } else {
        header("Location: register.php?error=registration_failed&$query_params");
        exit();
    }
} catch (Exception $e) {
    error_log("Registration error: " . $e->getMessage());
    header("Location: register.php?error=registration_failed&$query_params");
    exit();
}
?>
