<?php
include '../config.php';
requireLogin();

if ($_SESSION['user_type'] !== 'customer') {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle remove from cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_item'])) {
    $cart_id = $_POST['cart_id'];
    $stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND customer_id = ?");
    $stmt->bind_param("ii", $cart_id, $user_id);
    $stmt->execute();
    $stmt->close();
    header("Location: my_cart.php");
    exit();
}

// Handle update quantity
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_quantity'])) {
    $cart_id = $_POST['cart_id'];
    $quantity = $_POST['quantity'];
    
    if ($quantity > 0) {
        $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND customer_id = ?");
        $stmt->bind_param("iii", $quantity, $cart_id, $user_id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: my_cart.php");
    exit();
}

// Get cart items
$stmt = $conn->prepare("
    SELECT c.*, f.name, f.price, r.restaurant_id, r.restaurant_name, r.delivery_charge
    FROM cart c
    LEFT JOIN food_items f ON c.food_item_id = f.id
    LEFT JOIN restaurants r ON f.restaurant_id = r.id
    WHERE c.customer_id = ?
    ORDER BY c.added_at DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$cart_items = $stmt->get_result();
$stmt->close();

// Calculate totals
$subtotal = 0;
$restaurant_id = null;
$delivery_charge = 0;
$items_array = [];

while ($item = $cart_items->fetch_assoc()) {
    $item_total = $item['price'] * $item['quantity'];
    $subtotal += $item_total;
    $restaurant_id = $item['restaurant_id'];
    $delivery_charge = $item['delivery_charge'];
    $items_array[] = $item;
}

$total = $subtotal + $delivery_charge;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Cart - FoodHub</title>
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

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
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

        .cart-wrapper {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
        }

        .cart-items {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .cart-item {
            padding: 1.5rem;
            border-bottom: 1px solid #eee;
            display: flex;
            gap: 1.5rem;
        }

        .item-image {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 5px;
            background: #e9ecef;
        }

        .item-details {
            flex: 1;
        }

        .item-name {
            font-weight: bold;
            color: #333;
            margin-bottom: 0.5rem;
        }

        .item-price {
            color: #667eea;
            font-weight: bold;
            margin-bottom: 1rem;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .quantity-input {
            width: 60px;
            padding: 0.5rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-align: center;
        }

        .btn-qty {
            padding: 0.5rem 0.8rem;
            background: #e9ecef;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-weight: bold;
        }

        .remove-btn {
            display: inline-block;
            padding: 0.5rem 1rem;
            background: #ff6b6b;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }

        .remove-btn:hover {
            background: #ff5252;
        }

        .cart-summary {
            background: white;
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 2rem;
        }

        .summary-title {
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 1.5rem;
            color: #333;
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

        .checkout-btn {
            width: 100%;
            padding: 1rem;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 1.5rem;
            transition: background 0.3s;
            font-size: 1rem;
        }

        .checkout-btn:hover {
            background: #218838;
        }

        .continue-btn {
            width: 100%;
            padding: 1rem;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 1rem;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: background 0.3s;
        }

        .continue-btn:hover {
            background: #5568d3;
        }

        .empty-cart {
            text-align: center;
            padding: 3rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .empty-cart i {
            font-size: 4rem;
            color: #ddd;
            margin-bottom: 1rem;
        }

        @media (max-width: 768px) {
            .cart-wrapper {
                grid-template-columns: 1fr;
            }

            .cart-summary {
                position: static;
            }

            .cart-item {
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="logo"><i class="fas fa-utensils"></i> FoodHub</div>
        <nav style="display: flex; gap: 1.5rem;">
            <a href="browse_restaurants.php" style="color: white; text-decoration: none;"><i class="fas fa-shopping-cart"></i> Continue Shopping</a>
            <a href="dashboard.php" style="color: white; text-decoration: none;"><i class="fas fa-home"></i> Dashboard</a>
            <a href="../logout.php" style="color: white; text-decoration: none;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </header>

    <div class="container">
        <h1 class="page-title"><i class="fas fa-shopping-bag"></i> My Cart</h1>

        <?php if (count($items_array) > 0): ?>
            <div class="cart-wrapper">
                <div class="cart-items">
                    <?php foreach ($items_array as $item): ?>
                        <div class="cart-item">
                            <img src="https://via.placeholder.com/100x100?text=<?php echo urlencode($item['name']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="item-image">
                            <div class="item-details">
                                <div class="item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                                <div class="item-price"><?php echo formatCurrency($item['price']); ?> each</div>
                                
                                <form method="POST" style="display: inline;">
                                    <div class="quantity-control">
                                        <input type="hidden" name="cart_id" value="<?php echo $item['id']; ?>">
                                        <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" class="quantity-input">
                                        <button type="submit" name="update_quantity" class="btn-qty"><i class="fas fa-sync"></i></button>
                                    </div>
                                </form>

                                <div style="font-weight: bold; color: #333;">Total: <?php echo formatCurrency($item['price'] * $item['quantity']); ?></div>
                                
                                <form method="POST" style="margin-top: 1rem;">
                                    <input type="hidden" name="cart_id" value="<?php echo $item['id']; ?>">
                                    <button type="submit" name="remove_item" class="remove-btn">
                                        <i class="fas fa-trash"></i> Remove
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="cart-summary">
                    <div class="summary-title">Order Summary</div>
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
                        <span><?php echo formatCurrency($total); ?></span>
                    </div>

                    <form action="checkout.php" method="POST">
                        <button type="submit" class="checkout-btn">
                            <i class="fas fa-money-check"></i> Proceed to Checkout
                        </button>
                    </form>
                    <a href="browse_restaurants.php" class="continue-btn">
                        <i class="fas fa-shopping-cart"></i> Continue Shopping
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="empty-cart">
                <i class="fas fa-shopping-bag"></i>
                <h2>Your Cart is Empty</h2>
                <p style="color: #666; margin-top: 1rem;">Add some delicious items to your cart to get started.</p>
                <a href="browse_restaurants.php" class="continue-btn" style="margin-top: 1.5rem; display: inline-block;">
                    <i class="fas fa-shopping-cart"></i> Start Ordering
                </a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
