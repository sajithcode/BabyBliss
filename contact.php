<?php
// Include auth system
require_once 'config/auth.php';

// Get current user if logged in
$current_user = isLoggedIn() ? getCurrentUser() : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Baby Bliss</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/contact.css">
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
                        <li><a href="contact.php" class="nav-link active">Contact Us</a></li>
                        <li><a href="checkout.php" class="nav-link cart-link">
                            <i class="fas fa-shopping-cart"></i>
                            Cart <span class="cart-count">3</span>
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
                <span class="current">Contact Us</span>
            </div>
            <h1>Contact Us</h1>
            <p>We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
        </div>
    </section>

    <!-- Contact Main -->
    <section class="contact-main">
        <div class="container">
            <div class="contact-layout">
                <!-- Contact Form -->
                <div class="contact-form-section">
                    <div class="contact-form-card">
                        <div class="form-header">
                            <h2>Send us a Message</h2>
                            <p>Have a question, suggestion, or just want to say hello? We're here to help!</p>
                        </div>
                        
                        <form id="contactForm" novalidate>
                            <div class="form-group">
                                <label for="name">Your Name *</label>
                                <input type="text" id="name" name="name" required placeholder="Enter your full name">
                                <span class="error-message" id="nameError"></span>
                            </div>

                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input type="email" id="email" name="email" required placeholder="Enter your email address">
                                <span class="error-message" id="emailError"></span>
                            </div>

                            <div class="form-group">
                                <label for="subject">Subject (Optional)</label>
                                <select id="subject" name="subject">
                                    <option value="">Select a subject</option>
                                    <option value="general">General Inquiry</option>
                                    <option value="product">Product Question</option>
                                    <option value="order">Order Support</option>
                                    <option value="shipping">Shipping & Delivery</option>
                                    <option value="return">Returns & Exchanges</option>
                                    <option value="complaint">Complaint</option>
                                    <option value="suggestion">Suggestion</option>
                                    <option value="partnership">Partnership</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="message">Message *</label>
                                <textarea id="message" name="message" required rows="6" placeholder="Please describe your inquiry in detail..."></textarea>
                                <span class="error-message" id="messageError"></span>
                                <span class="character-count"><span id="charCount">0</span>/1000</span>
                            </div>

                            <div class="form-group checkbox-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" id="newsletter" name="newsletter">
                                    <span class="checkbox-custom"></span>
                                    <span class="checkbox-text">Subscribe to our newsletter for updates and special offers</span>
                                </label>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary btn-large" id="sendBtn">
                                    <i class="fas fa-paper-plane"></i>
                                    Send Message
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Contact Information -->
                <div class="contact-info-section">
                    <div class="contact-info-card">
                        <h2>Get in Touch</h2>
                        <p>We're here to help and answer any questions you might have. We look forward to hearing from you!</p>
                        
                        <div class="contact-methods">
                            <div class="contact-method">
                                <div class="method-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="method-info">
                                    <h4>Visit Our Store</h4>
                                    <p>123 Baby Street<br>Care City, BC 12345<br>United States</p>
                                </div>
                            </div>
                            
                            <div class="contact-method">
                                <div class="method-icon">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div class="method-info">
                                    <h4>Call Us</h4>
                                    <p>+1 (555) 123-4567<br>Mon-Fri: 9AM-6PM<br>Sat-Sun: 10AM-4PM</p>
                                </div>
                            </div>
                            
                            <div class="contact-method">
                                <div class="method-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="method-info">
                                    <h4>Email Support</h4>
                                    <p>info@babybliss.com<br>support@babybliss.com<br>Response within 24 hours</p>
                                </div>
                            </div>
                            
                            <div class="contact-method">
                                <div class="method-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="method-info">
                                    <h4>Business Hours</h4>
                                    <p>Monday - Friday: 9:00 AM - 6:00 PM<br>Saturday: 10:00 AM - 4:00 PM<br>Sunday: Closed</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- FAQ Section -->
                    <div class="faq-section">
                        <h3>Frequently Asked Questions</h3>
                        
                        <div class="faq-item">
                            <div class="faq-question">
                                <span>What is your return policy?</span>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                <p>We offer a 30-day return policy for all unused items in their original packaging. Items must be returned within 30 days of purchase for a full refund.</p>
                            </div>
                        </div>
                        
                        <div class="faq-item">
                            <div class="faq-question">
                                <span>How long does shipping take?</span>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                <p>Standard shipping takes 3-5 business days. Express shipping (1-2 days) is available for an additional fee. Free shipping on orders over $50.</p>
                            </div>
                        </div>
                        
                        <div class="faq-item">
                            <div class="faq-question">
                                <span>Are your products safe for babies?</span>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                <p>Yes, all our products meet or exceed safety standards. We only source from certified manufacturers and conduct regular quality checks.</p>
                            </div>
                        </div>
                        
                        <div class="faq-item">
                            <div class="faq-question">
                                <span>Do you offer international shipping?</span>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                <p>Currently, we ship within the United States. International shipping options are coming soon. Please check back for updates.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Success Message Modal -->
    <div id="successModal" class="modal">
        <div class="modal-content">
            <div class="success-header">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h2>Message Sent Successfully!</h2>
                <p>Thank you for contacting us. We've received your message and will get back to you soon.</p>
            </div>
            
            <div class="success-details">
                <div class="detail-row">
                    <span>Reference ID:</span>
                    <span id="referenceId">#MSG<?php echo date('Ymd') . rand(100, 999); ?></span>
                </div>
                <div class="detail-row">
                    <span>Submitted:</span>
                    <span><?php echo date('M d, Y \a\t g:i A'); ?></span>
                </div>
                <div class="detail-row">
                    <span>Expected Response:</span>
                    <span>Within 24 hours</span>
                </div>
            </div>
            
            <div class="success-message">
                <div class="message-box">
                    <i class="fas fa-info-circle"></i>
                    <div>
                        <strong>What happens next?</strong>
                        <p>Our customer service team will review your message and respond via email. Please check your inbox (and spam folder) for our reply.</p>
                    </div>
                </div>
            </div>
            
            <div class="success-actions">
                <button class="btn btn-primary" onclick="closeSuccessModal()">Continue Browsing</button>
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
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="categories.php">Categories</a></li>
                        <li><a href="contact.php">Contact Us</a></li>
                        <li><a href="#">About Us</a></li>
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
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2025 Baby Bliss. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="js/script.js"></script>
    <script src="js/contact.js"></script>
</body>
</html>
