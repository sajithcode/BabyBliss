<?php
// Include database connection and auth, define variables at the top
require_once 'config/database.php';
require_once 'config/auth.php';

// Handle direct product purchase from URL parameters
$product_id = isset($_GET['product_id']) ? (int)$_GET['product_id'] : null;
$quantity = isset($_GET['quantity']) ? (int)$_GET['quantity'] : 1;

// Get current user if logged in
$current_user = isLoggedIn() ? getCurrentUser() : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Baby Bliss</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/checkout.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
                        <li><a href="checkout.php" class="nav-link cart-link active">
                            <i class="fas fa-shopping-cart"></i>
                            Cart <span class="cart-count">3</span>
                        </a></li>
                        <?php if (isLoggedIn()): ?>
                            <li class="user-menu">
                                <a href="#" class="nav-link user-link">
                                    <i class="fas fa-user"></i>
                                    <?php echo htmlspecialchars($current_user['first_name']); ?>
                                    <i class="fas fa-chevron-down"></i>
                                </a>
                                <div class="user-dropdown">
                                    <?php if (isSeller()): ?>
                                        <a href="seller-dashboard.php"><i class="fas fa-dashboard"></i> Dashboard</a>
                                    <?php endif; ?>
                                    <a href="#"><i class="fas fa-user"></i> Profile</a>
                                    <a href="client-orders.php"><i class="fas fa-shopping-bag"></i> Orders</a>
                                    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                                </div>
                            </li>
                        <?php else: ?>
                            <li><a href="login.php" class="nav-link">
                                <i class="fas fa-sign-in-alt"></i>
                                Login
                            </a></li>
                            <li><a href="register.php" class="nav-link btn-register">
                                <i class="fas fa-user-plus"></i>
                                Register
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

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="breadcrumb">
                <a href="index.php">Home</a>
                <span class="separator">/</span>
                <a href="categories.php">Categories</a>
                <span class="separator">/</span>
                <span class="current">Checkout</span>
            </div>
            <h1><?php echo $product_id ? 'Buy Now - Checkout' : 'Checkout'; ?></h1>
            <p><?php echo $product_id ? 'Complete your purchase' : 'Review your order and complete your purchase'; ?></p>
        </div>
    </section>

    <!-- Checkout Steps -->
    <section class="checkout-steps">
        <div class="container">
            <div class="steps-nav">
                <?php if (!$product_id): ?>
                <div class="step completed">
                    <span class="step-number">1</span>
                    <span class="step-label">Cart</span>
                </div>
                <?php endif; ?>
                <div class="step active">
                    <span class="step-number"><?php echo $product_id ? '1' : '2'; ?></span>
                    <span class="step-label">Checkout</span>
                </div>
                <div class="step">
                    <span class="step-number"><?php echo $product_id ? '2' : '3'; ?></span>
                    <span class="step-label">Confirmation</span>
                </div>
            </div>
        </div>
    </section>

    <?php
    $cart_items = [];
    
    if ($product_id) {
        // Direct purchase - get product from database
        $product = getProductById($product_id);
        if ($product) {
            $cart_items = [
                [
                    'id' => $product['id'],
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'quantity' => $quantity,
                    'size' => null, // Could be enhanced to get from URL
                    'color' => null, // Could be enhanced to get from URL
                    'image' => $product['image']
                ]
            ];
        }
    } else {
        // Regular cart checkout - dummy data for now
        $cart_items = [
            [
                'id' => 1,
                'name' => 'Organic Cotton Onesie',
                'price' => 24.99,
                'quantity' => 2,
                'size' => '6-9M',
                'color' => 'Blue',
                'image' => 'images/products/onesie-1.jpg'
            ],
            [
                'id' => 2,
                'name' => 'Soft Plush Teddy Bear',
                'price' => 18.99,
                'quantity' => 1,
                'size' => 'Medium (12")',
                'color' => 'Brown',
                'image' => 'images/products/teddy-1.jpg'
            ],
            [
                'id' => 3,
                'name' => 'Organic Baby Food Puree Set',
                'price' => 32.99,
                'quantity' => 1,
                'size' => 'Single Pack (12 jars)',
                'color' => null,
                'image' => 'images/products/puree-1.jpg'
            ]
        ];
    }

    // Calculate totals
    $subtotal = 0;
    $total_items = 0;
    foreach($cart_items as $item) {
        $subtotal += $item['price'] * $item['quantity'];
        $total_items += $item['quantity'];
    }

    $shipping_fee = $subtotal >= 50 ? 0 : 5.99;
    $tax_rate = 0.08; // 8% tax
    $tax_amount = $subtotal * $tax_rate;
    $total = $subtotal + $shipping_fee + $tax_amount;
    ?>

    <!-- Checkout Main -->
    <section class="checkout-main">
        <div class="container">
            <div class="checkout-layout">
                <!-- Customer Information Form -->
                <div class="checkout-form">
                    <h2>Customer Information</h2>
                    
                    <form id="checkoutForm" novalidate>
                        <div class="form-section">
                            <h3><i class="fas fa-user"></i> Personal Details</h3>
                            
                            <div class="form-group">
                                <label for="customerName">Full Name *</label>
                                <input type="text" id="customerName" name="customerName" 
                                       value="<?php echo $current_user ? htmlspecialchars($current_user['first_name'] . ' ' . $current_user['last_name']) : ''; ?>" 
                                       required>
                                <span class="error-message" id="nameError"></span>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="email">Email Address *</label>
                                    <input type="email" id="email" name="email" 
                                           value="<?php echo $current_user ? htmlspecialchars($current_user['email']) : ''; ?>" 
                                           required>
                                    <span class="error-message" id="emailError"></span>
                                </div>

                                <div class="form-group">
                                    <label for="phone">Phone Number *</label>
                                    <input type="tel" id="phone" name="phone" 
                                           value="<?php echo $current_user ? htmlspecialchars($current_user['phone'] ?? '') : ''; ?>" 
                                           required>
                                    <span class="error-message" id="phoneError"></span>
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <h3><i class="fas fa-map-marker-alt"></i> Delivery Address</h3>
                            
                            <div class="form-group">
                                <label for="address">Street Address *</label>
                                <input type="text" id="address" name="address" placeholder="House number and street name" 
                                       value="<?php echo $current_user ? htmlspecialchars($current_user['address'] ?? '') : ''; ?>" 
                                       required>
                                <span class="error-message" id="addressError"></span>
                            </div>

                            <div class="form-group">
                                <label for="apartment">Apartment, Suite, etc. (Optional)</label>
                                <input type="text" id="apartment" name="apartment" placeholder="Apartment, suite, unit, building, floor, etc.">
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="city">City *</label>
                                    <input type="text" id="city" name="city" 
                                           value="<?php echo $current_user ? htmlspecialchars($current_user['city'] ?? '') : ''; ?>" 
                                           required>
                                    <span class="error-message" id="cityError"></span>
                                </div>

                                <div class="form-group">
                                    <label for="state">State/Province *</label>
                                    <select id="state" name="state" required>
                                        <option value="">Select State</option>
                                        <option value="AL" <?php echo ($current_user && $current_user['state'] === 'AL') ? 'selected' : ''; ?>>Alabama</option>
                                        <option value="AK" <?php echo ($current_user && $current_user['state'] === 'AK') ? 'selected' : ''; ?>>Alaska</option>
                                        <option value="AZ" <?php echo ($current_user && $current_user['state'] === 'AZ') ? 'selected' : ''; ?>>Arizona</option>
                                        <option value="AR" <?php echo ($current_user && $current_user['state'] === 'AR') ? 'selected' : ''; ?>>Arkansas</option>
                                        <option value="CA" <?php echo ($current_user && $current_user['state'] === 'CA') ? 'selected' : ''; ?>>California</option>
                                        <option value="CO" <?php echo ($current_user && $current_user['state'] === 'CO') ? 'selected' : ''; ?>>Colorado</option>
                                        <option value="CT" <?php echo ($current_user && $current_user['state'] === 'CT') ? 'selected' : ''; ?>>Connecticut</option>
                                        <option value="DE" <?php echo ($current_user && $current_user['state'] === 'DE') ? 'selected' : ''; ?>>Delaware</option>
                                        <option value="FL" <?php echo ($current_user && $current_user['state'] === 'FL') ? 'selected' : ''; ?>>Florida</option>
                                        <option value="GA" <?php echo ($current_user && $current_user['state'] === 'GA') ? 'selected' : ''; ?>>Georgia</option>
                                        <option value="NY" <?php echo ($current_user && $current_user['state'] === 'NY') ? 'selected' : ''; ?>>New York</option>
                                        <option value="TX" <?php echo ($current_user && $current_user['state'] === 'TX') ? 'selected' : ''; ?>>Texas</option>
                                        <option value="TC" <?php echo ($current_user && $current_user['state'] === 'TC') ? 'selected' : ''; ?>>Test City</option>
                                        <!-- Add more states as needed -->
                                    </select>
                                    <span class="error-message" id="stateError"></span>
                                </div>

                                <div class="form-group">
                                    <label for="zipCode">ZIP/Postal Code *</label>
                                    <input type="text" id="zipCode" name="zipCode" 
                                           value="<?php echo $current_user ? htmlspecialchars($current_user['zip_code'] ?? '') : ''; ?>" 
                                           required>
                                    <span class="error-message" id="zipError"></span>
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <h3><i class="fas fa-clipboard-list"></i> Order Notes</h3>
                            
                            <div class="form-group">
                                <label for="orderNotes">Special Instructions (Optional)</label>
                                <textarea id="orderNotes" name="orderNotes" rows="4" placeholder="Any special delivery instructions or notes about your order"></textarea>
                            </div>
                        </div>

                        <div class="form-section">
                            <h3><i class="fas fa-credit-card"></i> Payment Method</h3>
                            
                            <div class="payment-options">
                                <label class="payment-option">
                                    <input type="radio" name="paymentMethod" value="cod" checked>
                                    <span class="payment-radio"></span>
                                    <div class="payment-info">
                                        <span class="payment-title">Cash on Delivery (COD)</span>
                                        <span class="payment-desc">Pay when your order arrives at your doorstep</span>
                                    </div>
                                    <i class="fas fa-money-bill-wave payment-icon"></i>
                                </label>

                                <label class="payment-option disabled">
                                    <input type="radio" name="paymentMethod" value="card" disabled>
                                    <span class="payment-radio"></span>
                                    <div class="payment-info">
                                        <span class="payment-title">Credit/Debit Card</span>
                                        <span class="payment-desc">Coming soon - Pay securely with your card</span>
                                    </div>
                                    <i class="fas fa-credit-card payment-icon"></i>
                                </label>

                                <label class="payment-option disabled">
                                    <input type="radio" name="paymentMethod" value="digital" disabled>
                                    <span class="payment-radio"></span>
                                    <div class="payment-info">
                                        <span class="payment-title">Digital Wallet</span>
                                        <span class="payment-desc">Coming soon - PayPal, Apple Pay, Google Pay</span>
                                    </div>
                                    <i class="fas fa-wallet payment-icon"></i>
                                </label>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn btn-outline" onclick="goBack()">
                                <i class="fas fa-arrow-left"></i>
                                Back to Cart
                            </button>
                            <button type="submit" class="btn btn-primary btn-large" id="placeOrderBtn">
                                <i class="fas fa-check"></i>
                                Place Order
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Order Summary -->
                <div class="order-summary">
                    <h2>Order Summary</h2>
                    
                    <div class="cart-items">
                        <div class="items-header">
                            <span><?php echo $total_items; ?> Item<?php echo $total_items > 1 ? 's' : ''; ?> in Cart</span>
                            <a href="#" class="edit-cart">Edit Cart</a>
                        </div>

                        <?php foreach($cart_items as $item): ?>
                        <div class="cart-item">
                            <div class="item-image">
                                <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>"
                                     onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iODAiIGhlaWdodD0iODAiIHZpZXdCb3g9IjAgMCA4MCA4MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjgwIiBoZWlnaHQ9IjgwIiBmaWxsPSIjRjhGOUZBIi8+CjxyZWN0IHg9IjIwIiB5PSIyMCIgd2lkdGg9IjQwIiBoZWlnaHQ9IjQwIiBmaWxsPSIjRDFFQ0YxIi8+Cjwvc3ZnPg=='">
                            </div>
                            <div class="item-details">
                                <h4><?php echo $item['name']; ?></h4>
                                <div class="item-options">
                                    <?php if($item['size']): ?>
                                    <span>Size: <?php echo $item['size']; ?></span>
                                    <?php endif; ?>
                                    <?php if($item['color']): ?>
                                    <span>Color: <?php echo $item['color']; ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="item-price-qty">
                                    <span class="quantity">Qty: <?php echo $item['quantity']; ?></span>
                                    <span class="price">$<?php echo number_format($item['price'], 2); ?></span>
                                </div>
                            </div>
                            <div class="item-total">
                                $<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="order-totals">
                        <div class="total-row">
                            <span>Subtotal</span>
                            <span>$<?php echo number_format($subtotal, 2); ?></span>
                        </div>
                        
                        <div class="total-row">
                            <span>Shipping</span>
                            <span><?php echo $shipping_fee > 0 ? '$' . number_format($shipping_fee, 2) : 'FREE'; ?></span>
                        </div>
                        
                        <?php if($shipping_fee == 0 && $subtotal < 50): ?>
                        <div class="shipping-note">
                            <i class="fas fa-info-circle"></i>
                            <span>Free shipping on orders over $50!</span>
                        </div>
                        <?php endif; ?>
                        
                        <div class="total-row">
                            <span>Tax (8%)</span>
                            <span>$<?php echo number_format($tax_amount, 2); ?></span>
                        </div>
                        
                        <div class="total-row total-final">
                            <span>Total</span>
                            <span>$<?php echo number_format($total, 2); ?></span>
                        </div>
                    </div>

                    <div class="order-features">
                        <div class="feature">
                            <i class="fas fa-truck"></i>
                            <div>
                                <strong>Fast Delivery</strong>
                                <p>2-5 business days</p>
                            </div>
                        </div>
                        
                        <div class="feature">
                            <i class="fas fa-shield-alt"></i>
                            <div>
                                <strong>Secure Shopping</strong>
                                <p>Your data is protected</p>
                            </div>
                        </div>
                        
                        <div class="feature">
                            <i class="fas fa-undo"></i>
                            <div>
                                <strong>Easy Returns</strong>
                                <p>30-day return policy</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Order Confirmation Modal -->
    <div id="confirmationModal" class="modal">
        <div class="modal-content">
            <div class="confirmation-header">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h2>Order Placed Successfully!</h2>
                <p>Thank you for your order. We'll process it shortly.</p>
            </div>
            
            <div class="order-details">
                <div class="detail-row">
                    <span>Order Number:</span>
                    <span id="orderNumber">#BB<?php echo date('Ymd') . rand(1000, 9999); ?></span>
                </div>
                <div class="detail-row">
                    <span>Payment Method:</span>
                    <span>Cash on Delivery (COD)</span>
                </div>
                <div class="detail-row">
                    <span>Total Amount:</span>
                    <span>$<?php echo number_format($total, 2); ?></span>
                </div>
                <div class="detail-row">
                    <span>Estimated Delivery:</span>
                    <span><?php echo date('M d, Y', strtotime('+5 days')); ?></span>
                </div>
            </div>
            
            <div class="confirmation-message">
                <div class="message-box">
                    <i class="fas fa-info-circle"></i>
                    <div>
                        <strong>What happens next?</strong>
                        <p>We'll send you an order confirmation email shortly. Your order will be processed and shipped within 1-2 business days. You'll receive tracking information once your order is shipped.</p>
                    </div>
                </div>
            </div>
            
            <div class="confirmation-actions">
                <button class="btn btn-outline" onclick="closeModal()">Continue Shopping</button>
                <?php if (isLoggedIn()): ?>
                    <button class="btn btn-secondary" onclick="goToOrders()">View My Orders</button>
                <?php endif; ?>
                <button class="btn btn-primary" onclick="goToHome()">Go to Homepage</button>
            </div>
        </div>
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
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Contact</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Categories</h4>
                    <ul>
                        <li><a href="categories.php?category=clothing">Baby Clothing</a></li>
                        <li><a href="categories.php?category=food">Baby Food</a></li>
                        <li><a href="categories.php?category=toys">Toys & Games</a></li>
                        <li><a href="categories.php?category=sanitation">Health & Care</a></li>
                        <li><a href="#">Nursery</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Contact Info</h4>
                    <div class="contact-info">
                        <p><i class="fas fa-map-marker-alt"></i> 123 Baby Street, Care City, BC 12345</p>
                        <p><i class="fas fa-phone"></i> +1 (555) 123-4567</p>
                        <p><i class="fas fa-envelope"></i> info@babybliss.com</p>
                    </div>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2025 Baby Bliss. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="js/script.js"></script>
    <script src="js/checkout.js"></script>
</body>
</html>
