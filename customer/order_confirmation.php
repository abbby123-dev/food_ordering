<?php
include '../config.php';
requireLogin();

if ($_SESSION['user_type'] !== 'customer') {
    header("Location: ../index.php");
    exit();
}

$order_id = $_GET['order_id'] ?? 0;
$user_id = $_SESSION['user_id'];

// Get order details
$stmt = $conn->prepare("
    SELECT o.*, r.restaurant_name, r.delivery_time
    FROM orders o
    LEFT JOIN restaurants r ON o.restaurant_id = r.id
    WHERE o.id = ? AND o.customer_id = ?
");
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$order) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - FoodHub</title>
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
            min-height: 100vh;
        }

        header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 2rem;
        }

        .container {
            max-width: 600px;
            margin: 3rem auto;
            padding: 0 2rem;
        }

        .confirmation-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .success-header {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }

        .success-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        .success-title {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .success-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .confirmation-content {
            padding: 2rem;
        }

        .order-number {
            text-align: center;
            padding: 1.5rem;
            background: #f0f0ff;
            border-radius: 5px;
            margin-bottom: 2rem;
        }

        .order-number-label {
            color: #666;
            font-size: 0.9rem;
        }

        .order-number-value {
            font-size: 1.8rem;
            font-weight: bold;
            color: #667eea;
        }

        .info-section {
            margin-bottom: 2rem;
        }

        .section-title {
            font-weight: bold;
            color: #333;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 0.8rem;
            background: #f9f9f9;
            border-radius: 5px;
            margin-bottom: 0.5rem;
        }

        .info-label {
            color: #666;
        }

        .info-value {
            font-weight: bold;
            color: #333;
        }

        .status-message {
            background: #d1ecf1;
            color: #0c5460;
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1.5rem;
            border-left: 4px solid #0c5460;
        }

        .timeline {
            margin-bottom: 2rem;
        }

        .timeline-item {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .timeline-icon {
            width: 40px;
            height: 40px;
            background: #e2e3e5;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: #666;
        }

        .timeline-content {
            flex: 1;
        }

        .timeline-title {
            font-weight: bold;
            color: #333;
        }

        .timeline-desc {
            color: #666;
            font-size: 0.9rem;
        }

        .buttons {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn {
            padding: 1rem;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: all 0.3s;
            font-size: 1rem;
        }

        .btn-primary {
            background: #667eea;
            color: white;
        }

        .btn-primary:hover {
            background: #5568d3;
        }

        .btn-secondary {
            background: #e9ecef;
            color: #333;
        }

        .btn-secondary:hover {
            background: #dee2e6;
        }

        @media (max-width: 768px) {
            .buttons {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="logo"><i class="fas fa-utensils"></i> FoodHub</div>
    </header>

    <div class="container">
        <div class="confirmation-card">
            <div class="success-header">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h1 class="success-title">Order Confirmed!</h1>
                <p class="success-subtitle">Your order has been placed successfully</p>
            </div>

            <div class="confirmation-content">
                <div class="order-number">
                    <div class="order-number-label">Order Number</div>
                    <div class="order-number-value"><?php echo htmlspecialchars($order['order_number']); ?></div>
                </div>

                <div class="status-message">
                    <i class="fas fa-info-circle"></i> Your order has been sent to the restaurant. They will prepare your food and you'll be notified once it's ready.
                </div>

                <div class="info-section">
                    <div class="section-title">
                        <i class="fas fa-utensils"></i> Restaurant Details
                    </div>
                    <div class="info-row">
                        <span class="info-label">Restaurant</span>
                        <span class="info-value"><?php echo htmlspecialchars($order['restaurant_name']); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Estimated Delivery</span>
                        <span class="info-value">~30-45 minutes</span>
                    </div>
                </div>

                <div class="info-section">
                    <div class="section-title">
                        <i class="fas fa-map-location-dot"></i> Delivery Address
                    </div>
                    <div class="info-row">
                        <span class="info-label">Address</span>
                        <span class="info-value"><?php echo htmlspecialchars($order['delivery_address']); ?></span>
                    </div>
                </div>

                <div class="info-section">
                    <div class="section-title">
                        <i class="fas fa-money-check"></i> Payment Details
                    </div>
                    <div class="info-row">
                        <span class="info-label">Amount</span>
                        <span class="info-value"><?php echo formatCurrency($order['final_amount']); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Payment Method</span>
                        <span class="info-value"><?php echo ucfirst($order['payment_method']); ?></span>
                    </div>
                </div>

                <div class="timeline">
                    <div class="section-title">
                        <i class="fas fa-clock"></i> What's Next?
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-icon"><i class="fas fa-clipboard-list"></i></div>
                        <div class="timeline-content">
                            <div class="timeline-title">Restaurant Accepting Order</div>
                            <div class="timeline-desc">The restaurant will review and confirm your order</div>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-icon"><i class="fas fa-fire"></i></div>
                        <div class="timeline-content">
                            <div class="timeline-title">Food Preparation</div>
                            <div class="timeline-desc">Your delicious food is being prepared</div>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-icon"><i class="fas fa-motorcycle"></i></div>
                        <div class="timeline-content">
                            <div class="timeline-title">Out for Delivery</div>
                            <div class="timeline-desc">A delivery partner will bring your order to your address</div>
                        </div>
                    </div>
                </div>

                <div class="buttons">
                    <a href="track_order.php?id=<?php echo $order_id; ?>" class="btn btn-primary">
                        <i class="fas fa-location-dot"></i> Track Order
                    </a>
                    <a href="browse_restaurants.php" class="btn btn-secondary">
                        <i class="fas fa-shopping-cart"></i> Order More
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
