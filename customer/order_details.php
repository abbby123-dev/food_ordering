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
    SELECT o.*, r.restaurant_name 
    FROM orders o
    LEFT JOIN restaurants r ON o.restaurant_id = r.id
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
    <title>Order Details - FoodHub</title>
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

        .details-wrapper {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
        }

        .details-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .card-title {
            font-size: 1.3rem;
            margin-bottom: 1.5rem;
            color: #333;
        }

        .info-row {
            display: flexjustify-content: space-between;
            padding: 0.8rem 0;
            border-bottom: 1px solid #eee;
        }

        .info-label {
            color: #666;
        }

        .info-value {
            font-weight: bold;
            color: #333;
        }

        .order-items {
            margin-top: 2rem;
        }

        .item-row {
            padding: 1rem;
            background: #f9f9f9;
            border-radius: 5px;
            margin-bottom: 0.5rem;
            display: flex;
            justify-content: space-between;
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

        .summary-card {
            position: sticky;
            top: 2rem;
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
            color: #667eea;
        }

        .status-badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: bold;
            margin-bottom: 1rem;
        }

        .status-delivered {
            background: #d4edda;
            color: #155724;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        @media (max-width: 768px) {
            .details-wrapper {
                grid-template-columns: 1fr;
            }

            .summary-card {
                position: static;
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
        </nav>
    </header>

    <div class="container">
        <h1 class="page-title">Order Details</h1>

        <div class="details-wrapper">
            <div class="details-card">
                <h2 class="card-title">Order Information</h2>
                <span class="status-badge status-<?php echo str_replace(' ', '_', $order['order_status']); ?>">
                    <?php echo ucfirst(str_replace('_', ' ', $order['order_status'])); ?>
                </span>
                
                <div class="info-row">
                    <span class="info-label">Order Number</span>
                    <span class="info-value"><?php echo htmlspecialchars($order['order_number']); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Restaurant</span>
                    <span class="info-value"><?php echo htmlspecialchars($order['restaurant_name']); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Order Date</span>
                    <span class="info-value"><?php echo date('d M Y, H:i', strtotime($order['created_at'])); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Delivery Address</span>
                    <span class="info-value"><?php echo htmlspecialchars($order['delivery_address']); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Payment Method</span>
                    <span class="info-value"><?php echo ucfirst($order['payment_method']); ?></span>
                </div>

                <div class="order-items">
                    <h2 class="card-title">Items Ordered</h2>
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
            </div>

            <div class="details-card summary-card">
                <h2 class="card-title">Price Summary</h2>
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

                <a href="track_order.php?id=<?php echo $order_id; ?>" style="display: inline-block; margin-top: 1.5rem; width: 100%; padding: 1rem; background: #667eea; color: white; text-align: center; border-radius: 5px; text-decoration: none; font-weight: bold;">
                    <i class="fas fa-location-dot"></i> Track This Order
                </a>
            </div>
        </div>
    </div>
</body>
</html>
