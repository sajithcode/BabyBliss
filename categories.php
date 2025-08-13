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
    <title>Categories - Baby Bliss</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/categories.css">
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
                        <li><a href="categories.php" class="nav-link active">Categories</a></li>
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

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="breadcrumb">
                <a href="index.php">Home</a>
                <span class="separator">/</span>
                <span class="current">Categories</span>
            </div>
            <h1>Product Categories</h1>
            <p>Browse our complete collection of baby care products</p>
        </div>
    </section>

    <!-- Search Bar -->
    <section class="search-section">
        <div class="container">
            <div class="search-wrapper">
                <div class="search-box">
                    <input type="text" id="searchInput" placeholder="Search products by name or keyword..." class="search-input">
                    <button class="search-btn" onclick="performSearch()">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                <div class="search-filters">
                    <button class="filter-btn active" onclick="sortProducts('default')">Default</button>
                    <button class="filter-btn" onclick="sortProducts('price-low')">Price: Low to High</button>
                    <button class="filter-btn" onclick="sortProducts('price-high')">Price: High to Low</button>
                    <button class="filter-btn" onclick="sortProducts('name')">Name A-Z</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="categories-main">
        <div class="container">
            <div class="categories-layout">
                <!-- Category Filter Sidebar -->
                <aside class="category-sidebar">
                    <div class="sidebar-header">
                        <h3>Categories</h3>
                        <button class="sidebar-toggle" id="sidebarToggle">
                            <i class="fas fa-filter"></i>
                        </button>
                    </div>
                    
                    <div class="sidebar-content" id="sidebarContent">
                        <div class="category-filters">
                            <div class="filter-group">
                                <h4>Product Categories</h4>
                                <ul class="category-list">
                                    <li>
                                        <label class="category-item">
                                            <input type="checkbox" value="all" checked onchange="filterByCategory()">
                                            <span class="checkmark"></span>
                                            <span class="category-name">All Products</span>
                                            <span class="product-count" id="count-all">24</span>
                                        </label>
                                    </li>
                                    <li>
                                        <label class="category-item">
                                            <input type="checkbox" value="clothing" onchange="filterByCategory()">
                                            <span class="checkmark"></span>
                                            <span class="category-name">Clothing</span>
                                            <span class="product-count" id="count-clothing">8</span>
                                        </label>
                                    </li>
                                    <li>
                                        <label class="category-item">
                                            <input type="checkbox" value="food" onchange="filterByCategory()">
                                            <span class="checkmark"></span>
                                            <span class="category-name">Food</span>
                                            <span class="product-count" id="count-food">6</span>
                                        </label>
                                    </li>
                                    <li>
                                        <label class="category-item">
                                            <input type="checkbox" value="toys" onchange="filterByCategory()">
                                            <span class="checkmark"></span>
                                            <span class="category-name">Toys</span>
                                            <span class="product-count" id="count-toys">7</span>
                                        </label>
                                    </li>
                                    <li>
                                        <label class="category-item">
                                            <input type="checkbox" value="sanitation" onchange="filterByCategory()">
                                            <span class="checkmark"></span>
                                            <span class="category-name">Sanitation</span>
                                            <span class="product-count" id="count-sanitation">3</span>
                                        </label>
                                    </li>
                                </ul>
                            </div>

                            <div class="filter-group">
                                <h4>Price Range</h4>
                                <div class="price-filter">
                                    <div class="price-inputs">
                                        <input type="number" id="minPrice" placeholder="Min" min="0" step="0.01">
                                        <span>-</span>
                                        <input type="number" id="maxPrice" placeholder="Max" min="0" step="0.01">
                                    </div>
                                    <button class="btn btn-outline btn-sm" onclick="filterByPrice()">Apply</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </aside>

                <!-- Product Grid -->
                <main class="products-main">
                    <div class="products-header">
                        <div class="results-info">
                            <span id="resultsCount">24</span> products found
                        </div>
                        <div class="view-options">
                            <button class="view-btn active" onclick="changeView('grid')" title="Grid View">
                                <i class="fas fa-th"></i>
                            </button>
                            <button class="view-btn" onclick="changeView('list')" title="List View">
                                <i class="fas fa-list"></i>
                            </button>
                        </div>
                    </div>

                    <div class="products-grid" id="productsGrid">
                        <?php
                        // Include database connection
                        require_once 'config/database.php';
                        
                        // Get category filter from URL
                        $category_filter = isset($_GET['category']) ? $_GET['category'] : null;
                        
                        // Get all products or filtered by category
                        if ($category_filter) {
                            // Find category ID by name
                            $categories = getCategories();
                            $category_id = null;
                            foreach ($categories as $cat) {
                                if (strtolower($cat['name']) === strtolower($category_filter)) {
                                    $category_id = $cat['id'];
                                    break;
                                }
                            }
                            $products = $category_id ? getProductsByCategory($category_id) : getProductsByCategory();
                        } else {
                            $products = getProductsByCategory();
                        }

                        foreach($products as $product):
                        ?>
                            <!-- [
                                'id' => 1,
                                'name' => 'Organic Cotton Onesie',
                                'description' => 'Soft and comfortable organic cotton onesie perfect for everyday wear.',
                                'price' => 24.99,
                                'image' => 'images/clothing1.jpg',
                                'category' => 'clothing',
                                'rating' => 4.5,
                                'reviews' => 23
                            ],
                            [
                                'id' => 2,
                                'name' => 'Baby Sleep Suit',
                                'description' => 'Cozy sleep suit to keep your baby warm and comfortable all night.',
                                'price' => 32.99,
                                'image' => 'images/clothing2.jpg',
                                'category' => 'clothing',
                                'rating' => 4.8,
                                'reviews' => 15
                            ],
                            [
                                'id' => 3,
                                'name' => 'Cute Romper Set',
                                'description' => 'Adorable romper set with matching accessories for special occasions.',
                                'price' => 18.99,
                                'image' => 'images/clothing3.jpg',
                                'category' => 'clothing',
                                'rating' => 4.3,
                                'reviews' => 31
                            ],
                            [
                                'id' => 4,
                                'name' => 'Winter Baby Jacket',
                                'description' => 'Warm and stylish jacket to protect your baby during cold weather.',
                                'price' => 45.99,
                                'image' => 'images/clothing4.jpg',
                                'category' => 'clothing',
                                'rating' => 4.7,
                                'reviews' => 12
                            ],
                            [
                                'id' => 5,
                                'name' => 'Baby Mittens Set',
                                'description' => 'Soft mittens to keep tiny hands warm and prevent scratching.',
                                'price' => 12.99,
                                'image' => 'images/clothing5.jpg',
                                'category' => 'clothing',
                                'rating' => 4.4,
                                'reviews' => 28
                            ],
                            [
                                'id' => 6,
                                'name' => 'Organic Baby Socks',
                                'description' => 'Pack of 6 organic cotton socks in different colors.',
                                'price' => 16.99,
                                'image' => 'images/clothing6.jpg',
                                'category' => 'clothing',
                                'rating' => 4.6,
                                'reviews' => 45
                            ],
                            [
                                'id' => 7,
                                'name' => 'Baby Bib Set',
                                'description' => 'Waterproof bibs with cute designs to keep clothes clean.',
                                'price' => 14.99,
                                'image' => 'images/clothing7.jpg',
                                'category' => 'clothing',
                                'rating' => 4.2,
                                'reviews' => 19
                            ],
                            [
                                'id' => 8,
                                'name' => 'Baby Hat Collection',
                                'description' => 'Set of 3 soft hats to protect your baby\'s head.',
                                'price' => 22.99,
                                'image' => 'images/clothing8.jpg',
                                'category' => 'clothing',
                                'rating' => 4.5,
                                'reviews' => 17
                            ],

                            // Food Products
                            [
                                'id' => 9,
                                'name' => 'Organic Baby Puree Set',
                                'description' => 'Nutritious organic fruit and vegetable purees for growing babies.',
                                'price' => 28.99,
                                'image' => 'images/food1.jpg',
                                'category' => 'food',
                                'rating' => 4.8,
                                'reviews' => 42
                            ],
                            [
                                'id' => 10,
                                'name' => 'Baby Cereal Mix',
                                'description' => 'Iron-fortified cereal perfect for baby\'s first solid foods.',
                                'price' => 15.99,
                                'image' => 'images/food2.jpg',
                                'category' => 'food',
                                'rating' => 4.6,
                                'reviews' => 35
                            ],
                            [
                                'id' => 11,
                                'name' => 'Fruit Snack Puffs',
                                'description' => 'Melt-in-mouth puffs made with real fruit for toddlers.',
                                'price' => 12.99,
                                'image' => 'images/food3.jpg',
                                'category' => 'food',
                                'rating' => 4.4,
                                'reviews' => 27
                            ],
                            [
                                'id' => 12,
                                'name' => 'Baby Formula Milk',
                                'description' => 'Complete nutrition formula milk for healthy baby growth.',
                                'price' => 35.99,
                                'image' => 'images/food4.jpg',
                                'category' => 'food',
                                'rating' => 4.7,
                                'reviews' => 63
                            ],
                            [
                                'id' => 13,
                                'name' => 'Teething Biscuits',
                                'description' => 'Gentle biscuits to soothe teething discomfort.',
                                'price' => 9.99,
                                'image' => 'images/food5.jpg',
                                'category' => 'food',
                                'rating' => 4.3,
                                'reviews' => 21
                            ],
                            [
                                'id' => 14,
                                'name' => 'Baby Smoothie Pouches',
                                'description' => 'Convenient fruit and veggie smoothie pouches for on-the-go.',
                                'price' => 18.99,
                                'image' => 'images/food6.jpg',
                                'category' => 'food',
                                'rating' => 4.5,
                                'reviews' => 38
                            ],

                            // Toys
                            [
                                'id' => 15,
                                'name' => 'Soft Plush Teddy Bear',
                                'description' => 'Cuddly teddy bear made from hypoallergenic materials.',
                                'price' => 24.99,
                                'image' => 'images/toys1.jpg',
                                'category' => 'toys',
                                'rating' => 4.9,
                                'reviews' => 56
                            ],
                            [
                                'id' => 16,
                                'name' => 'Colorful Stacking Rings',
                                'description' => 'Educational stacking toy to develop motor skills.',
                                'price' => 16.99,
                                'image' => 'images/toys2.jpg',
                                'category' => 'toys',
                                'rating' => 4.6,
                                'reviews' => 29
                            ],
                            [
                                'id' => 17,
                                'name' => 'Musical Baby Rattle',
                                'description' => 'Gentle musical rattle to stimulate baby\'s senses.',
                                'price' => 11.99,
                                'image' => 'images/toys3.jpg',
                                'category' => 'toys',
                                'rating' => 4.4,
                                'reviews' => 33
                            ],
                            [
                                'id' => 18,
                                'name' => 'Building Blocks Set',
                                'description' => 'Large, safe building blocks for creative play.',
                                'price' => 29.99,
                                'image' => 'images/toys4.jpg',
                                'category' => 'toys',
                                'rating' => 4.7,
                                'reviews' => 41
                            ],
                            [
                                'id' => 19,
                                'name' => 'Interactive Learning Tablet',
                                'description' => 'Educational tablet with lights, sounds, and learning activities.',
                                'price' => 39.99,
                                'image' => 'images/toys5.jpg',
                                'category' => 'toys',
                                'rating' => 4.8,
                                'reviews' => 24
                            ],
                            [
                                'id' => 20,
                                'name' => 'Baby Mobile Toy',
                                'description' => 'Hanging mobile with soothing music and rotating figures.',
                                'price' => 34.99,
                                'image' => 'images/toys6.jpg',
                                'category' => 'toys',
                                'rating' => 4.5,
                                'reviews' => 18
                            ],
                            [
                                'id' => 21,
                                'name' => 'Push and Pull Toy',
                                'description' => 'Wooden push-pull toy to encourage walking and movement.',
                                'price' => 26.99,
                                'image' => 'images/toys7.jpg',
                                'category' => 'toys',
                                'rating' => 4.6,
                                'reviews' => 22
                            ],

                            // Sanitation
                            [
                                'id' => 22,
                                'name' => 'Gentle Baby Shampoo',
                                'description' => 'Tear-free shampoo with natural ingredients for delicate hair.',
                                'price' => 13.99,
                                'image' => 'images/sanitation1.jpg',
                                'category' => 'sanitation',
                                'rating' => 4.7,
                                'reviews' => 52
                            ],
                            [
                                'id' => 23,
                                'name' => 'Baby Wipes Pack',
                                'description' => 'Ultra-soft, alcohol-free wipes for sensitive skin.',
                                'price' => 8.99,
                                'image' => 'images/sanitation2.jpg',
                                'category' => 'sanitation',
                                'rating' => 4.8,
                                'reviews' => 74
                            ],
                            [
                                'id' => 24,
                                'name' => 'Diaper Rash Cream',
                                'description' => 'Protective cream to prevent and treat diaper rash.',
                                'price' => 11.99,
                                'image' => 'images/sanitation3.jpg',
                                'category' => 'sanitation',
                                'rating' => 4.6,
                                'reviews' => 36
                            ]
                        ]; -->

                        <!-- foreach($products as $product): -->
                        <!-- ?> -->
                        <div class="product-card" data-category="<?php echo strtolower($product['category_name']); ?>" data-price="<?php echo $product['price']; ?>" data-name="<?php echo strtolower($product['name']); ?>">
                            <div class="product-image">
                                <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" 
                                     onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgdmlld0JveD0iMCAwIDIwMCAyMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iMjAwIiBmaWxsPSIjRjhGOUZBIi8+CjxyZWN0IHg9IjUwIiB5PSI1MCIgd2lkdGg9IjEwMCIgaGVpZ2h0PSIxMDAiIGZpbGw9IiNEMUVDRjEiLz4KPHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0iIzZCNzI4MCIgdHJhbnNmb3JtPSJ0cmFuc2xhdGUoODAsIDgwKSI+CjwvZz4KPC9zdmc+'">
                                <div class="product-badge"><?php echo $product['category_name']; ?></div>
                                <div class="product-overlay">
                                    <button class="quick-view-btn" onclick="quickView(<?php echo $product['id']; ?>)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="product-info">
                                <h4><?php echo $product['name']; ?></h4>
                                <p class="product-description"><?php echo substr($product['description'], 0, 80) . '...'; ?></p>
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
                                    <span class="rating-text">(<?php echo $product['reviews_count']; ?> reviews)</span>
                                </div>
                                <div class="product-footer">
                                    <div class="product-price">
                                        <?php if ($product['original_price']): ?>
                                            <span class="original-price">$<?php echo number_format($product['original_price'], 2); ?></span>
                                        <?php endif; ?>
                                        <span class="current-price">$<?php echo number_format($product['price'], 2); ?></span>
                                    </div>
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
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Pagination -->
                    <div class="pagination-wrapper">
                        <nav class="pagination">
                            <button class="page-btn prev-btn" disabled>
                                <i class="fas fa-chevron-left"></i>
                                Previous
                            </button>
                            <div class="page-numbers">
                                <button class="page-btn active">1</button>
                                <button class="page-btn">2</button>
                                <button class="page-btn">3</button>
                                <span class="dots">...</span>
                                <button class="page-btn">8</button>
                            </div>
                            <button class="page-btn next-btn">
                                Next
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </nav>
                    </div>
                </main>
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
    <script src="js/categories.js"></script>
    <script>
        // Handle URL parameters for category filtering
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const categoryParam = urlParams.get('category');
            
            if (categoryParam) {
                // Uncheck "all" and check the specific category
                const allCheckbox = document.querySelector('.category-item input[value="all"]');
                const categoryCheckbox = document.querySelector(`.category-item input[value="${categoryParam}"]`);
                
                if (allCheckbox && categoryCheckbox) {
                    allCheckbox.checked = false;
                    categoryCheckbox.checked = true;
                    
                    // Trigger filter update
                    setTimeout(() => {
                        filterByCategory();
                    }, 100);
                }
            }
        });
    </script>
</body>
</html>
