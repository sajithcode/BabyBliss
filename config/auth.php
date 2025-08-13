<?php
session_start();

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Check if user has specific role
function hasRole($role) {
    return isLoggedIn() && isset($_SESSION['user_role']) && $_SESSION['user_role'] === $role;
}

// Check if user is seller
function isSeller() {
    return hasRole('seller');
}

// Check if user is client
function isClient() {
    return hasRole('client');
}

// Check if user is admin
function isAdmin() {
    return hasRole('admin');
}

// Get current user data
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    require_once 'database.php';
    $pdo = getConnection();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

// Redirect if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

// Redirect if not seller
function requireSeller() {
    requireLogin();
    if (!isSeller()) {
        header('Location: index.php?error=access_denied');
        exit();
    }
}

// Redirect if not client
function requireClient() {
    requireLogin();
    if (!isClient()) {
        header('Location: index.php?error=access_denied');
        exit();
    }
}

// Redirect if not admin
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: index.php?error=access_denied');
        exit();
    }
}

// Login user
function loginUser($user) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['first_name'] = $user['first_name'];
    $_SESSION['last_name'] = $user['last_name'];
    $_SESSION['email'] = $user['email'];
}

// Logout user
function logoutUser() {
    session_destroy();
    header('Location: login.php');
    exit();
}

// Hash password
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Verify password
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Generate random token
function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}

// Validate email format
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Sanitize input
function sanitizeInput($input) {
    return htmlspecialchars(strip_tags(trim($input)));
}

// Get user by username or email
function getUserByLogin($username_or_email) {
    require_once 'database.php';
    $pdo = getConnection();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE (username = ? OR email = ?) AND status = 'active'");
    $stmt->execute([$username_or_email, $username_or_email]);
    return $stmt->fetch();
}

// Get user by ID
function getUserById($id) {
    require_once 'database.php';
    $pdo = getConnection();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Check if username exists
function usernameExists($username, $exclude_id = null) {
    require_once 'database.php';
    $pdo = getConnection();
    
    if ($exclude_id) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ? AND id != ?");
        $stmt->execute([$username, $exclude_id]);
    } else {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
        $stmt->execute([$username]);
    }
    
    return $stmt->fetchColumn() > 0;
}

// Check if email exists
function emailExists($email, $exclude_id = null) {
    require_once 'database.php';
    $pdo = getConnection();
    
    if ($exclude_id) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$email, $exclude_id]);
    } else {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
        $stmt->execute([$email]);
    }
    
    return $stmt->fetchColumn() > 0;
}

// Create new user
function createUser($data) {
    require_once 'database.php';
    $pdo = getConnection();
    
    $sql = "INSERT INTO users (username, email, password, first_name, last_name, phone, address, city, state, zip_code, country, role) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        $data['username'],
        $data['email'],
        hashPassword($data['password']),
        $data['first_name'],
        $data['last_name'],
        $data['phone'] ?? null,
        $data['address'] ?? null,
        $data['city'] ?? null,
        $data['state'] ?? null,
        $data['zip_code'] ?? null,
        $data['country'] ?? 'USA',
        $data['role'] ?? 'client'
    ]);
}

// Update user
function updateUser($id, $data) {
    require_once 'database.php';
    $pdo = getConnection();
    
    $fields = [];
    $values = [];
    
    foreach ($data as $key => $value) {
        if ($key !== 'id' && $key !== 'password') {
            $fields[] = "$key = ?";
            $values[] = $value;
        }
    }
    
    if (isset($data['password']) && !empty($data['password'])) {
        $fields[] = "password = ?";
        $values[] = hashPassword($data['password']);
    }
    
    $values[] = $id;
    
    $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute($values);
}
?>
