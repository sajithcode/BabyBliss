<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Baby Bliss</title>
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

            <!-- Login Form -->
            <div class="auth-form">
                <h2>Welcome Back!</h2>
                <p class="auth-subtitle">Sign in to your account</p>

                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-error">
                        <?php
                        switch ($_GET['error']) {
                            case 'invalid_credentials':
                                echo 'Invalid username/email or password.';
                                break;
                            case 'account_inactive':
                                echo 'Your account is inactive. Please contact support.';
                                break;
                            case 'access_denied':
                                echo 'Access denied. You do not have permission to access that page.';
                                break;
                            default:
                                echo 'An error occurred. Please try again.';
                        }
                        ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success">
                        <?php
                        switch ($_GET['success']) {
                            case 'registered':
                                echo 'Registration successful! Please login with your credentials.';
                                break;
                            case 'logout':
                                echo 'You have been successfully logged out.';
                                break;
                            default:
                                echo 'Success!';
                        }
                        ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="process-login.php" class="login-form">
                    <div class="form-group">
                        <label for="login">Username or Email</label>
                        <input type="text" id="login" name="login" required>
                        <i class="fas fa-user form-icon"></i>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                        <i class="fas fa-lock form-icon"></i>
                    </div>

                    <div class="form-options">
                        <label class="checkbox-label">
                            <input type="checkbox" name="remember_me">
                            <span class="checkmark"></span>
                            Remember me
                        </label>
                        <a href="forgot-password.php" class="forgot-link">Forgot Password?</a>
                    </div>

                    <button type="submit" class="btn btn-primary btn-full">
                        <i class="fas fa-sign-in-alt"></i>
                        Sign In
                    </button>
                </form>

                <div class="auth-divider">
                    <span>or</span>
                </div>

                <div class="auth-links">
                    <p>Don't have an account? <a href="register.php">Sign up here</a></p>
                    <p><a href="index.php">← Back to Home</a></p>
                </div>
            </div>
        </div>

        <div class="auth-image">
            <div class="auth-image-content">
                <h3>Join Baby Bliss Community</h3>
                <p>Discover amazing baby products and connect with caring parents and trusted sellers.</p>
                <div class="features-list">
                    <div class="feature-item">
                        <i class="fas fa-shopping-cart"></i>
                        <span>Easy Shopping Experience</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-store"></i>
                        <span>Become a Seller</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-heart"></i>
                        <span>Quality Baby Products</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
