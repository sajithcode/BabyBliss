<?php
// Include database connection and auth
require_once 'config/database.php';
require_once 'config/auth.php';

// Get current user if logged in
$current_user = isLoggedIn() ? getCurrentUser() : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details - Baby Bliss</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/product-details.css">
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

    <?php
    // Include database connection
    require_once 'config/database.php';
    
    // Get product ID from URL parameter
    $product_id = isset($_GET['id']) ? (int)$_GET['id'] : 1;

    // Get product from database
    $product = getProductById($product_id);
    
    if (!$product) {
        // Redirect to categories if product not found
        header('Location: categories.php');
        exit();
    }
    
    // Get product images
    $product_images = getProductImages($product_id);
    if (empty($product_images)) {
        $product_images = [['image_url' => $product['image'], 'is_primary' => 1]];
    }
    
    // Get product variants
    $sizes = getProductVariants($product_id, 'size');
    $colors = getProductVariants($product_id, 'color');
    
    // Set stock status
    $product['stock_status'] = $product['stock_quantity'] > 0 ? 'In Stock' : 'Out of Stock';
    ?>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="breadcrumb">
                <a href="index.php">Home</a>
                <span class="separator">/</span>
                <a href="categories.php">Categories</a>
                <span class="separator">/</span>
                <a href="categories.php?category=<?php echo strtolower($product['category_name']); ?>"><?php echo $product['category_name']; ?></a>
                <span class="separator">/</span>
                <span class="current"><?php echo $product['name']; ?></span>
            </div>
        </div>
    </section>

    <!-- Product Details Main -->
    <section class="product-details-main">
        <div class="container">
            <div class="product-layout">
                <!-- Product Images -->
                <div class="product-images">
                    <div class="main-image">
                        <img src="<?php echo $product_images[0]['image_url']; ?>" alt="<?php echo $product['name']; ?>" id="mainProductImage"
                             onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNTAwIiBoZWlnaHQ9IjUwMCIgdmlld0JveD0iMCAwIDUwMCA1MDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSI1MDAiIGhlaWdodD0iNTAwIiBmaWxsPSIjRjhGOUZBIi8+CjxyZWN0IHg9IjE1MCIgeT0iMTUwIiB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgZmlsbD0iI0QxRUNGMSIvPgo8L3N2Zz4='">
                        <div class="image-badge"><?php echo $product['category_name']; ?></div>
                        <button class="zoom-btn" onclick="zoomImage()">
                            <i class="fas fa-search-plus"></i>
                        </button>
                    </div>
                    
                    <div class="thumbnail-images">
                        <?php foreach($product_images as $index => $image): ?>
                        <img src="<?php echo $image['image_url']; ?>" alt="<?php echo $product['name']; ?> - Image <?php echo $index + 1; ?>" 
                             class="thumbnail <?php echo $index === 0 ? 'active' : ''; ?>"
                             onclick="changeMainImage('<?php echo $image['image_url']; ?>', this)"
                             onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgdmlld0JveD0iMCAwIDEwMCAxMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIxMDAiIGhlaWdodD0iMTAwIiBmaWxsPSIjRjhGOUZBIi8+CjxyZWN0IHg9IjI1IiB5PSIyNSIgd2lkdGg9IjUwIiBoZWlnaHQ9IjUwIiBmaWxsPSIjRDFFQ0YxIi8+Cjwvc3ZnPg=='">
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Product Information -->
                <div class="product-info">
                    <div class="product-meta">
                        <span class="brand"><?php echo $product['brand']; ?></span>
                        <span class="sku">SKU: <?php echo $product['sku']; ?></span>
                    </div>

                    <h1 class="product-title"><?php echo $product['name']; ?></h1>

                    <div class="product-rating">
                        <div class="stars">
                            <?php 
                            for($i = 1; $i <= 5; $i++):
                                if($i <= floor($product['rating'])):
                            ?>
                                <i class="fas fa-star"></i>
                            <?php 
                                elseif($i <= $product['rating']):
                            ?>
                                <i class="fas fa-star-half-alt"></i>
                            <?php 
                                else:
                            ?>
                                <i class="far fa-star"></i>
                            <?php 
                                endif;
                            endfor; 
                            ?>
                        </div>
                        <span class="rating-text"><?php echo $product['rating']; ?> (<?php echo $product['reviews_count']; ?> reviews)</span>
                        <a href="#reviews" class="write-review">Write a Review</a>
                    </div>

                    <div class="product-price">
                        <span class="current-price">$<?php echo number_format($product['price'], 2); ?></span>
                        <?php if($product['original_price']): ?>
                        <span class="original-price">$<?php echo number_format($product['original_price'], 2); ?></span>
                        <span class="discount">Save $<?php echo number_format($product['original_price'] - $product['price'], 2); ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="product-description">
                        <p><?php echo $product['description']; ?></p>
                    </div>

                    <div class="stock-info">
                        <span class="stock-status <?php echo strtolower(str_replace(' ', '-', $product['stock_status'])); ?>">
                            <i class="fas fa-check-circle"></i>
                            <?php echo $product['stock_status']; ?>
                        </span>
                        <span class="stock-quantity"><?php echo $product['stock_quantity']; ?> items available</span>
                    </div>

                    <!-- Product Options -->
                    <div class="product-options">
                        <?php if(!empty($sizes)): ?>
                        <div class="option-group">
                            <label>Size:</label>
                            <div class="size-options">
                                <?php foreach($sizes as $size): ?>
                                <button class="size-btn" onclick="selectSize(this, '<?php echo $size['variant_value']; ?>')"><?php echo $size['variant_value']; ?></button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if(!empty($colors)): ?>
                        <div class="option-group">
                            <label>Color:</label>
                            <div class="color-options">
                                <?php foreach($colors as $color): ?>
                                <button class="color-btn" onclick="selectColor(this, '<?php echo $color['variant_value']; ?>')" title="<?php echo $color['variant_value']; ?>">
                                    <span class="color-swatch" style="background-color: <?php echo strtolower($color['variant_value']); ?>;"></span>
                                    <?php echo $color['variant_value']; ?>
                                </button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <div class="option-group">
                            <label>Quantity:</label>
                            <div class="quantity-selector">
                                <button class="qty-btn minus" onclick="changeQuantity(-1)">-</button>
                                <input type="number" id="quantity" value="1" min="1" max="<?php echo $product['stock_quantity']; ?>" readonly>
                                <button class="qty-btn plus" onclick="changeQuantity(1)">+</button>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="product-actions">
                        <button class="btn btn-primary btn-large buy-now-btn" onclick="buyNow(<?php echo $product['id']; ?>)">
                            <i class="fas fa-credit-card"></i>
                            Buy Now
                        </button>
                        <button class="btn btn-outline btn-large wishlist-btn" onclick="addToWishlist(<?php echo $product['id']; ?>)">
                            <i class="far fa-heart"></i>
                            Wishlist
                        </button>
                    </div>

                    <!-- Additional Info -->
                    <div class="additional-info">
                        <div class="info-item">
                            <i class="fas fa-truck"></i>
                            <span>Free shipping on orders over $50</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-undo"></i>
                            <span>30-day return policy</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-shield-alt"></i>
                            <span>1-year warranty included</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Tabs -->
            <div class="product-tabs">
                <div class="tab-nav">
                    <button class="tab-btn active" onclick="showTab('description')">Description</button>
                    <button class="tab-btn" onclick="showTab('specifications')">Specifications</button>
                    <button class="tab-btn" onclick="showTab('reviews')">Reviews (<?php echo $product['reviews_count']; ?>)</button>
                    <button class="tab-btn" onclick="showTab('shipping')">Shipping & Returns</button>
                </div>

                <div class="tab-content">
                    <div id="description" class="tab-panel active">
                        <h3>Product Description</h3>
                        <div class="description-content">
                            <?php echo nl2br($product['full_description']); ?>
                        </div>
                        
                        <?php if($product['tags']): ?>
                        <div class="product-tags">
                            <h4>Tags:</h4>
                            <?php foreach($product['tags'] as $tag): ?>
                            <span class="tag"><?php echo $tag; ?></span>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div id="specifications" class="tab-panel">
                        <h3>Product Specifications</h3>
                        <table class="specs-table">
                            <tr>
                                <td>Brand</td>
                                <td><?php echo $product['brand']; ?></td>
                            </tr>
                            <tr>
                                <td>SKU</td>
                                <td><?php echo $product['sku']; ?></td>
                            </tr>
                            <tr>
                                <td>Category</td>
                                <td><?php echo $product['category_name']; ?></td>
                            </tr>
                            <?php if(!empty($sizes)): ?>
                            <tr>
                                <td>Available Sizes</td>
                                <td><?php echo implode(', ', array_column($sizes, 'variant_value')); ?></td>
                            </tr>
                            <?php endif; ?>
                            <?php if(!empty($colors)): ?>
                            <tr>
                                <td>Available Colors</td>
                                <td><?php echo implode(', ', array_column($colors, 'variant_value')); ?></td>
                            </tr>
                            <?php endif; ?>
                            <tr>
                                <td>Stock Status</td>
                                <td><?php echo $product['stock_status']; ?></td>
                            </tr>
                        </table>
                    </div>

                    <div id="reviews" class="tab-panel">
                        <h3>Customer Reviews</h3>
                        <div class="reviews-summary">
                            <div class="rating-overview">
                                <div class="avg-rating">
                                    <span class="rating-number"><?php echo $product['rating']; ?></span>
                                    <div class="stars">
                                        <?php 
                                        for($i = 1; $i <= 5; $i++):
                                            if($i <= floor($product['rating'])):
                                        ?>
                                            <i class="fas fa-star"></i>
                                        <?php 
                                            elseif($i <= $product['rating']):
                                        ?>
                                            <i class="fas fa-star-half-alt"></i>
                                        <?php 
                                            else:
                                        ?>
                                            <i class="far fa-star"></i>
                                        <?php 
                                            endif;
                                        endfor; 
                                        ?>
                                    </div>
                                    <p><?php echo $product['reviews_count']; ?> reviews</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="reviews-list">
                            <!-- Dummy reviews -->
                            <div class="review-item">
                                <div class="review-header">
                                    <div class="reviewer-info">
                                        <span class="reviewer-name">Sarah M.</span>
                                        <div class="review-rating">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                        </div>
                                    </div>
                                    <span class="review-date">2 days ago</span>
                                </div>
                                <div class="review-content">
                                    <h4>Excellent quality!</h4>
                                    <p>This product exceeded my expectations. The quality is amazing and my baby loves it. Highly recommended!</p>
                                </div>
                            </div>

                            <div class="review-item">
                                <div class="review-header">
                                    <div class="reviewer-info">
                                        <span class="reviewer-name">Mike D.</span>
                                        <div class="review-rating">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="far fa-star"></i>
                                        </div>
                                    </div>
                                    <span class="review-date">1 week ago</span>
                                </div>
                                <div class="review-content">
                                    <h4>Great value for money</h4>
                                    <p>Good product overall. Fast delivery and exactly as described. Would buy again.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="shipping" class="tab-panel">
                        <h3>Shipping & Returns</h3>
                        <div class="shipping-info">
                            <div class="info-section">
                                <h4><i class="fas fa-truck"></i> Shipping Information</h4>
                                <ul>
                                    <li>Free standard shipping on orders over $50</li>
                                    <li>Standard shipping (5-7 business days): $5.99</li>
                                    <li>Express shipping (2-3 business days): $12.99</li>
                                    <li>Overnight shipping: $24.99</li>
                                </ul>
                            </div>
                            
                            <div class="info-section">
                                <h4><i class="fas fa-undo"></i> Return Policy</h4>
                                <ul>
                                    <li>30-day return window from delivery date</li>
                                    <li>Items must be in original condition</li>
                                    <li>Free returns for defective items</li>
                                    <li>Return shipping fee applies for non-defective returns</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Products -->
    <section class="related-products">
        <div class="container">
            <h2 class="section-title">Related Products</h2>
            <div class="products-grid">
                <!-- Sample related products -->
                <div class="product-card">
                    <div class="product-image">
                        <img src="images/related-1.jpg" alt="Related Product 1" 
                             onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgdmlld0JveD0iMCAwIDIwMCAyMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iMjAwIiBmaWxsPSIjRjhGOUZBIi8+CjxyZWN0IHg9IjUwIiB5PSI1MCIgd2lkdGg9IjEwMCIgaGVpZ2h0PSIxMDAiIGZpbGw9IiNEMUVDRjEiLz4KPHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0iIzZCNzI4MCIgdHJhbnNmb3JtPSJ0cmFuc2xhdGUoODAsIDgwKSI+CjwvZz4KPC9zdmc+'">
                        <div class="product-badge">Clothing</div>
                    </div>
                    <div class="product-info">
                        <h4>Baby Sleep Suit</h4>
                        <p class="product-price">$32.99</p>
                        <button class="btn btn-primary" onclick="viewProduct(2)">View Product</button>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <img src="images/related-2.jpg" alt="Related Product 2" 
                             onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgdmlld0JveD0iMCAwIDIwMCAyMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iMjAwIiBmaWxsPSIjRjhGOUZBIi8+CjxyZWN0IHg9IjUwIiB5PSI1MCIgd2lkdGg9IjEwMCIgaGVpZ2h0PSIxMDAiIGZpbGw9IiNEMUVDRjEiLz4KPHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0iIzZCNzI4MCIgdHJhbnNmb3JtPSJ0cmFuc2xhdGUoODAsIDgwKSI+CjwvZz4KPC9zdmc+'">
                        <div class="product-badge">Clothing</div>
                    </div>
                    <div class="product-info">
                        <h4>Cute Romper Set</h4>
                        <p class="product-price">$18.99</p>
                        <button class="btn btn-primary" onclick="viewProduct(3)">View Product</button>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <img src="images/related-3.jpg" alt="Related Product 3" 
                             onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgdmlld0JveD0iMCAwIDIwMCAyMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iMjAwIiBmaWxsPSIjRjhGOUZBIi8+CjxyZWN0IHg9IjUwIiB5PSI1MCIgd2lkdGg9IjEwMCIgaGVpZ2h0PSIxMDAiIGZpbGw9IiNEMUVDRjEiLz4KPHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0iIzZCNzI4MCIgdHJhbnNmb3JtPSJ0cmFuc2xhdGUoODAsIDgwKSI+CjwvZz4KPC9zdmc+'">
                        <div class="product-badge">Clothing</div>
                    </div>
                    <div class="product-info">
                        <h4>Winter Baby Jacket</h4>
                        <p class="product-price">$45.99</p>
                        <button class="btn btn-primary" onclick="viewProduct(4)">View Product</button>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <img src="images/related-4.jpg" alt="Related Product 4" 
                             onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgdmlld0JveD0iMCAwIDIwMCAyMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iMjAwIiBmaWxsPSIjRjhGOUZBIi8+CjxyZWN0IHg9IjUwIiB5PSI1MCIgd2lkdGg9IjEwMCIgaGVpZ2h0PSIxMDAiIGZpbGw9IiNEMUVDRjEiLz4KPHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0iIzZCNzI4MCIgdHJhbnNmb3JtPSJ0cmFuc2xhdGUoODAsIDgwKSI+CjwvZz4KPC9zdmc+'">
                        <div class="product-badge">Clothing</div>
                    </div>
                    <div class="product-info">
                        <h4>Baby Mittens Set</h4>
                        <p class="product-price">$12.99</p>
                        <button class="btn btn-primary" onclick="viewProduct(5)">View Product</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
    <script src="js/product-details.js"></script>
</body>
</html>
