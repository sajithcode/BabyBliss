<?php
require_once 'config/auth.php';
require_once 'config/database.php';

// Ensure user is logged in and is a client
requireLogin();

// Get current user
$current_user = getCurrentUser();
if (!$current_user) {
    header('Location: login.php');
    exit();
}

// Make sure we have required user data
if (!isset($current_user['id']) || !isset($current_user['email'])) {
    // Refresh user data from database
    $current_user = getCurrentUser();
    if (!$current_user || !isset($current_user['id'])) {
        header('Location: login.php?error=session_expired');
        exit();
    }
}

// Function to get orders for the current user
function getUserOrders($user_id, $user_email, $limit = null) {
    $pdo = getConnection();
    
    $sql = "SELECT o.*, 
                   COALESCE(u.first_name, c.first_name) as customer_first_name,
                   COALESCE(u.last_name, c.last_name) as customer_last_name,
                   COALESCE(u.email, c.email) as customer_email
            FROM orders o
            LEFT JOIN users u ON o.user_id = u.id
            LEFT JOIN customers c ON o.customer_id = c.id
            WHERE o.user_id = ? OR (o.user_id IS NULL AND c.email = ?)
            ORDER BY o.created_at DESC";
    
    if ($limit) {
        $sql .= " LIMIT " . intval($limit);
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id, $user_email]);
    return $stmt->fetchAll();
}

// Function to get order items
function getOrderItems($order_id) {
    $pdo = getConnection();
    $stmt = $pdo->prepare("
        SELECT oi.*, p.name as product_name, p.image as product_image, p.sku
        FROM order_items oi
        LEFT JOIN products p ON oi.product_id = p.id
        WHERE oi.order_id = ?
        ORDER BY oi.id
    ");
    $stmt->execute([$order_id]);
    return $stmt->fetchAll();
}

// Get user's orders
$orders = getUserOrders($current_user['id'], $current_user['email']);

// Function to format order status
function getStatusBadgeClass($status) {
    switch(strtolower($status)) {
        case 'pending': return 'status-pending';
        case 'processing': return 'status-processing';
        case 'shipped': return 'status-shipped';
        case 'delivered': return 'status-delivered';
        case 'completed': return 'status-completed';
        case 'cancelled': return 'status-cancelled';
        default: return 'status-pending';
    }
}

// Function to get estimated delivery date
function getEstimatedDelivery($order_date, $status) {
    if (in_array(strtolower($status), ['delivered', 'completed'])) {
        return 'Delivered';
    }
    if (strtolower($status) === 'cancelled') {
        return 'Cancelled';
    }
    
    $delivery_date = date('M d, Y', strtotime($order_date . ' +5 days'));
    return "Expected: " . $delivery_date;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Baby Bliss</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .orders-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
            border-radius: 10px;
        }

        .page-header h1 {
            margin: 0;
            font-size: 2rem;
            font-weight: 600;
        }

        .page-header p {
            margin: 0.5rem 0 0 0;
            opacity: 0.9;
        }

        .orders-grid {
            display: grid;
            gap: 1.5rem;
        }

        .order-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            padding: 1.5rem;
            transition: all 0.3s ease;
            border-left: 4px solid #667eea;
        }

        .order-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .order-header {
            display: flex;
            justify-content: between;
            align-items: center;
            margin-bottom: 1rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .order-number {
            font-size: 1.1rem;
            font-weight: 600;
            color: #333;
        }

        .order-date {
            color: #666;
            font-size: 0.9rem;
        }

        .order-status {
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-processing {
            background: #cce5ff;
            color: #004085;
        }

        .status-shipped {
            background: #d4edda;
            color: #155724;
        }

        .status-delivered {
            background: #d1ecf1;
            color: #0c5460;
        }

        .status-completed {
            background: #d1ecf1;
            color: #0c5460;
        }

        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }

        .order-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .summary-item {
            text-align: center;
        }

        .summary-label {
            font-size: 0.8rem;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.3rem;
        }

        .summary-value {
            font-size: 1rem;
            font-weight: 600;
            color: #333;
        }

        .order-items {
            border-top: 1px solid #eee;
            padding-top: 1rem;
        }

        .items-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .items-count {
            font-size: 0.9rem;
            color: #666;
        }

        .toggle-items {
            background: none;
            border: none;
            color: #667eea;
            cursor: pointer;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .toggle-items:hover {
            text-decoration: underline;
        }

        .items-list {
            display: none;
            gap: 1rem;
        }

        .items-list.show {
            display: flex;
            flex-direction: column;
        }

        .order-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 8px;
        }

        .item-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            background: #e9ecef;
        }

        .item-details {
            flex: 1;
        }

        .item-name {
            font-weight: 500;
            margin-bottom: 0.3rem;
        }

        .item-variant {
            font-size: 0.8rem;
            color: #666;
            margin-bottom: 0.3rem;
        }

        .item-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.9rem;
        }

        .item-quantity {
            color: #666;
        }

        .item-price {
            font-weight: 600;
            color: #667eea;
        }

        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: #666;
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            color: #ccc;
        }

        .empty-state h3 {
            margin-bottom: 1rem;
            color: #333;
        }

        .btn-shop {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: #667eea;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            margin-top: 1rem;
            transition: background 0.3s ease;
        }

        .btn-shop:hover {
            background: #5a6fd8;
            color: white;
        }

        @media (max-width: 768px) {
            .orders-container {
                padding: 0 0.5rem;
            }

            .page-header {
                margin-bottom: 1rem;
                padding: 1.5rem 1rem;
            }

            .page-header h1 {
                font-size: 1.5rem;
            }

            .order-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .order-summary {
                grid-template-columns: repeat(2, 1fr);
            }

            .order-item {
                flex-direction: column;
                text-align: center;
            }

            .item-meta {
                flex-direction: column;
                gap: 0.5rem;
            }
        }

        @media (max-width: 480px) {
            .order-summary {
                grid-template-columns: 1fr;
            }
            
            .items-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="nav-wrapper">
                <div class="logo">
                    <i class="fas fa-baby"></i>
                    <span>Baby Bliss</span>
                </div>
                
                <nav class="nav-menu" id="navMenu">
                    <ul>
                        <li><a href="index.php" class="nav-link">Home</a></li>
                        <li><a href="categories.php" class="nav-link">Categories</a></li>
                        <li><a href="contact.php" class="nav-link">Contact Us</a></li>
                        <li><a href="checkout.php" class="nav-link cart-link">
                            <i class="fas fa-shopping-cart"></i>
                            Cart <span class="cart-count">0</span>
                        </a></li>
                        <?php if (isLoggedIn()): ?>
                            <li class="user-menu">
                                <a href="#" class="nav-link user-link">
                                    <i class="fas fa-user"></i>
                                    <?php echo htmlspecialchars($current_user['first_name'] ?? 'User'); ?>
                                    <i class="fas fa-chevron-down"></i>
                                </a>
                                <div class="user-dropdown">
                                    <?php if (isSeller()): ?>
                                        <a href="seller-dashboard.php"><i class="fas fa-dashboard"></i> Dashboard</a>
                                    <?php endif; ?>
                                    <a href="#"><i class="fas fa-user"></i> Profile</a>
                                    <a href="client-orders.php" class="active"><i class="fas fa-shopping-bag"></i> Orders</a>
                                    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                                </div>
                            </li>
                        <?php else: ?>
                            <li><a href="login.php" class="nav-link">
                                <i class="fas fa-sign-in-alt"></i>
                                Login
                            </a></li>
                        <?php endif; ?>
                    </ul>
                </nav>
                
                <div class="mobile-menu-toggle" id="mobileToggle">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </div>
    </header>

    <div class="orders-container">
        <div class="page-header">
            <div class="container">
                <h1><i class="fas fa-shopping-bag"></i> My Orders</h1>
                <p>Track and manage all your orders in one place</p>
            </div>
        </div>

        <?php if (empty($orders)): ?>
            <div class="empty-state">
                <i class="fas fa-shopping-bag"></i>
                <h3>No Orders Yet</h3>
                <p>You haven't placed any orders yet. Start shopping to see your orders here!</p>
                <a href="categories.php" class="btn-shop">
                    <i class="fas fa-shopping-cart"></i>
                    Start Shopping
                </a>
            </div>
        <?php else: ?>
            <div class="orders-grid">
                <?php foreach($orders as $order): ?>
                    <?php $order_items = getOrderItems($order['id']); ?>
                    <div class="order-card">
                        <div class="order-header">
                            <div>
                                <div class="order-number">
                                    Order #<?php echo htmlspecialchars($order['order_number'] ?? 'BB' . date('Ymd') . str_pad($order['id'], 4, '0', STR_PAD_LEFT)); ?>
                                </div>
                                <div class="order-date">
                                    Placed on <?php echo date('M d, Y', strtotime($order['created_at'])); ?>
                                </div>
                            </div>
                            <div class="order-status <?php echo getStatusBadgeClass($order['status']); ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </div>
                        </div>

                        <div class="order-summary">
                            <div class="summary-item">
                                <div class="summary-label">Total Amount</div>
                                <div class="summary-value">$<?php echo number_format($order['total_amount'], 2); ?></div>
                            </div>
                            <div class="summary-item">
                                <div class="summary-label">Items</div>
                                <div class="summary-value"><?php echo count($order_items); ?> item<?php echo count($order_items) > 1 ? 's' : ''; ?></div>
                            </div>
                            <div class="summary-item">
                                <div class="summary-label">Payment</div>
                                <div class="summary-value"><?php echo htmlspecialchars($order['payment_method']); ?></div>
                            </div>
                            <div class="summary-item">
                                <div class="summary-label">Delivery</div>
                                <div class="summary-value"><?php echo getEstimatedDelivery($order['created_at'], $order['status']); ?></div>
                            </div>
                        </div>

                        <?php if (!empty($order_items)): ?>
                            <div class="order-items">
                                <div class="items-header">
                                    <span class="items-count"><?php echo count($order_items); ?> item<?php echo count($order_items) > 1 ? 's' : ''; ?> in this order</span>
                                    <button class="toggle-items" onclick="toggleOrderItems(<?php echo $order['id']; ?>)">
                                        <span class="toggle-text">View Items</span>
                                        <i class="fas fa-chevron-down toggle-icon"></i>
                                    </button>
                                </div>
                                
                                <div class="items-list" id="items-<?php echo $order['id']; ?>">
                                    <?php foreach($order_items as $item): ?>
                                        <div class="order-item">
                                            <img src="<?php echo htmlspecialchars($item['product_image'] ?? 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjYwIiBoZWlnaHQ9IjYwIiBmaWxsPSIjRjhGOUZBIi8+CjxyZWN0IHg9IjE1IiB5PSIxNSIgd2lkdGg9IjMwIiBoZWlnaHQ9IjMwIiBmaWxsPSIjRTlFQ0VGIi8+Cjwvc3ZnPg=='); ?>" 
                                                 alt="<?php echo htmlspecialchars($item['product_name']); ?>" 
                                                 class="item-image">
                                            <div class="item-details">
                                                <div class="item-name"><?php echo htmlspecialchars($item['product_name']); ?></div>
                                                <?php if (!empty($item['variant_info'])): ?>
                                                    <?php $variants = json_decode($item['variant_info'], true); ?>
                                                    <div class="item-variant">
                                                        <?php 
                                                        $variant_text = [];
                                                        if (isset($variants['size'])) $variant_text[] = "Size: " . $variants['size'];
                                                        if (isset($variants['color'])) $variant_text[] = "Color: " . $variants['color'];
                                                        echo implode(', ', $variant_text);
                                                        ?>
                                                    </div>
                                                <?php endif; ?>
                                                <div class="item-meta">
                                                    <span class="item-quantity">Qty: <?php echo $item['quantity']; ?></span>
                                                    <span class="item-price">$<?php echo number_format($item['price'], 2); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="footer-logo">
                        <i class="fas fa-baby"></i>
                        <span>Baby Bliss</span>
                    </div>
                    <p>Your trusted partner in baby care. Providing quality products for your little ones since 2020.</p>
                </div>
                
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="categories.php">Categories</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Categories</h4>
                    <ul>
                        <li><a href="categories.php?category=clothing">Baby Clothing</a></li>
                        <li><a href="categories.php?category=food">Baby Food</a></li>
                        <li><a href="categories.php?category=toys">Toys & Games</a></li>
                        <li><a href="categories.php?category=sanitation">Health & Care</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Contact Info</h4>
                    <div class="contact-info">
                        <p><i class="fas fa-map-marker-alt"></i> 123 Baby Street, Care City, BC 12345</p>
                        <p><i class="fas fa-phone"></i> +1 (555) 123-4567</p>
                        <p><i class="fas fa-envelope"></i> info@babybliss.com</p>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2025 Baby Bliss. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        function toggleOrderItems(orderId) {
            const itemsList = document.getElementById('items-' + orderId);
            const toggleButton = itemsList.previousElementSibling.querySelector('.toggle-items');
            const toggleText = toggleButton.querySelector('.toggle-text');
            const toggleIcon = toggleButton.querySelector('.toggle-icon');
            
            if (itemsList.classList.contains('show')) {
                itemsList.classList.remove('show');
                toggleText.textContent = 'View Items';
                toggleIcon.style.transform = 'rotate(0deg)';
            } else {
                itemsList.classList.add('show');
                toggleText.textContent = 'Hide Items';
                toggleIcon.style.transform = 'rotate(180deg)';
            }
        }

        // Mobile menu functionality
        document.getElementById('mobileToggle').addEventListener('click', function() {
            document.getElementById('navMenu').classList.toggle('active');
        });
    </script>
</body>
</html>
