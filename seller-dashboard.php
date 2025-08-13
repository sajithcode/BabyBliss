<?php
require_once 'config/auth.php';
require_once 'config/database.php';

// Require seller access
requireSeller();

$current_user = getCurrentUser();

// Get seller's products
function getSellerProducts($seller_id) {
    $pdo = getConnection();
    $stmt = $pdo->prepare("
        SELECT p.*, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.seller_id = ? 
        ORDER BY p.created_at DESC
    ");
    $stmt->execute([$seller_id]);
    return $stmt->fetchAll();
}

// Get seller statistics
function getSellerStats($seller_id) {
    $pdo = getConnection();
    
    // Total products
    $stmt = $pdo->prepare("SELECT COUNT(*) as total_products FROM products WHERE seller_id = ?");
    $stmt->execute([$seller_id]);
    $total_products = $stmt->fetchColumn();
    
    // Total orders
    $stmt = $pdo->prepare("
        SELECT COUNT(DISTINCT o.id) as total_orders 
        FROM orders o 
        JOIN order_items oi ON o.id = oi.order_id 
        JOIN products p ON oi.product_id = p.id 
        WHERE p.seller_id = ?
    ");
    $stmt->execute([$seller_id]);
    $total_orders = $stmt->fetchColumn();
    
    // Total revenue
    $stmt = $pdo->prepare("
        SELECT COALESCE(SUM(oi.price * oi.quantity), 0) as total_revenue 
        FROM order_items oi 
        JOIN products p ON oi.product_id = p.id 
        WHERE p.seller_id = ?
    ");
    $stmt->execute([$seller_id]);
    $total_revenue = $stmt->fetchColumn();
    
    // Low stock products
    $stmt = $pdo->prepare("SELECT COUNT(*) as low_stock FROM products WHERE seller_id = ? AND stock_quantity <= 5");
    $stmt->execute([$seller_id]);
    $low_stock = $stmt->fetchColumn();
    
    return [
        'total_products' => $total_products,
        'total_orders' => $total_orders,
        'total_revenue' => $total_revenue,
        'low_stock' => $low_stock
    ];
}

// Get seller's orders
function getSellerOrders($seller_id) {
    $pdo = getConnection();
    $stmt = $pdo->prepare("
        SELECT DISTINCT o.*, 
               u.first_name, u.last_name, u.email,
               COUNT(oi.id) as total_items,
               SUM(CASE WHEN p.seller_id = ? THEN oi.quantity * oi.price ELSE 0 END) as seller_revenue
        FROM orders o
        JOIN order_items oi ON o.id = oi.order_id
        JOIN products p ON oi.product_id = p.id
        LEFT JOIN users u ON o.user_id = u.id
        WHERE p.seller_id = ?
        GROUP BY o.id
        ORDER BY o.created_at DESC
    ");
    $stmt->execute([$seller_id, $seller_id]);
    return $stmt->fetchAll();
}

// Get seller's order items for a specific order
function getSellerOrderItems($order_id, $seller_id) {
    $pdo = getConnection();
    $stmt = $pdo->prepare("
        SELECT oi.*, p.name as product_name, p.image as product_image
        FROM order_items oi
        JOIN products p ON oi.product_id = p.id
        WHERE oi.order_id = ? AND p.seller_id = ?
        ORDER BY oi.id
    ");
    $stmt->execute([$order_id, $seller_id]);
    return $stmt->fetchAll();
}

// Get recent orders for dashboard
function getRecentSellerOrders($seller_id, $limit = 5) {
    $pdo = getConnection();
    $stmt = $pdo->prepare("
        SELECT DISTINCT o.*, 
               u.first_name, u.last_name,
               COUNT(oi.id) as total_items,
               SUM(CASE WHEN p.seller_id = ? THEN oi.quantity * oi.price ELSE 0 END) as seller_revenue
        FROM orders o
        JOIN order_items oi ON o.id = oi.order_id
        JOIN products p ON oi.product_id = p.id
        LEFT JOIN users u ON o.user_id = u.id
        WHERE p.seller_id = ?
        GROUP BY o.id
        ORDER BY o.created_at DESC
        LIMIT ?
    ");
    $stmt->execute([$seller_id, $seller_id, $limit]);
    return $stmt->fetchAll();
}

$seller_products = getSellerProducts($current_user['id']);
$seller_stats = getSellerStats($current_user['id']);
$seller_orders = getSellerOrders($current_user['id']);
$recent_orders = getRecentSellerOrders($current_user['id'], 5);
$categories = getCategories();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Dashboard - Baby Bliss</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="dashboard-page">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="logo">
                <i class="fas fa-baby"></i>
                <span>Baby Bliss</span>
            </div>
        </div>
        
        <nav class="sidebar-nav">
            <ul>
                <li><a href="#dashboard" class="nav-link active" data-section="dashboard">
                    <i class="fas fa-chart-pie"></i>
                    <span>Dashboard</span>
                </a></li>
                <li><a href="#products" class="nav-link" data-section="products">
                    <i class="fas fa-box"></i>
                    <span>My Products</span>
                </a></li>
                <li><a href="#add-product" class="nav-link" data-section="add-product">
                    <i class="fas fa-plus-circle"></i>
                    <span>Add Product</span>
                </a></li>
                <li><a href="#orders" class="nav-link" data-section="orders">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Orders</span>
                </a></li>
                <li><a href="#profile" class="nav-link" data-section="profile">
                    <i class="fas fa-user"></i>
                    <span>Profile</span>
                </a></li>
            </ul>
        </nav>
        
        <div class="sidebar-footer">
            <div class="user-info">
                <i class="fas fa-user-circle"></i>
                <div>
                    <div class="user-name"><?php echo htmlspecialchars($current_user['first_name'] . ' ' . $current_user['last_name']); ?></div>
                    <div class="user-role">Seller</div>
                </div>
            </div>
            <a href="logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Header -->
        <header class="dashboard-header">
            <div class="header-left">
                <button class="sidebar-toggle" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="page-title">Seller Dashboard</h1>
            </div>
            <div class="header-right">
                <a href="index.php" class="btn btn-outline">
                    <i class="fas fa-store"></i>
                    View Store
                </a>
                <div class="notification-icon">
                    <i class="fas fa-bell"></i>
                    <span class="notification-count">3</span>
                </div>
            </div>
        </header>

        <!-- Dashboard Content -->
        <div class="dashboard-content">
            <!-- Dashboard Section -->
            <section id="dashboard" class="content-section active">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="stat-content">
                            <h3><?php echo $seller_stats['total_products']; ?></h3>
                            <p>Total Products</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="stat-content">
                            <h3><?php echo $seller_stats['total_orders']; ?></h3>
                            <p>Total Orders</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <div class="stat-content">
                            <h3>$<?php echo number_format($seller_stats['total_revenue'], 2); ?></h3>
                            <p>Total Revenue</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="stat-content">
                            <h3><?php echo $seller_stats['low_stock']; ?></h3>
                            <p>Low Stock Alert</p>
                        </div>
                    </div>
                </div>

                <div class="dashboard-overview">
                    <div class="recent-products">
                        <h3>Recent Products</h3>
                        <div class="products-list">
                            <?php if (empty($seller_products)): ?>
                                <div class="empty-state">
                                    <i class="fas fa-box-open"></i>
                                    <p>No products yet. <a href="#add-product" onclick="showSection('add-product')">Add your first product</a></p>
                                </div>
                            <?php else: ?>
                                <?php foreach (array_slice($seller_products, 0, 5) as $product): ?>
                                <div class="product-item">
                                    <img src="<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNTAiIGhlaWdodD0iNTAiIHZpZXdCb3g9IjAgMCA1MCA1MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjUwIiBoZWlnaHQ9IjUwIiBmaWxsPSIjRjhGOUZBIi8+CjxyZWN0IHg9IjEwIiB5PSIxMCIgd2lkdGg9IjMwIiBoZWlnaHQ9IjMwIiBmaWxsPSIjRDFFQ0YxIi8+Cjwvc3ZnPg=='">
                                    <div class="product-info">
                                        <h4><?php echo htmlspecialchars($product['name']); ?></h4>
                                        <p>$<?php echo number_format($product['price'], 2); ?></p>
                                        <span class="stock">Stock: <?php echo $product['stock_quantity']; ?></span>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="recent-orders">
                        <h3>Recent Orders</h3>
                        <div class="orders-list">
                            <?php if (empty($recent_orders)): ?>
                                <div class="empty-state">
                                    <i class="fas fa-shopping-cart"></i>
                                    <p>No orders yet. Orders will appear here when customers purchase your products.</p>
                                </div>
                            <?php else: ?>
                                <?php foreach ($recent_orders as $order): ?>
                                <div class="order-item">
                                    <div class="order-info">
                                        <div class="order-header">
                                            <h4>Order #<?php echo htmlspecialchars($order['order_number']); ?></h4>
                                            <span class="order-status status-<?php echo strtolower($order['status']); ?>">
                                                <?php echo ucfirst($order['status']); ?>
                                            </span>
                                        </div>
                                        <div class="order-details">
                                            <p><strong>Customer:</strong> <?php echo htmlspecialchars($order['first_name'] . ' ' . $order['last_name']); ?></p>
                                            <p><strong>Items:</strong> <?php echo $order['total_items']; ?> | <strong>Revenue:</strong> $<?php echo number_format($order['seller_revenue'], 2); ?></p>
                                            <p><strong>Date:</strong> <?php echo date('M j, Y g:i A', strtotime($order['created_at'])); ?></p>
                                        </div>
                                    </div>
                                    <div class="order-actions">
                                        <button class="btn-small" onclick="viewOrderDetails(<?php echo $order['id']; ?>)">
                                            <i class="fas fa-eye"></i>
                                            View
                                        </button>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Products Section -->
            <section id="products" class="content-section">
                <div class="section-header">
                    <h2>My Products</h2>
                    <button class="btn btn-primary" onclick="showSection('add-product')">
                        <i class="fas fa-plus"></i>
                        Add New Product
                    </button>
                </div>

                <div class="products-table-container">
                    <table class="products-table">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($seller_products as $product): ?>
                            <tr>
                                <td>
                                    <img src="<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-thumb" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNTAiIGhlaWdodD0iNTAiIHZpZXdCb3g9IjAgMCA1MCA1MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjUwIiBoZWlnaHQ9IjUwIiBmaWxsPSIjRjhGOUZBIi8+CjxyZWN0IHg9IjEwIiB5PSIxMCIgd2lkdGg9IjMwIiBoZWlnaHQ9IjMwIiBmaWxsPSIjRDFFQ0YxIi8+Cjwvc3ZnPg=='">
                                </td>
                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                <td><?php echo htmlspecialchars($product['category_name']); ?></td>
                                <td>$<?php echo number_format($product['price'], 2); ?></td>
                                <td>
                                    <span class="stock-badge <?php echo $product['stock_quantity'] <= 5 ? 'low' : 'normal'; ?>">
                                        <?php echo $product['stock_quantity']; ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="status-badge active">Active</span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-icon" onclick="editProduct(<?php echo $product['id']; ?>)">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn-icon" onclick="deleteProduct(<?php echo $product['id']; ?>)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Add Product Section -->
            <section id="add-product" class="content-section">
                <div class="section-header">
                    <h2>Add New Product</h2>
                </div>

                <form class="product-form" action="process-add-product.php" method="POST" enctype="multipart/form-data">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="product_name">Product Name *</label>
                            <input type="text" id="product_name" name="product_name" required>
                        </div>

                        <div class="form-group">
                            <label for="category_id">Category *</label>
                            <select id="category_id" name="category_id" required>
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="price">Price *</label>
                            <input type="number" id="price" name="price" step="0.01" min="0" required>
                        </div>

                        <div class="form-group">
                            <label for="original_price">Original Price</label>
                            <input type="number" id="original_price" name="original_price" step="0.01" min="0">
                        </div>

                        <div class="form-group">
                            <label for="stock_quantity">Stock Quantity *</label>
                            <input type="number" id="stock_quantity" name="stock_quantity" min="0" required>
                        </div>

                        <div class="form-group">
                            <label for="brand">Brand</label>
                            <input type="text" id="brand" name="brand">
                        </div>

                        <div class="form-group">
                            <label for="sku">SKU</label>
                            <input type="text" id="sku" name="sku">
                        </div>

                        <div class="form-group">
                            <label for="product_image">Product Image</label>
                            <input type="file" id="product_image" name="product_image" accept="image/*">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description">Short Description</label>
                        <textarea id="description" name="description" rows="3"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="full_description">Full Description</label>
                        <textarea id="full_description" name="full_description" rows="6"></textarea>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-plus"></i>
                            Add Product
                        </button>
                        <button type="button" class="btn btn-outline" onclick="resetForm()">
                            <i class="fas fa-undo"></i>
                            Reset
                        </button>
                    </div>
                </form>
            </section>

            <!-- Orders Section -->
            <section id="orders" class="content-section">
                <div class="section-header">
                    <h2>Orders Management</h2>
                    <div class="filter-controls">
                        <select id="statusFilter" onchange="filterOrders()">
                            <option value="">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="processing">Processing</option>
                            <option value="shipped">Shipped</option>
                            <option value="delivered">Delivered</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                </div>

                <?php if (empty($seller_orders)): ?>
                    <div class="empty-state-large">
                        <i class="fas fa-shopping-cart"></i>
                        <h3>No Orders Yet</h3>
                        <p>When customers purchase your products, their orders will appear here.</p>
                        <a href="#add-product" onclick="showSection('add-product')" class="btn btn-primary">
                            <i class="fas fa-plus"></i>
                            Add Your First Product
                        </a>
                    </div>
                <?php else: ?>
                    <div class="orders-table-container">
                        <table class="orders-table">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Items</th>
                                    <th>Revenue</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($seller_orders as $order): ?>
                                <tr class="order-row" data-status="<?php echo strtolower($order['status']); ?>">
                                    <td>
                                        <strong>#<?php echo htmlspecialchars($order['order_number']); ?></strong>
                                    </td>
                                    <td>
                                        <div class="customer-info">
                                            <div class="customer-name"><?php echo htmlspecialchars($order['first_name'] . ' ' . $order['last_name']); ?></div>
                                            <div class="customer-email"><?php echo htmlspecialchars($order['email']); ?></div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="items-count"><?php echo $order['total_items']; ?> item(s)</span>
                                    </td>
                                    <td>
                                        <strong class="revenue-amount">$<?php echo number_format($order['seller_revenue'], 2); ?></strong>
                                    </td>
                                    <td>
                                        <span class="status-badge status-<?php echo strtolower($order['status']); ?>">
                                            <?php echo ucfirst($order['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="order-date">
                                            <div><?php echo date('M j, Y', strtotime($order['created_at'])); ?></div>
                                            <div class="order-time"><?php echo date('g:i A', strtotime($order['created_at'])); ?></div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn-icon" onclick="viewOrderDetails(<?php echo $order['id']; ?>)" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn-icon" onclick="updateOrderStatus(<?php echo $order['id']; ?>, '<?php echo strtolower($order['status']); ?>')" title="Update Status">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Profile Section -->
            <section id="profile" class="content-section">
                <div class="section-header">
                    <h2>Profile Settings</h2>
                </div>
                <p class="coming-soon">Profile management coming soon...</p>
            </section>
        </div>
    </main>

    <script src="js/dashboard.js"></script>
</body>
</html>
