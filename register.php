<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Baby Bliss</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/auth.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-form-wrapper">
            <!-- Logo -->
            <div class="auth-logo">
                <i class="fas fa-baby"></i>
                <span>Baby Bliss</span>
            </div>

            <!-- Register Form -->
            <div class="auth-form">
                <h2>Create Account</h2>
                <p class="auth-subtitle">Join our community today</p>

                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-error">
                        <?php
                        switch ($_GET['error']) {
                            case 'username_exists':
                                echo 'Username already exists. Please choose a different one.';
                                break;
                            case 'email_exists':
                                echo 'Email already exists. Please use a different email or login.';
                                break;
                            case 'password_mismatch':
                                echo 'Passwords do not match.';
                                break;
                            case 'invalid_email':
                                echo 'Please enter a valid email address.';
                                break;
                            case 'registration_failed':
                                echo 'Registration failed. Please try again.';
                                break;
                            default:
                                echo 'An error occurred. Please try again.';
                        }
                        ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="process-register.php" class="register-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="first_name">First Name</label>
                            <input type="text" id="first_name" name="first_name" required value="<?php echo isset($_GET['first_name']) ? htmlspecialchars($_GET['first_name']) : ''; ?>">
                            <i class="fas fa-user form-icon"></i>
                        </div>
                        <div class="form-group">
                            <label for="last_name">Last Name</label>
                            <input type="text" id="last_name" name="last_name" required value="<?php echo isset($_GET['last_name']) ? htmlspecialchars($_GET['last_name']) : ''; ?>">
                            <i class="fas fa-user form-icon"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" required value="<?php echo isset($_GET['username']) ? htmlspecialchars($_GET['username']) : ''; ?>">
                        <i class="fas fa-at form-icon"></i>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required value="<?php echo isset($_GET['email']) ? htmlspecialchars($_GET['email']) : ''; ?>">
                        <i class="fas fa-envelope form-icon"></i>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number (Optional)</label>
                        <input type="tel" id="phone" name="phone" value="<?php echo isset($_GET['phone']) ? htmlspecialchars($_GET['phone']) : ''; ?>">
                        <i class="fas fa-phone form-icon"></i>
                    </div>

                    <div class="form-group">
                        <label for="role">I want to:</label>
                        <select id="role" name="role" required>
                            <option value="">Select your role</option>
                            <option value="client" <?php echo (isset($_GET['role']) && $_GET['role'] === 'client') ? 'selected' : ''; ?>>Shop for baby products (Client)</option>
                            <option value="seller" <?php echo (isset($_GET['role']) && $_GET['role'] === 'seller') ? 'selected' : ''; ?>>Sell baby products (Seller)</option>
                        </select>
                        <i class="fas fa-user-tag form-icon"></i>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" required minlength="6">
                            <i class="fas fa-lock form-icon"></i>
                        </div>
                        <div class="form-group">
                            <label for="confirm_password">Confirm Password</label>
                            <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
                            <i class="fas fa-lock form-icon"></i>
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="checkbox-label">
                            <input type="checkbox" name="agree_terms" required>
                            <span class="checkmark"></span>
                            I agree to the <a href="#" target="_blank">Terms of Service</a> and <a href="#" target="_blank">Privacy Policy</a>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary btn-full">
                        <i class="fas fa-user-plus"></i>
                        Create Account
                    </button>
                </form>

                <div class="auth-divider">
                    <span>or</span>
                </div>

                <div class="auth-links">
                    <p>Already have an account? <a href="login.php">Sign in here</a></p>
                    <p><a href="index.php">← Back to Home</a></p>
                </div>
            </div>
        </div>

        <div class="auth-image">
            <div class="auth-image-content">
                <h3>Welcome to Baby Bliss</h3>
                <p>Join thousands of happy parents and trusted sellers in our growing community.</p>
                <div class="features-list">
                    <div class="feature-item">
                        <i class="fas fa-shield-alt"></i>
                        <span>Safe & Secure</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-users"></i>
                        <span>Trusted Community</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-star"></i>
                        <span>Quality Products</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Password validation
        document.getElementById('confirm_password').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmPassword = this.value;
            
            if (password && confirmPassword && password !== confirmPassword) {
                this.setCustomValidity('Passwords do not match');
            } else {
                this.setCustomValidity('');
            }
        });
    </script>
</body>
</html>
