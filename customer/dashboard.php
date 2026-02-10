<?php
include '../config.php';
requireLogin();

if ($_SESSION['user_type'] !== 'customer') {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user = getUserDetails($user_id);

// Get recent orders
$stmt = $conn->prepare("
    SELECT o.*, r.restaurant_name 
    FROM orders o
    LEFT JOIN restaurants r ON o.restaurant_id = r.id
    WHERE o.customer_id = ?
    ORDER BY o.created_at DESC
    LIMIT 5
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$recent_orders = $stmt->get_result();
$stmt->close();

// Get cart summary
$stmt = $conn->prepare("
    SELECT COUNT(*) as count, SUM(c.quantity * f.price) as total
    FROM cart c
    LEFT JOIN food_items f ON c.food_item_id = f.id
    WHERE c.customer_id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$cart_summary = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard - FoodHub</title>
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
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .user-menu {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }

        .user-menu a {
            color: white;
            text-decoration: none;
            transition: opacity 0.3s;
        }

        .user-menu a:hover {
            opacity: 0.8;
        }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .dashboard-header {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .welcome {
            font-size: 1.5rem;
            color: #333;
            margin-bottom: 1rem;
        }

        .info-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .info-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        .info-card a {
            display: block;
            text-decoration: none;
            color: #333;
            transition: transform 0.3s;
        }

        .info-card a:hover {
            transform: translateY(-5px);
        }

        .card-icon {
            font-size: 2.5rem;
            color: #667eea;
            margin-bottom: 0.5rem;
        }

        .card-title {
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .card-value {
            font-size: 2rem;
            font-weight: bold;
            color: #667eea;
        }

        .card-subtitle {
            color: #666;
            font-size: 0.9rem;
        }

        .section-title {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: #333;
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
            color: #333;
        }

        td {
            padding: 1rem;
            border-bottom: 1px solid #e9ecef;
        }

        tr:hover {
            background: #f9f9f9;
        }

        .status-badge {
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

        .status-out_for_delivery {
            background: #fff3cd;
            color: #856404;
        }

        .status-delivered {
            background: #d4edda;
            color: #155724;
        }

        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }

        .empty-message {
            text-align: center;
            padding: 2rem;
            color: #666;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn {
            padding: 0.6rem 1.2rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
            font-weight: bold;
        }

        .btn-primary {
            background: #667eea;
            color: white;
        }

        .btn-primary:hover {
            background: #5568d3;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        @media (max-width: 768px) {
            .info-cards {
                grid-template-columns: 1fr;
            }

            table {
                font-size: 0.9rem;
            }

            td, th {
                padding: 0.7rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <i class="fas fa-utensils"></i> FoodHub
        </div>
        <nav class="user-menu">
            <a href="browse_restaurants.php"><i class="fas fa-search"></i> Order Food</a>
            <a href="my_orders.php"><i class="fas fa-history"></i> Orders</a>
            <a href="../index.php"><i class="fas fa-home"></i> Home</a>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </header>

    <div class="container">
        <div class="dashboard-header">
            <div class="welcome">Welcome, <?php echo htmlspecialchars($user['name']); ?>! 👋</div>
            <p>Your customer ID: <strong><?php echo $user['id']; ?></strong> | Email: <strong><?php echo htmlspecialchars($user['email']); ?></strong></p>
        </div>

        <div class="info-cards">
            <div class="info-card">
                <a href="browse_restaurants.php">
                    <div class="card-icon"><i class="fas fa-shopping-cart"></i></div>
                    <div class="card-title">Order Now</div>
                    <div class="card-subtitle">Browse restaurants</div>
                </a>
            </div>
            <div class="info-card">
                <a href="my_orders.php">
                    <div class="card-icon"><i class="fas fa-package"></i></div>
                    <div class="card-title">My Orders</div>
                    <div class="card-value"><?php echo $recent_orders->num_rows; ?></div>
                    <div class="card-subtitle">View all orders</div>
                </a>
            </div>
            <div class="info-card">
                <a href="browse_restaurants.php">
                    <div class="card-icon"><i class="fas fa-shopping-bag"></i></div>
                    <div class="card-title">Cart</div>
                    <div class="card-value"><?php echo $cart_summary['count'] ?? 0; ?> items</div>
                    <div class="card-subtitle">View items</div>
                </a>
            </div>
            <div class="info-card">
                <a href="#">
                    <div class="card-icon"><i class="fas fa-user-circle"></i></div>
                    <div class="card-title">Profile</div>
                    <div class="card-subtitle">Edit details</div>
                </a>
            </div>
        </div>

        <h2 class="section-title">Recent Orders</h2>

        <?php if ($recent_orders->num_rows > 0): ?>
            <div class="orders-table">
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Restaurant</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($order = $recent_orders->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($order['order_number']); ?></td>
                                <td><?php echo htmlspecialchars($order['restaurant_name'] ?? 'N/A'); ?></td>
                                <td><?php echo formatCurrency($order['final_amount']); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo str_replace(' ', '_', $order['order_status']); ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $order['order_status'])); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d M Y, H:i', strtotime($order['created_at'])); ?></td>
                                <td>
                                    <a href="track_order.php?id=<?php echo $order['id']; ?>" class="btn btn-secondary" style="font-size: 0.85rem;">Track</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-message">
                <i class="fas fa-inbox" style="font-size: 3rem; color: #ddd; margin-bottom: 1rem;"></i>
                <p>No orders yet. <a href="browse_restaurants.php">Start ordering now!</a></p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
