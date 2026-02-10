<?php
include '../config.php';
requireAdmin();

// Get statistics
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM users WHERE user_type = 'customer'");
$stmt->execute();
$total_customers = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) as count FROM restaurants");
$stmt->execute();
$total_restaurants = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) as count FROM orders");
$stmt->execute();
$total_orders = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

$stmt = $conn->prepare("SELECT SUM(final_amount) as revenue FROM orders");
$stmt->execute();
$total_revenue = $stmt->get_result()->fetch_assoc()['revenue'] ?? 0;
$stmt->close();

// Get recent orders
$stmt = $conn->prepare("
    SELECT o.*, r.restaurant_name FROM orders o
    LEFT JOIN restaurants r ON o.restaurant_id = r.id
    ORDER BY o.created_at DESC LIMIT 5
");
$stmt->execute();
$recent_orders = $stmt->get_result();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - FoodHub</title>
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
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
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
            gap: 2rem;
        }

        nav a {
            color: white;
            text-decoration: none;
        }

        .container {
            max-width: 1400px;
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
            margin-bottom: 3rem;
        }

        .stat-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
            border-left: 4px solid #667eea;
        }

        .stat-card:nth-child(2) {
            border-left-color: #17a2b8;
        }

        .stat-card:nth-child(3) {
            border-left-color: #ffc107;
        }

        .stat-card:nth-child(4) {
            border-left-color: #28a745;
        }

        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            color: #667eea;
        }

        .stat-card:nth-child(2) .stat-icon {
            color: #17a2b8;
        }

        .stat-card:nth-child(3) .stat-icon {
            color: #ffc107;
        }

        .stat-card:nth-child(4) .stat-icon {
            color: #28a745;
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: bold;
            color: #333;
        }

        .stat-label {
            color: #666;
            margin-top: 0.5rem;
        }

        .table-container {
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
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background: #f9f9f9;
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

        .status-delivered {
            background: #d4edda;
            color: #155724;
        }

        .btn {
            padding: 0.6rem 1.2rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s;
        }

        .btn-primary {
            background: #667eea;
            color: white;
        }

        .btn-primary:hover {
            background: #5568d3;
        }

        .management-links {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .management-link {
            padding: 1.5rem;
            background: white;
            border-radius: 10px;
            text-decoration: none;
            color: #667eea;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: all 0.3s;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .management-link:hover {
            background: #667eea;
            color: white;
        }

        .management-link i {
            font-size: 1.5rem;
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="logo"><i class="fas fa-crown"></i> FoodHub Admin</div>
        <nav>
            <a href="manage_users.php"><i class="fas fa-users"></i> Manage Users</a>
            <a href="manage_restaurants.php"><i class="fas fa-store"></i> Restaurants</a>
            <a href="manage_orders.php"><i class="fas fa-shopping-cart"></i> Orders</a>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </header>

    <div class="container">
        <h1 class="section-title"><i class="fas fa-chart-line"></i> Dashboard Overview</h1>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="stat-value"><?php echo $total_customers; ?></div>
                <div class="stat-label">Total Customers</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-store"></i></div>
                <div class="stat-value"><?php echo $total_restaurants; ?></div>
                <div class="stat-label">Restaurants</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-shopping-cart"></i></div>
                <div class="stat-value"><?php echo $total_orders; ?></div>
                <div class="stat-label">Total Orders</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-money-bill"></i></div>
                <div class="stat-value"><?php echo formatCurrency($total_revenue); ?></div>
                <div class="stat-label">Total Revenue</div>
            </div>
        </div>

        <h2 class="section-title">Management</h2>
        <div class="management-links">
            <a href="manage_users.php" class="management-link">
                <i class="fas fa-users-cog"></i>
                <span>Manage Users</span>
            </a>
            <a href="manage_restaurants.php" class="management-link">
                <i class="fas fa-store"></i>
                <span>Manage Restaurants</span>
            </a>
            <a href="manage_orders.php" class="management-link">
                <i class="fas fa-list-check"></i>
                <span>Manage Orders</span>
            </a>
        </div>

        <h2 class="section-title">Recent Orders</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Restaurant</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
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
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
