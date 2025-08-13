<?php
// Database Setup Script for Baby Bliss
// This script will create the database and import sample data

// Database configuration
$host = 'localhost';
$username = 'root';
$password = ''; // Default XAMPP password is empty
$database = 'baby_bliss';

// Function to execute SQL file
function executeSQL($host, $username, $password, $database, $sql_file) {
    try {
        // Connect to MySQL server (without database)
        $pdo = new PDO("mysql:host=$host", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Read SQL file
        $sql = file_get_contents($sql_file);
        
        // Split SQL into individual statements
        $statements = explode(';', $sql);
        
        foreach ($statements as $statement) {
            $statement = trim($statement);
            if (!empty($statement)) {
                $pdo->exec($statement);
            }
        }
        
        return true;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        return false;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['setup_database'])) {
        $sql_file = 'database/baby_bliss_database.sql';
        
        if (file_exists($sql_file)) {
            if (executeSQL($host, $username, $password, $database, $sql_file)) {
                $success_message = "Database created successfully! You can now browse the website.";
            } else {
                $error_message = "Failed to create database. Please check your MySQL connection.";
            }
        } else {
            $error_message = "SQL file not found: $sql_file";
        }
    }
}

// Test database connection
function testConnection() {
    global $host, $username, $password, $database;
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$database", $username, $password);
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

$database_exists = testConnection();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baby Bliss - Database Setup</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .setup-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .setup-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .setup-header .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
            font-size: 2rem;
            color: #FF6B6B;
        }
        .status-card {
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .status-success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        .status-error {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
        .status-warning {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
        }
        .setup-form {
            text-align: center;
        }
        .setup-button {
            background: #FF6B6B;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 5px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: background 0.3s;
        }
        .setup-button:hover {
            background: #e55555;
        }
        .setup-button:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
        .instructions {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .instructions h3 {
            margin-top: 0;
            color: #333;
        }
        .instructions ol {
            text-align: left;
        }
        .nav-links {
            text-align: center;
            margin-top: 30px;
        }
        .nav-links a {
            color: #FF6B6B;
            text-decoration: none;
            margin: 0 15px;
            font-weight: 500;
        }
        .nav-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="setup-container">
        <div class="setup-header">
            <div class="logo">
                <i class="fas fa-baby"></i>
                <span>Baby Bliss</span>
            </div>
            <h1>Database Setup</h1>
            <p>Set up your Baby Bliss database with sample products</p>
        </div>

        <?php if (isset($success_message)): ?>
        <div class="status-card status-success">
            <i class="fas fa-check-circle"></i>
            <strong>Success!</strong> <?php echo $success_message; ?>
        </div>
        <?php endif; ?>

        <?php if (isset($error_message)): ?>
        <div class="status-card status-error">
            <i class="fas fa-exclamation-circle"></i>
            <strong>Error!</strong> <?php echo $error_message; ?>
        </div>
        <?php endif; ?>

        <?php if ($database_exists): ?>
        <div class="status-card status-success">
            <i class="fas fa-database"></i>
            <strong>Database Status:</strong> Connected and ready! The database is already set up.
        </div>
        <?php else: ?>
        <div class="status-card status-warning">
            <i class="fas fa-database"></i>
            <strong>Database Status:</strong> Not found or not connected. Please run the setup below.
        </div>
        <?php endif; ?>

        <div class="instructions">
            <h3><i class="fas fa-info-circle"></i> Setup Instructions</h3>
            <ol>
                <li><strong>Start XAMPP:</strong> Make sure Apache and MySQL are running in XAMPP Control Panel</li>
                <li><strong>Default Settings:</strong> This setup uses default XAMPP settings (host: localhost, user: root, password: empty)</li>
                <li><strong>Run Setup:</strong> Click the button below to create the database and import sample data</li>
                <li><strong>Browse Website:</strong> After setup is complete, you can browse the website with real products</li>
            </ol>
        </div>

        <?php if (!$database_exists): ?>
        <form method="POST" class="setup-form">
            <button type="submit" name="setup_database" class="setup-button">
                <i class="fas fa-cogs"></i>
                Create Database & Import Sample Data
            </button>
        </form>
        <?php else: ?>
        <div class="setup-form">
            <button type="button" class="setup-button" disabled>
                <i class="fas fa-check"></i>
                Database Already Set Up
            </button>
        </div>
        <?php endif; ?>

        <div class="nav-links">
            <a href="index.php">
                <i class="fas fa-home"></i>
                Go to Homepage
            </a>
            <a href="categories.php">
                <i class="fas fa-th-large"></i>
                Browse Products
            </a>
            <a href="product-details.php?id=1">
                <i class="fas fa-eye"></i>
                View Sample Product
            </a>
        </div>

        <div style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #eee; color: #666; text-align: center;">
            <h4>What gets created:</h4>
            <ul style="text-align: left; display: inline-block;">
                <li><strong>Categories:</strong> Clothing, Food, Toys, Sanitation</li>
                <li><strong>Products:</strong> 8+ sample products with descriptions, prices, images</li>
                <li><strong>Product Variants:</strong> Sizes, colors for applicable products</li>
                <li><strong>Sample Orders:</strong> Example customer orders for testing</li>
            </ul>
        </div>
    </div>
</body>
</html>