<?php
include '../config.php';
requireLogin();

if ($_SESSION['user_type'] !== 'customer') {
    header("Location: ../index.php");
    exit();
}

$order_id = $_GET['id'] ?? 0;
$user_id = $_SESSION['user_id'];

// Get order details
$stmt = $conn->prepare("
    SELECT o.*, r.restaurant_name, u.name as delivery_boy_name 
    FROM orders o
    LEFT JOIN restaurants r ON o.restaurant_id = r.id
    LEFT JOIN users u ON o.delivery_boy_id = u.id
    WHERE o.id = ? AND o.customer_id = ?
");
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$order) {
    header("Location: my_orders.php");
    exit();
}

// Get order items
$stmt = $conn->prepare("
    SELECT oi.*, f.name 
    FROM order_items oi
    LEFT JOIN food_items f ON oi.food_item_id = f.id
    WHERE oi.order_id = ?
");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order_items = $stmt->get_result();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Order - FoodHub</title>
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
        }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .page-title {
            font-size: 2rem;
            margin-bottom: 2rem;
            color: #333;
        }

        .order-header {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .order-number {
            font-size: 1.5rem;
            color: #667eea;
            margin-bottom: 1rem;
        }

        .status-badge {
            display: inline-block;
            padding: 0.8rem 1.5rem;
            border-radius: 25px;
            font-weight: bold;
            margin-bottom: 1rem;
        }

        .status-delivered {
            background: #d4edda;
            color: #155724;
        }

        .status-out_for_delivery {
            background: #fff3cd;
            color: #856404;
        }

        .status-preparing,
        .status-ready {
            background: #e2e3e5;
            color: #383d41;
        }

        .status-pending,
        .status-accepted {
            background: #d1ecf1;
            color: #0c5460;
        }

        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }

        .order-info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
            margin-top: 1.5rem;
        }

        .info-item {
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 5px;
        }

        .info-label {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .info-value {
            font-weight: bold;
            color: #333;
            font-size: 1.1rem;
        }

        .tracking-timeline {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .timeline-title {
            font-size: 1.3rem;
            margin-bottom: 1.5rem;
            color: #333;
        }

        .timeline-item {
            padding: 1rem;
            border-left: 4px solid #ddd;
            margin-bottom: 1rem;
            position: relative;
            padding-left: 2rem;
        }

        .timeline-item.completed {
            border-left-color: #28a745;
        }

        .timeline-item.active {
            border-left-color: #667eea;
        }

        .timeline-item.pending {
            border-left-color: #ddd;
        }

        .timeline-icon {
            position: absolute;
            left: -14px;
            width: 24px;
            height: 24px;
            background: white;
            border: 2px solid #ddd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .timeline-item.completed .timeline-icon {
            background: #28a745;
            border-color: #28a745;
            color: white;
        }

        .timeline-item.active .timeline-icon {
            background: #667eea;
            border-color: #667eea;
            color: white;
        }

        .timeline-status {
            font-weight: bold;
            color: #333;
        }

        .timeline-time {
            color: #999;
            font-size: 0.9rem;
        }

        .order-items {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .items-title {
            font-size: 1.3rem;
            margin-bottom: 1.5rem;
            color: #333;
        }

        .item-row {
            display: flex;
            justify-content: space-between;
            padding: 1rem;
            border-bottom: 1px solid #eee;
        }

        .item-details {
            flex: 1;
        }

        .item-name {
            font-weight: bold;
            color: #333;
        }

        .item-quantity {
            color: #666;
            font-size: 0.9rem;
        }

        .item-price {
            font-weight: bold;
            color: #667eea;
        }

        .order-summary {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 0.8rem 0;
            border-bottom: 1px solid #eee;
        }

        .summary-total {
            border-bottom: 2px solid #333;
            font-weight: bold;
            font-size: 1.2rem;
        }

        @media (max-width: 768px) {
            .order-info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="logo"><i class="fas fa-utensils"></i> FoodHub</div>
        <nav style="display: flex; gap: 1.5rem;">
            <a href="my_orders.php" style="color: white; text-decoration: none;"><i class="fas fa-arrow-left"></i> Back</a>
            <a href="dashboard.php" style="color: white; text-decoration: none;"><i class="fas fa-home"></i> Dashboard</a>
            <a href="../logout.php" style="color: white; text-decoration: none;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </header>

    <div class="container">
        <h1 class="page-title"><i class="fas fa-location-dot"></i> Track Your Order</h1>

        <div class="order-header">
            <div class="order-number">Order #<?php echo htmlspecialchars($order['order_number']); ?></div>
            <span class="status-badge status-<?php echo str_replace(' ', '_', $order['order_status']); ?>">
                <?php echo ucfirst(str_replace('_', ' ', $order['order_status'])); ?>
            </span>

            <div class="order-info-grid">
                <div class="info-item">
                    <div class="info-label"><i class="fas fa-utensils"></i> Restaurant</div>
                    <div class="info-value"><?php echo htmlspecialchars($order['restaurant_name'] ?? 'N/A'); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label"><i class="fas fa-calendar"></i> Order Date</div>
                    <div class="info-value"><?php echo date('d M Y, H:i', strtotime($order['created_at'])); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label"><i class="fas fa-map-location-dot"></i> Delivery Address</div>
                    <div class="info-value"><?php echo htmlspecialchars($order['delivery_address']); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label"><i class="fas fa-motorcycle"></i> Delivery Boy</div>
                    <div class="info-value"><?php echo htmlspecialchars($order['delivery_boy_name'] ?? 'Not Assigned'); ?></div>
                </div>
            </div>
        </div>

        <div class="tracking-timeline">
            <div class="timeline-title"><i class="fas fa-clock"></i> Order Timeline</div>
            
            <div class="timeline-item <?php echo in_array($order['order_status'], ['pending', 'accepted', 'preparing', 'ready', 'out_for_delivery', 'delivered']) ? 'completed' : 'pending'; ?>">
                <div class="timeline-icon"><i class="fas fa-clipboard-list"></i></div>
                <div class="timeline-status">Order Placed</div>
                <div class="timeline-time"><?php echo date('H:i', strtotime($order['created_at'])); ?></div>
            </div>

            <div class="timeline-item <?php echo in_array($order['order_status'], ['accepted', 'preparing', 'ready', 'out_for_delivery', 'delivered']) ? 'completed' : ($order['order_status'] === 'accepted' ? 'active' : 'pending'); ?>">
                <div class="timeline-icon"><i class="fas fa-check"></i></div>
                <div class="timeline-status">Order Accepted</div>
                <div class="timeline-time">Restaurant is preparing your order</div>
            </div>

            <div class="timeline-item <?php echo in_array($order['order_status'], ['preparing', 'ready', 'out_for_delivery', 'delivered']) ? 'completed' : ($order['order_status'] === 'preparing' ? 'active' : 'pending'); ?>">
                <div class="timeline-icon"><i class="fas fa-fire"></i></div>
                <div class="timeline-status">Preparing</div>
                <div class="timeline-time">Your food is being prepared</div>
            </div>

            <div class="timeline-item <?php echo in_array($order['order_status'], ['ready', 'out_for_delivery', 'delivered']) ? 'completed' : ($order['order_status'] === 'ready' ? 'active' : 'pending'); ?>">
                <div class="timeline-icon"><i class="fas fa-box"></i></div>
                <div class="timeline-status">Ready</div>
                <div class="timeline-time">Your food is ready for pickup</div>
            </div>

            <div class="timeline-item <?php echo in_array($order['order_status'], ['out_for_delivery', 'delivered']) ? 'completed' : ($order['order_status'] === 'out_for_delivery' ? 'active' : 'pending'); ?>">
                <div class="timeline-icon"><i class="fas fa-motorcycle"></i></div>
                <div class="timeline-status">Out for Delivery</div>
                <div class="timeline-time">Your order is on the way</div>
            </div>

            <div class="timeline-item <?php echo $order['order_status'] === 'delivered' ? 'completed' : 'pending'; ?>">
                <div class="timeline-icon"><i class="fas fa-home"></i></div>
                <div class="timeline-status">Delivered</div>
                <div class="timeline-time">Your order has been delivered</div>
            </div>
        </div>

        <div class="order-items">
            <div class="items-title"><i class="fas fa-list"></i> Order Items</div>
            <?php while ($item = $order_items->fetch_assoc()): ?>
                <div class="item-row">
                    <div class="item-details">
                        <div class="item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                        <div class="item-quantity">Quantity: <?php echo $item['quantity']; ?></div>
                    </div>
                    <div class="item-price"><?php echo formatCurrency($item['total_price']); ?></div>
                </div>
            <?php endwhile; ?>
        </div>

        <div class="order-summary">
            <div class="summary-row">
                <span>Subtotal</span>
                <span><?php echo formatCurrency($order['total_amount']); ?></span>
            </div>
            <div class="summary-row">
                <span>Delivery Charge</span>
                <span><?php echo formatCurrency($order['delivery_charge']); ?></span>
            </div>
            <?php if ($order['discount'] > 0): ?>
                <div class="summary-row">
                    <span>Discount</span>
                    <span>-<?php echo formatCurrency($order['discount']); ?></span>
                </div>
            <?php endif; ?>
            <div class="summary-row summary-total">
                <span>Total Amount</span>
                <span><?php echo formatCurrency($order['final_amount']); ?></span>
            </div>
        </div>
    </div>

    <script>
        // Auto-refresh every 10 seconds
        setTimeout(function() {
            location.reload();
        }, 10000);
    </script>
</body>
</html>
