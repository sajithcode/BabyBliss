<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', ''); // Default XAMPP password is empty
define('DB_NAME', 'baby_bliss');

// Create connection
function getConnection() {
    try {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
            DB_USERNAME,
            DB_PASSWORD,
            array(
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            )
        );
        return $pdo;
    } catch(PDOException $e) {
        die("Connection failed: " . $e->getMessage());
    }
}

// Alias for consistency with process-order.php
function getPDOConnection() {
    return getConnection();
}

// Helper function to get all categories
function getCategories() {
    $pdo = getConnection();
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
    return $stmt->fetchAll();
}

// Helper function to get products by category
function getProductsByCategory($category_id = null, $limit = null) {
    $pdo = getConnection();
    
    if ($category_id) {
        $sql = "SELECT p.*, c.name as category_name FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.category_id = ? ORDER BY p.created_at DESC";
        if ($limit) {
            $sql .= " LIMIT " . intval($limit);
        }
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$category_id]);
    } else {
        $sql = "SELECT p.*, c.name as category_name FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                ORDER BY p.created_at DESC";
        if ($limit) {
            $sql .= " LIMIT " . intval($limit);
        }
        $stmt = $pdo->query($sql);
    }
    
    return $stmt->fetchAll();
}

// Helper function to get product by ID
function getProductById($id) {
    $pdo = getConnection();
    $stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p 
                           LEFT JOIN categories c ON p.category_id = c.id 
                           WHERE p.id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Helper function to get product images
function getProductImages($product_id) {
    $pdo = getConnection();
    $stmt = $pdo->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC");
    $stmt->execute([$product_id]);
    return $stmt->fetchAll();
}

// Helper function to get product variants
function getProductVariants($product_id, $variant_type = null) {
    $pdo = getConnection();
    
    if ($variant_type) {
        $stmt = $pdo->prepare("SELECT * FROM product_variants WHERE product_id = ? AND variant_type = ?");
        $stmt->execute([$product_id, $variant_type]);
    } else {
        $stmt = $pdo->prepare("SELECT * FROM product_variants WHERE product_id = ?");
        $stmt->execute([$product_id]);
    }
    
    return $stmt->fetchAll();
}

// Helper function to search products
function searchProducts($search_term) {
    $pdo = getConnection();
    $search_term = "%$search_term%";
    $stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p 
                           LEFT JOIN categories c ON p.category_id = c.id 
                           WHERE p.name LIKE ? OR p.description LIKE ? 
                           ORDER BY p.name");
    $stmt->execute([$search_term, $search_term]);
    return $stmt->fetchAll();
}
?>