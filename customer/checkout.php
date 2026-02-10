<?php
include '../config.php';
requireLogin();

if ($_SESSION['user_type'] !== 'customer') {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user = getUserDetails($user_id);

// Get cart items
$stmt = $conn->prepare("
    SELECT c.*, f.name, f.price, r.restaurant_id, r.delivery_charge
    FROM cart c
    LEFT JOIN food_items f ON c.food_item_id = f.id
    LEFT JOIN restaurants r ON f.restaurant_id = r.id
    WHERE c.customer_id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$cart_items = $stmt->get_result();
$stmt->close();

// Calculate totals
$subtotal = 0;
$restaurant_id = null;
$delivery_charge = 0;
$cart_arr = [];

while ($item = $cart_items->fetch_assoc()) {
    $item_total = $item['price'] * $item['quantity'];
    $subtotal += $item_total;
    $restaurant_id = $item['restaurant_id'];
    $delivery_charge = $item['delivery_charge'];
    $cart_arr[] = $item;
}

$total_amount = $subtotal + $delivery_charge;

// Handle order placement
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $delivery_address = $_POST['delivery_address'];
    $phone = $_POST['phone'];
    $payment_method = $_POST['payment_method'];
    $special_instructions = $_POST['special_instructions'];

    if (empty($delivery_address) || empty($phone)) {
        $error = "Delivery address and phone number are required";
    } else {
        // Generate order number
        $order_number = generateOrderNumber();

        // Create order
        $stmt = $conn->prepare("
            INSERT INTO orders (order_number, customer_id, restaurant_id, total_amount, delivery_charge, 
            final_amount, delivery_address, order_status, payment_method, special_instructions)
            VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', ?, ?)
        ");
        $stmt->bind_param(
            "siiiddss",
            $order_number,
            $user_id,
            $restaurant_id,
            $subtotal,
            $delivery_charge,
            $total_amount,
            $delivery_address,
            $payment_method,
            $special_instructions
        );

        if ($stmt->execute()) {
            $order_id = $stmt->insert_id;
            $stmt->close();

            // Add order items
            foreach ($cart_arr as $item) {
                $item_total = $item['price'] * $item['quantity'];
                $stmt = $conn->prepare("
                    INSERT INTO order_items (order_id, food_item_id, quantity, price, total_price)
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->bind_param("iiidd", $order_id, $item['food_item_id'], $item['quantity'], $item['price'], $item_total);
                $stmt->execute();
                $stmt->close();
            }

            // Clear cart
            $stmt = $conn->prepare("DELETE FROM cart WHERE customer_id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $stmt->close();

            header("Location: order_confirmation.php?order_id=$order_id");
            exit();
        } else {
            $error = "Failed to place order. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - FoodHub</title>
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

        .checkout-wrapper {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
        }

        .checkout-form {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .form-section {
            margin-bottom: 2rem;
        }

        .section-title {
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 1rem;
            color: #333;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #333;
        }

        input, textarea, select {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            font-family: inherit;
        }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .payment-options {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            margin-top: 1rem;
        }

        .payment-option {
            padding: 1rem;
            border: 2px solid #ddd;
            border-radius: 5px;
            cursor: pointer;
            text-align: center;
            transition: all 0.3s;
        }

        .payment-option input {
            display: none;
        }

        .payment-option input:checked + label {
            background: #667eea;
            color: white;
        }

        .payment-option:has(input:checked) {
            border-color: #667eea;
            background: #f0f0ff;
        }

        .payment-option label {
            margin: 0;
            cursor: pointer;
            font-weight: bold;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
        }

        .sidebar {
            position: sticky;
            top: 2rem;
        }

        .order-summary {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 1rem;
        }

        .summary-title {
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 1.5rem;
            color: #333;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            padding: 0.8rem 0;
            border-bottom: 1px solid #eee;
        }

        .item-name {
            flex: 1;
        }

        .item-qty {
            color: #666;
            margin: 0 1rem;
        }

        .item-price {
            font-weight: bold;
            color: #667eea;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 1rem 0;
            border-bottom: 1px solid #eee;
        }

        .summary-total {
            border-bottom: 2px solid #333;
            font-weight: bold;
            font-size: 1.2rem;
            color: #667eea;
        }

        .btn-submit {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.3s;
            margin-top: 1rem;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .checkout-wrapper {
                grid-template-columns: 1fr;
            }

            .sidebar {
                position: static;
            }

            .payment-options {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="logo"><i class="fas fa-utensils"></i> FoodHub</div>
        <nav style="display: flex; gap: 1.5rem;">
            <a href="browse_restaurants.php" style="color: white; text-decoration: none;"><i class="fas fa-arrow-left"></i> Back</a>
            <a href="dashboard.php" style="color: white; text-decoration: none;"><i class="fas fa-home"></i> Dashboard</a>
        </nav>
    </header>

    <div class="container">
        <h1 class="page-title"><i class="fas fa-money-check"></i> Checkout</h1>

        <?php if (!empty($cart_arr)): ?>
            <div class="checkout-wrapper">
                <div class="checkout-form">
                    <?php if (!empty($error)): ?>
                        <div class="alert-error">
                            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="form-section">
                            <div class="section-title"><i class="fas fa-map-location-dot"></i> Delivery Address</div>
                            <div class="form-group">
                                <label>Full Address</label>
                                <textarea name="delivery_address" required><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                            </div>
                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="tel" name="phone" required value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                            </div>
                        </div>

                        <div class="form-section">
                            <div class="section-title"><i class="fas fa-credit-card"></i> Payment Method</div>
                            <div class="payment-options">
                                <div class="payment-option">
                                    <input type="radio" id="cash" name="payment_method" value="cash" checked>
                                    <label for="cash"><i class="fas fa-money-bill"></i> Cash</label>
                                </div>
                                <div class="payment-option">
                                    <input type="radio" id="card" name="payment_method" value="card">
                                    <label for="card"><i class="fas fa-credit-card"></i> Card</label>
                                </div>
                                <div class="payment-option">
                                    <input type="radio" id="online" name="payment_method" value="online">
                                    <label for="online"><i class="fas fa-mobile"></i> Online</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <div class="section-title"><i class="fas fa-note-sticky"></i> Special Instructions</div>
                            <div class="form-group">
                                <textarea name="special_instructions" placeholder="Any special requests? (Optional)"></textarea>
                            </div>
                        </div>

                        <button type="submit" name="place_order" class="btn-submit">
                            <i class="fas fa-check-circle"></i> Place Order
                        </button>
                    </form>
                </div>

                <div class="sidebar">
                    <div class="order-summary">
                        <div class="summary-title"><i class="fas fa-shopping-bag"></i> Order Summary</div>
                        
                        <?php foreach ($cart_arr as $item): ?>
                            <div class="cart-item">
                                <div class="item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                                <div class="item-qty">x<?php echo $item['quantity']; ?></div>
                                <div class="item-price"><?php echo formatCurrency($item['price'] * $item['quantity']); ?></div>
                            </div>
                        <?php endforeach; ?>

                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span><?php echo formatCurrency($subtotal); ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Delivery Charge</span>
                            <span><?php echo formatCurrency($delivery_charge); ?></span>
                        </div>
                        <div class="summary-row summary-total">
                            <span>Total</span>
                            <span><?php echo formatCurrency($total_amount); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 3rem; background: white; border-radius: 10px;">
                <i class="fas fa-shopping-cart" style="font-size: 3rem; color: #ddd; margin-bottom: 1rem;"></i>
                <p>Your cart is empty!</p>
                <a href="browse_restaurants.php" style="display: inline-block; margin-top: 1rem; padding: 0.8rem 1.5rem; background: #667eea; color: white; border-radius: 5px; text-decoration: none; font-weight: bold;">Continue Shopping</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
