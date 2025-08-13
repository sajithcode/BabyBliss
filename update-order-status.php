<?php
session_start();
require_once 'config/database.php';
require_once 'config/auth.php';

// Set JSON header
header('Content-Type: application/json');

// Check if user is logged in and is a seller
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

if (!hasRole('seller') && !hasRole('admin')) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit;
}

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['order_id']) || !isset($input['status'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

$order_id = (int)$input['order_id'];
$new_status = trim($input['status']);
$seller_id = $_SESSION['user_id'];

// Validate status
$valid_statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
if (!in_array($new_status, $valid_statuses)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid status']);
    exit;
}

try {
    $conn = getConnection();
    
    // First, verify that this order belongs to the seller (check if any items in the order are from this seller)
    $verify_sql = "SELECT DISTINCT o.id 
                   FROM orders o 
                   INNER JOIN order_items oi ON o.id = oi.order_id 
                   INNER JOIN products p ON oi.product_id = p.id 
                   WHERE o.id = ? AND p.seller_id = ?";
    
    $verify_stmt = $conn->prepare($verify_sql);
    $verify_stmt->bind_param("ii", $order_id, $seller_id);
    $verify_stmt->execute();
    $verify_result = $verify_stmt->get_result();
    
    if ($verify_result->num_rows === 0) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Order not found or access denied']);
        exit;
    }
    
    // Get current order status
    $current_sql = "SELECT status FROM orders WHERE id = ?";
    $current_stmt = $conn->prepare($current_sql);
    $current_stmt->bind_param("i", $order_id);
    $current_stmt->execute();
    $current_result = $current_stmt->get_result();
    $current_order = $current_result->fetch_assoc();
    
    if (!$current_order) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Order not found']);
        exit;
    }
    
    $old_status = $current_order['status'];
    
    // Update order status
    $update_sql = "UPDATE orders SET status = ?, updated_at = NOW() WHERE id = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("si", $new_status, $order_id);
    
    if ($update_stmt->execute()) {
        // Log the status change (optional - you could create an order_status_history table)
        $log_sql = "INSERT INTO order_status_history (order_id, old_status, new_status, changed_by, changed_at) 
                    VALUES (?, ?, ?, ?, NOW())";
        $log_stmt = $conn->prepare($log_sql);
        $log_stmt->bind_param("issi", $order_id, $old_status, $new_status, $seller_id);
        $log_stmt->execute(); // This might fail if table doesn't exist, but that's okay
        
        echo json_encode([
            'success' => true, 
            'message' => 'Order status updated successfully',
            'order_id' => $order_id,
            'old_status' => $old_status,
            'new_status' => $new_status
        ]);
    } else {
        throw new Exception('Failed to update order status');
    }
    
} catch (Exception $e) {
    error_log("Error updating order status: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error occurred']);
}
?>
