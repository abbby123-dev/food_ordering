<?php
include '../config.php';
requireRestaurant();

$user_id = $_SESSION['user_id'];
$user = getUserDetails($user_id);

// Get restaurant details
$stmt = $conn->prepare("SELECT * FROM restaurants WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$restaurant = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$restaurant) {
    header("Location: manage_restaurant.php");
    exit();
}

$restaurant_id = $restaurant['id'];

// Get pending orders
$stmt = $conn->prepare("
    SELECT COUNT(*) as count FROM orders 
    WHERE restaurant_id = ? AND order_status = 'pending'
");
$stmt->bind_param("i", $restaurant_id);
$stmt->execute();
$pending_orders = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

// Get today's orders
$stmt = $conn->prepare("
    SELECT COUNT(*) as count FROM orders 
    WHERE restaurant_id = ? AND DATE(created_at) = CURDATE()
");
$stmt->bind_param("i", $restaurant_id);
$stmt->execute();
$today_orders = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

// Get total revenue
$stmt = $conn->prepare("
    SELECT SUM(final_amount) as revenue FROM orders 
    WHERE restaurant_id = ? AND order_status = 'delivered'
");
$stmt->bind_param("i", $restaurant_id);
$stmt->execute();
$revenue = $stmt->get_result()->fetch_assoc()['revenue'] ?? 0;
$stmt->close();

// Get orders
$stmt = $conn->prepare("
    SELECT * FROM orders 
    WHERE restaurant_id = ? 
    ORDER BY created_at DESC 
    LIMIT 10
");
$stmt->bind_param("i", $restaurant_id);
$stmt->execute();
$orders = $stmt->get_result();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Dashboard - FoodHub</title>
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav {
            display: flex;
            gap: 1.5rem;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: 500;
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
            color: #667eea;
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

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-accepted {
            background: #d1ecf1;
            color: #0c5460;
        }

        .status-preparing {
            background: #e2e3e5;
            color: #383d41;
        }

        .status-ready {
            background: #cce5ff;
            color: #004085;
        }

        .btn {
            padding: 0.6rem 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s;
        }

        .btn-update {
            background: #667eea;
            color: white;
        }

        .btn-update:hover {
            background: #5568d3;
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            table {
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="logo"><i class="fas fa-utensils"></i> FoodHub Restaurant</div>
        <nav>
            <a href="manage_restaurant.php"><i class="fas fa-cog"></i> Settings</a>
            <a href="manage_menu.php"><i class="fas fa-book"></i> Menu</a>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </header>

    <div class="container">
        <div style="background: white; padding: 2rem; border-radius: 10px; margin-bottom: 2rem;">
            <h2 style="color: #333; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($restaurant['restaurant_name']); ?></h2>
            <p style="color: #666;"><?php echo htmlspecialchars($restaurant['description']); ?></p>
        </div>

        <h2 class="section-title"><i class="fas fa-chart-bar"></i> Statistics</h2>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-attention-seeking"></i></div>
                <div class="stat-value"><?php echo $pending_orders; ?></div>
                <div class="stat-label">Pending Orders</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-calendar"></i></div>
                <div class="stat-value"><?php echo $today_orders; ?></div>
                <div class="stat-label">Today's Orders</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-money-bill"></i></div>
                <div class="stat-value"><?php echo formatCurrency($revenue); ?></div>
                <div class="stat-label">Total Revenue</div>
            </div>
        </div>

        <h2 class="section-title"><i class="fas fa-list"></i> Recent Orders</h2>

        <?php if ($orders->num_rows > 0): ?>
            <div class="orders-table">
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($order = $orders->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($order['order_number']); ?></td>
                                <td><?php echo htmlspecialchars($order['id']); ?></td>
                                <td><?php echo formatCurrency($order['final_amount']); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo str_replace(' ', '_', $order['order_status']); ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $order['order_status'])); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d M Y, H:i', strtotime($order['created_at'])); ?></td>
                                <td>
                                    <a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn btn-update">View</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 2rem; background: white; border-radius: 10px;">
                <p>No orders yet</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
