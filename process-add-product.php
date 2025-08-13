<?php
require_once 'config/auth.php';
require_once 'config/database.php';

// Require seller access
requireSeller();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: seller-dashboard.php');
    exit();
}

$current_user = getCurrentUser();

// Get and sanitize form data
$product_name = sanitizeInput($_POST['product_name'] ?? '');
$category_id = intval($_POST['category_id'] ?? 0);
$price = floatval($_POST['price'] ?? 0);
$original_price = !empty($_POST['original_price']) ? floatval($_POST['original_price']) : null;
$stock_quantity = intval($_POST['stock_quantity'] ?? 0);
$brand = sanitizeInput($_POST['brand'] ?? '');
$sku = sanitizeInput($_POST['sku'] ?? '');
$description = sanitizeInput($_POST['description'] ?? '');
$full_description = sanitizeInput($_POST['full_description'] ?? '');

// Validate required fields
if (empty($product_name) || $category_id <= 0 || $price <= 0 || $stock_quantity < 0) {
    header('Location: seller-dashboard.php?error=missing_fields');
    exit();
}

// Handle image upload
$image_path = 'images/products/placeholder.jpg'; // Default image
if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = 'images/products/';
    
    // Create directory if it doesn't exist
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    $file_info = pathinfo($_FILES['product_image']['name']);
    $file_extension = strtolower($file_info['extension']);
    
    // Check if file is an image
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (in_array($file_extension, $allowed_extensions)) {
        // Generate unique filename
        $filename = 'product_' . time() . '_' . uniqid() . '.' . $file_extension;
        $upload_path = $upload_dir . $filename;
        
        if (move_uploaded_file($_FILES['product_image']['tmp_name'], $upload_path)) {
            $image_path = $upload_path;
        }
    }
}

// Generate SKU if not provided
if (empty($sku)) {
    $sku = 'SKU-' . strtoupper(substr($product_name, 0, 3)) . '-' . time();
}

try {
    $pdo = getConnection();
    
    // Check if SKU already exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM products WHERE sku = ?");
    $stmt->execute([$sku]);
    if ($stmt->fetchColumn() > 0) {
        $sku = $sku . '-' . uniqid();
    }
    
    // Insert product
    $sql = "INSERT INTO products (name, description, full_description, price, original_price, category_id, seller_id, brand, sku, stock_quantity, image) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $pdo->prepare($sql);
    $result = $stmt->execute([
        $product_name,
        $description,
        $full_description,
        $price,
        $original_price,
        $category_id,
        $current_user['id'],
        $brand,
        $sku,
        $stock_quantity,
        $image_path
    ]);
    
    if ($result) {
        header('Location: seller-dashboard.php?success=product_added');
        exit();
    } else {
        header('Location: seller-dashboard.php?error=product_add_failed');
        exit();
    }
    
} catch (Exception $e) {
    error_log("Add product error: " . $e->getMessage());
    header('Location: seller-dashboard.php?error=database_error');
    exit();
}
?>
