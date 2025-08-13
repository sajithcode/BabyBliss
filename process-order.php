<?php
header('Content-Type: application/json');

// Include database connection and auth
require_once 'config/database.php';
require_once 'config/auth.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Get JSON input
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON data']);
    exit;
}

try {
    $pdo = getPDOConnection();
    $pdo->beginTransaction();

    // Insert customer (or get existing)
    $customer_stmt = $pdo->prepare("
        INSERT INTO customers (first_name, last_name, email, phone, address, city, state, zip_code) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE 
        first_name = VALUES(first_name),
        last_name = VALUES(last_name),
        phone = VALUES(phone),
        address = VALUES(address),
        city = VALUES(city),
        state = VALUES(state),
        zip_code = VALUES(zip_code)
    ");
    
    $full_address = $data['address']['street'];
    if (!empty($data['address']['apartment'])) {
        $full_address .= ', ' . $data['address']['apartment'];
    }
    
    // Split the full name into first and last name
    $name_parts = explode(' ', trim($data['customer']['name']), 2);
    $first_name = $name_parts[0];
    $last_name = isset($name_parts[1]) ? $name_parts[1] : '';
    
    $customer_stmt->execute([
        $first_name,
        $last_name,
        $data['customer']['email'],
        $data['customer']['phone'],
        $full_address,
        $data['address']['city'],
        $data['address']['state'],
        $data['address']['zipCode']
    ]);
    
    // Get customer ID
    $customer_id = $pdo->lastInsertId();
    if (!$customer_id) {
        // Customer already exists, get their ID
        $customer_check = $pdo->prepare("SELECT id FROM customers WHERE email = ?");
        $customer_check->execute([$data['customer']['email']]);
        $customer_id = $customer_check->fetchColumn();
    }

    // Calculate totals from cart items
    $subtotal = 0;
    $total_items = 0;
    
    if (isset($data['cart_items']) && is_array($data['cart_items'])) {
        foreach ($data['cart_items'] as $item) {
            $subtotal += $item['price'] * $item['quantity'];
            $total_items += $item['quantity'];
        }
    }
    
    $shipping_fee = $subtotal >= 50 ? 0 : 5.99;
    $tax_rate = 0.08;
    $tax_amount = $subtotal * $tax_rate;
    $total = $subtotal + $shipping_fee + $tax_amount;

    // Convert payment method code to readable format
    $payment_method = $data['paymentMethod'] ?? 'cod';
    if ($payment_method === 'cod') {
        $payment_method = 'Cash on Delivery';
    } elseif ($payment_method === 'card') {
        $payment_method = 'Credit/Debit Card';
    } elseif ($payment_method === 'digital') {
        $payment_method = 'Digital Wallet';
    }

    // Insert order
    $order_stmt = $pdo->prepare("
        INSERT INTO orders (customer_id, user_id, subtotal, shipping_fee, tax_amount, total_amount, payment_method, notes, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')
    ");
    
    // Get user_id if logged in
    $user_id = isLoggedIn() ? $_SESSION['user_id'] : null;
    
    $order_stmt->execute([
        $customer_id,
        $user_id,
        $subtotal,
        $shipping_fee,
        $tax_amount,
        $total,
        $payment_method,
        $data['notes'] ?? null
    ]);
    
    $order_id = $pdo->lastInsertId();

    // Insert order items
    if (isset($data['cart_items']) && is_array($data['cart_items'])) {
        $item_stmt = $pdo->prepare("
            INSERT INTO order_items (order_id, product_id, quantity, price, variant_info) 
            VALUES (?, ?, ?, ?, ?)
        ");
        
        foreach ($data['cart_items'] as $item) {
            $variant_info = null;
            if (isset($item['size']) || isset($item['color'])) {
                $options = [];
                if (isset($item['size']) && $item['size']) {
                    $options['size'] = $item['size'];
                }
                if (isset($item['color']) && $item['color']) {
                    $options['color'] = $item['color'];
                }
                if (!empty($options)) {
                    $variant_info = json_encode($options);
                }
            }
            
            $item_stmt->execute([
                $order_id,
                $item['id'],
                $item['quantity'],
                $item['price'],
                $variant_info
            ]);
        }
    }

    // Generate order number and update the order
    $order_number = 'BB' . date('Ymd') . str_pad($order_id, 4, '0', STR_PAD_LEFT);
    
    // Update the order with the generated order number
    $update_order_stmt = $pdo->prepare("UPDATE orders SET order_number = ? WHERE id = ?");
    $update_order_stmt->execute([$order_number, $order_id]);

    $pdo->commit();

    // Return success response
    echo json_encode([
        'success' => true,
        'order_id' => $order_id,
        'order_number' => $order_number,
        'customer_id' => $customer_id,
        'total' => $total,
        'estimated_delivery' => date('M d, Y', strtotime('+5 days'))
    ]);

} catch (PDOException $e) {
    $pdo->rollback();
    error_log("Database error in process-order.php: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Database error occurred']);
} catch (Exception $e) {
    if (isset($pdo)) {
        $pdo->rollback();
    }
    error_log("General error in process-order.php: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'An error occurred while processing your order']);
}
?>
