<?php
require_once 'config/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baby Bliss - Your Online Baby Care Store</title>
    <link rel="stylesheet" href="css/style.css">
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
                        <li><a href="#" class="nav-link active">Home</a></li>
                        <li><a href="categories.php" class="nav-link">Categories</a></li>
                        <li><a href="contact.php" class="nav-link">Contact Us</a></li>
                        <li><a href="checkout.php" class="nav-link cart-link">
                            <i class="fas fa-shopping-cart"></i>
                            Cart <span class="cart-count">0</span>
                        </a></li>
                        <?php if (isLoggedIn()): ?>
                            <?php $current_user = getCurrentUser(); ?>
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

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <h1>Welcome to Baby Bliss</h1>
                    <p>Your Online Baby Care Store</p>
                    <p class="hero-description">Discover the finest collection of baby essentials, from clothing to toys, food to sanitation products. Everything your little one needs for a happy and healthy start.</p>
                    <button class="btn btn-primary">Shop Now</button>
                </div>
                <div class="hero-image">
                    <img src="images/hero-baby.webp" alt="Happy Baby" >
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Categories -->
    <section class="featured-categories">
        <div class="container">
            <h2 class="section-title">Shop by Category</h2>
            <div class="categories-grid">
                <div class="category-card">
                    <div class="category-image">
                        <i class="fas fa-tshirt"></i>
                    </div>
                    <h3>Clothing</h3>
                    <p>Comfortable & stylish baby clothes</p>
                    <a href="categories.php?category=clothing" class="btn btn-outline">Explore</a>
                </div>
                
                <div class="category-card">
                    <div class="category-image">
                        <i class="fas fa-apple-alt"></i>
                    </div>
                    <h3>Food</h3>
                    <p>Nutritious baby food & snacks</p>
                    <a href="categories.php?category=food" class="btn btn-outline">Explore</a>
                </div>
                
                <div class="category-card">
                    <div class="category-image">
                        <i class="fas fa-puzzle-piece"></i>
                    </div>
                    <h3>Toys</h3>
                    <p>Educational & fun toys</p>
                    <a href="categories.php?category=toys" class="btn btn-outline">Explore</a>
                </div>
                
                <div class="category-card">
                    <div class="category-image">
                        <i class="fas fa-hand-sparkles"></i>
                    </div>
                    <h3>Sanitation</h3>
                    <p>Safe & gentle hygiene products</p>
                    <a href="categories.php?category=sanitation" class="btn btn-outline">Explore</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="featured-products">
        <div class="container">
            <h2 class="section-title">Featured Products</h2>
            <div class="products-grid">
                <?php
                // Include database connection
                require_once 'config/database.php';
                
                // Get featured products from database (limit to 6)
                $featured_products = getProductsByCategory(null, 6);

                foreach($featured_products as $product):
                ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" 
                             onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgdmlld0JveD0iMCAwIDIwMCAyMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iMjAwIiBmaWxsPSIjRjhGOUZBIi8+CjxyZWN0IHg9IjUwIiB5PSI1MCIgd2lkdGg9IjEwMCIgaGVpZ2h0PSIxMDAiIGZpbGw9IiNEMUVDRjEiLz4KPHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0iIzZCNzI4MCIgdHJhbnNmb3JtPSJ0cmFuc2xhdGUoODAsIDgwKSI+CjwvZz4KPC9zdmc+'">
                        <div class="product-badge"><?php echo $product['category_name']; ?></div>
                    </div>
                    <div class="product-info">
                        <h4><?php echo $product['name']; ?></h4>
                        <p class="product-price">$<?php echo number_format($product['price'], 2); ?></p>
                        <div class="product-actions">
                            <a href="product-details.php?id=<?php echo $product['id']; ?>" class="btn btn-outline btn-modern">
                                <i class="fas fa-eye"></i>
                                View Details
                            </a>
                            <a href="checkout.php?product_id=<?php echo $product['id']; ?>&quantity=1" class="btn btn-primary btn-modern">
                                <i class="fas fa-shopping-cart"></i>
                                Buy Now
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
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
                        <li><a href="#">Home</a></li>
                        <li><a href="#">Categories</a></li>
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Contact</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Categories</h4>
                    <ul>
                        <li><a href="#">Baby Clothing</a></li>
                        <li><a href="#">Baby Food</a></li>
                        <li><a href="#">Toys & Games</a></li>
                        <li><a href="#">Health & Care</a></li>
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
</body>
</html>
