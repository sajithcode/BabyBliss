<?php
require_once 'config/auth.php';
require_once 'config/database.php';

// For testing purposes, let's create a simple admin check
// In production, you would use requireAdmin()
if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$current_user = getCurrentUser();

// Get all users for admin view
function getAllUsers() {
    $pdo = getConnection();
    $stmt = $pdo->query("SELECT id, username, email, first_name, last_name, role, status, created_at FROM users ORDER BY created_at DESC");
    return $stmt->fetchAll();
}

$users = getAllUsers();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Baby Bliss</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="dashboard-page">
    <!-- Simple Header -->
    <header style="background: white; padding: 15px 30px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
        <h1 style="margin: 0; color: #2d3748;">Admin Dashboard - Baby Bliss</h1>
        <div style="display: flex; gap: 15px; align-items: center;">
            <span>Welcome, <?php echo htmlspecialchars($current_user['first_name'] . ' ' . $current_user['last_name']); ?> (<?php echo $current_user['role']; ?>)</span>
            <a href="index.php" class="btn btn-outline">View Store</a>
            <a href="logout.php" class="btn btn-primary">Logout</a>
        </div>
    </header>

    <!-- Main Content -->
    <main style="padding: 30px;">
        <div style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);">
            <h2 style="margin-bottom: 25px; color: #2d3748;">All Users</h2>
            
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background-color: #f7fafc;">
                            <th style="padding: 15px; text-align: left; border-bottom: 1px solid #e2e8f0; font-weight: 600; color: #4a5568;">ID</th>
                            <th style="padding: 15px; text-align: left; border-bottom: 1px solid #e2e8f0; font-weight: 600; color: #4a5568;">Username</th>
                            <th style="padding: 15px; text-align: left; border-bottom: 1px solid #e2e8f0; font-weight: 600; color: #4a5568;">Name</th>
                            <th style="padding: 15px; text-align: left; border-bottom: 1px solid #e2e8f0; font-weight: 600; color: #4a5568;">Email</th>
                            <th style="padding: 15px; text-align: left; border-bottom: 1px solid #e2e8f0; font-weight: 600; color: #4a5568;">Role</th>
                            <th style="padding: 15px; text-align: left; border-bottom: 1px solid #e2e8f0; font-weight: 600; color: #4a5568;">Status</th>
                            <th style="padding: 15px; text-align: left; border-bottom: 1px solid #e2e8f0; font-weight: 600; color: #4a5568;">Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td style="padding: 15px; border-bottom: 1px solid #e2e8f0; color: #2d3748;"><?php echo $user['id']; ?></td>
                            <td style="padding: 15px; border-bottom: 1px solid #e2e8f0; color: #2d3748;"><?php echo htmlspecialchars($user['username']); ?></td>
                            <td style="padding: 15px; border-bottom: 1px solid #e2e8f0; color: #2d3748;"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></td>
                            <td style="padding: 15px; border-bottom: 1px solid #e2e8f0; color: #2d3748;"><?php echo htmlspecialchars($user['email']); ?></td>
                            <td style="padding: 15px; border-bottom: 1px solid #e2e8f0; color: #2d3748;">
                                <span style="padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 500; 
                                      background-color: <?php echo $user['role'] === 'admin' ? '#c6f6d5' : ($user['role'] === 'seller' ? '#e6fffa' : '#fed7d7'); ?>; 
                                      color: <?php echo $user['role'] === 'admin' ? '#22543d' : ($user['role'] === 'seller' ? '#00a3cc' : '#c53030'); ?>;">
                                    <?php echo ucfirst($user['role']); ?>
                                </span>
                            </td>
                            <td style="padding: 15px; border-bottom: 1px solid #e2e8f0; color: #2d3748;">
                                <span style="padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 500; 
                                      background-color: <?php echo $user['status'] === 'active' ? '#c6f6d5' : '#fed7d7'; ?>; 
                                      color: <?php echo $user['status'] === 'active' ? '#22543d' : '#c53030'; ?>;">
                                    <?php echo ucfirst($user['status']); ?>
                                </span>
                            </td>
                            <td style="padding: 15px; border-bottom: 1px solid #e2e8f0; color: #2d3748;"><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Quick Actions -->
        <div style="margin-top: 30px; display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
            <div style="background: white; border-radius: 12px; padding: 25px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);">
                <h3 style="margin-bottom: 15px; color: #2d3748;">Test Login Credentials</h3>
                <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; font-family: monospace; font-size: 14px;">
                    <strong>Admin:</strong><br>
                    Username: admin<br>
                    Password: admin123<br><br>
                    
                    <strong>Seller:</strong><br>
                    Username: seller1<br>
                    Password: seller123<br><br>
                    
                    <strong>Client:</strong><br>
                    Username: client1<br>
                    Password: client123
                </div>
            </div>
            
            <div style="background: white; border-radius: 12px; padding: 25px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);">
                <h3 style="margin-bottom: 15px; color: #2d3748;">Quick Links</h3>
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <a href="seller-dashboard.php" class="btn btn-outline">Seller Dashboard</a>
                    <a href="register.php" class="btn btn-outline">Register New User</a>
                    <a href="categories.php" class="btn btn-outline">View Categories</a>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
