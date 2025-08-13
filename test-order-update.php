<?php
session_start();
// Simulate seller login for testing
$_SESSION['user_id'] = 2; // Seller ID
$_SESSION['role'] = 'seller';
$_SESSION['logged_in'] = true;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Order Update</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .test-container { max-width: 600px; margin: 0 auto; }
        button { padding: 10px 20px; margin: 10px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .result { margin-top: 20px; padding: 10px; border-radius: 5px; }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <div class="test-container">
        <h1>Test Order Status Update</h1>
        <p>This page tests the order status update functionality.</p>
        
        <button onclick="testUpdateStatus(1, 'pending')">Test Update Order #1 to Processing</button>
        <button onclick="testUpdateStatus(2, 'pending')">Test Update Order #2 to Shipped</button>
        <button onclick="testUpdateStatus(3, 'pending')">Test Update Order #3 to Delivered</button>
        
        <div id="result"></div>
    </div>

    <script>
        function testUpdateStatus(orderId, currentStatus) {
            const resultDiv = document.getElementById('result');
            resultDiv.innerHTML = '<p>Testing order update...</p>';
            
            // Test different statuses for different orders
            let newStatus;
            if (orderId === 1) newStatus = 'processing';
            else if (orderId === 2) newStatus = 'shipped';
            else if (orderId === 3) newStatus = 'delivered';
            
            fetch('update-order-status.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    order_id: orderId,
                    status: newStatus
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    resultDiv.innerHTML = `
                        <div class="result success">
                            <h3>Success!</h3>
                            <p>Order #${data.order_id} updated from "${data.old_status}" to "${data.new_status}"</p>
                        </div>
                    `;
                } else {
                    resultDiv.innerHTML = `
                        <div class="result error">
                            <h3>Error</h3>
                            <p>${data.message}</p>
                        </div>
                    `;
                }
            })
            .catch(error => {
                resultDiv.innerHTML = `
                    <div class="result error">
                        <h3>Network Error</h3>
                        <p>${error.message}</p>
                    </div>
                `;
            });
        }
    </script>
</body>
</html>
