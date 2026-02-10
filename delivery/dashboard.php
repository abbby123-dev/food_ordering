<?php
include '../config.php';
requireDeliveryBoy();

$user_id = $_SESSION['user_id'];
$user = getUserDetails($user_id);

// Get assigned orders
$stmt = $conn->prepare("
    SELECT o.*, r.restaurant_name FROM orders o
    LEFT JOIN restaurants r ON o.restaurant_id = r.id
    WHERE o.delivery_boy_id = ?
    ORDER BY o.created_at DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders = $stmt->get_result();
$stmt->close();

// Get statics
$stmt = $conn->prepare("
    SELECT COUNT(*) as count FROM orders 
    WHERE delivery_boy_id = ? AND order_status = 'out_for_delivery'
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$active_deliveries = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

$stmt = $conn->prepare("
    SELECT COUNT(*) as count FROM orders 
    WHERE delivery_boy_id = ? AND order_status = 'delivered'
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$completed_deliveries = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Dashboard - FoodHub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
        }

        header {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
        }

        nav {
            display: flex;
            gap: 1.5rem;
        }

        nav a {
            color: white;
            text-decoration: none;
        }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .section-title {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: #333;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        .stat-icon {
            font-size: 2.5rem;
            color: #28a745;
            margin-bottom: 0.5rem;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: bold;
            color: #333;
        }

        .stat-label {
            color: #666;
            font-size: 0.9rem;
            margin-top: 0.5rem;
        }

        .orders-table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f5f5f5;
            padding: 1rem;
            text-align: left;
            font-weight: bold;
        }

        td {
            padding: 1rem;
            border-bottom: 1px solid #eee;
        }

        .status-badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: bold;
        }

        .status-out_for_delivery {
            background: #fff3cd;
            color: #856404;
        }

        .status-delivered {
            background: #d4edda;
            color: #155724;
        }

        .btn {
            padding: 0.6rem 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
            background: #28a745;
            color: white;
            transition: all 0.3s;
        }

        .btn:hover {
            background: #218838;
        }
    </style>
</head>
<body>
    <header>
        <div class="logo"><i class="fas fa-motorcycle"></i> FoodHub Delivery</div>
        <nav>
            <span><?php echo htmlspecialchars($user['name']); ?></span>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </header>

    <div class="container">
        <div style="background: white; padding: 2rem; border-radius: 10px; margin-bottom: 2rem;">
            <h2 style="color: #333;">Welcome, <?php echo htmlspecialchars($user['name']); ?>! 👋</h2>
            <p style="color: #666;">Phone: <?php echo htmlspecialchars($user['phone']); ?></p>
        </div>

        <h2 class="section-title"><i class="fas fa-chart-bar"></i> Your Statistics</h2>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-motorcycle"></i></div>
                <div class="stat-value"><?php echo $active_deliveries; ?></div>
                <div class="stat-label">Active Deliveries</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                <div class="stat-value"><?php echo $completed_deliveries; ?></div>
                <div class="stat-label">Completed</div>
            </div>
        </div>

        <h2 class="section-title"><i class="fas fa-list"></i> Your Orders</h2>

        <?php if ($orders->num_rows > 0): ?>
            <div class="orders-table">
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Restaurant</th>
                            <th>Delivery Address</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($order = $orders->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($order['order_number']); ?></td>
                                <td><?php echo htmlspecialchars($order['restaurant_name'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($order['delivery_address']); ?></td>
                                <td><?php echo formatCurrency($order['final_amount']); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo str_replace(' ', '_', $order['order_status']); ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $order['order_status'])); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($order['order_status'] === 'out_for_delivery'): ?>
                                        <a href="update_order.php?id=<?php echo $order['id']; ?>&status=delivered" class="btn">Mark Delivered</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 2rem; background: white; border-radius: 10px;">
                <p>No orders assigned to you yet</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
