<?php
include '../config.php';
requireLogin();

if ($_SESSION['user_type'] !== 'customer') {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$restaurant_id = $_GET['id'] ?? 0;

// Get restaurant details
$stmt = $conn->prepare("SELECT * FROM restaurants WHERE id = ? AND status = 'active'");
$stmt->bind_param("i", $restaurant_id);
$stmt->execute();
$restaurant = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$restaurant) {
    header("Location: browse_restaurants.php");
    exit();
}

// Get food items
$stmt = $conn->prepare("SELECT * FROM food_items WHERE restaurant_id = ? AND availability = 'available' ORDER BY rating DESC");
$stmt->bind_param("i", $restaurant_id);
$stmt->execute();
$food_items = $stmt->get_result();
$stmt->close();

// Handle add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $food_item_id = $_POST['food_item_id'];
    $quantity = $_POST['quantity'];

    // Check if item already in cart
    $stmt = $conn->prepare("SELECT * FROM cart WHERE customer_id = ? AND food_item_id = ?");
    $stmt->bind_param("ii", $user_id, $food_item_id);
    $stmt->execute();
    $existing_item = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($existing_item) {
        $new_quantity = $existing_item['quantity'] + $quantity;
        $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE customer_id = ? AND food_item_id = ?");
        $stmt->bind_param("iii", $new_quantity, $user_id, $food_item_id);
    } else {
        $stmt = $conn->prepare("INSERT INTO cart (customer_id, food_item_id, quantity) VALUES (?, ?, ?)");
        $stmt->bind_param("iii", $user_id, $food_item_id, $quantity);
    }
    $stmt->execute();
    $stmt->close();

    echo "<script>alert('Item added to cart!'); window.location.href='view_restaurant.php?id=$restaurant_id';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($restaurant['restaurant_name']); ?> - FoodHub</title>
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

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .restaurant-header {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            margin: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            gap: 2rem;
        }

        .restaurant-image {
            width: 300px;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
        }

        .restaurant-details {
            flex: 1;
        }

        .restaurant-name {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .rating {
            color: #ffc107;
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .detail-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #666;
        }

        .detail-item strong {
            color: #333;
        }

        .menu-section {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .section-title {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: #333;
        }

        .food-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
        }

        .food-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .food-card:hover {
            transform: translateY(-5px);
        }

        .food-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .food-info {
            padding: 1.5rem;
        }

        .food-name {
            font-weight: bold;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .food-description {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .food-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .price {
            font-size: 1.2rem;
            font-weight: bold;
            color: #667eea;
        }

        .rating-small {
            color: #ffc107;
        }

        .add-form {
            display: flex;
            gap: 0.5rem;
        }

        .quantity-input {
            width: 60px;
            padding: 0.5rem;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .btn {
            flex: 1;
            padding: 0.6rem;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn:hover {
            background: #5568d3;
        }

        .back-btn {
            display: inline-block;
            margin: 1rem 2rem;
            color: #667eea;
            text-decoration: none;
            font-weight: bold;
        }

        @media (max-width: 768px) {
            .restaurant-header {
                flex-direction: column;
            }

            .restaurant-image {
                width: 100%;
            }

            .details-grid {
                grid-template-columns: 1fr;
            }

            .food-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="logo"><i class="fas fa-utensils"></i> FoodHub</div>
        <nav>
            <a href="browse_restaurants.php" style="color: white; text-decoration: none; margin-right: 1.5rem;"><i class="fas fa-arrow-left"></i> Back</a>
            <a href="dashboard.php" style="color: white; text-decoration: none; margin-right: 1.5rem;"><i class="fas fa-home"></i> Dashboard</a>
            <a href="../logout.php" style="color: white; text-decoration: none;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </header>

    <div class="restaurant-header" style="margin-top: 2rem; margin-left: auto; margin-right: auto; max-width: 1200px;">
        <img src="<?php echo htmlspecialchars($restaurant['image_url']); ?>" alt="<?php echo htmlspecialchars($restaurant['restaurant_name']); ?>" class="restaurant-image">
        <div class="restaurant-details">
            <div class="restaurant-name"><?php echo htmlspecialchars($restaurant['restaurant_name']); ?></div>
            <div class="rating"><i class="fas fa-star"></i> <?php echo $restaurant['rating']; ?> (4.5)</div>
            <div class="details-grid">
                <div class="detail-item">
                    <strong>Cuisine:</strong> <?php echo htmlspecialchars($restaurant['cuisine_type']); ?>
                </div>
                <div class="detail-item">
                    <strong>Delivery:</strong> <?php echo $restaurant['delivery_time']; ?> min | ₹<?php echo $restaurant['delivery_charge']; ?>
                </div>
                <div class="detail-item">
                    <strong>Phone:</strong> <?php echo htmlspecialchars($restaurant['phone']); ?>
                </div>
                <div class="detail-item">
                    <strong>Email:</strong> <?php echo htmlspecialchars($restaurant['email']); ?>
                </div>
            </div>
            <p style="color: #666; margin-top: 1rem;"><?php echo htmlspecialchars($restaurant['description']); ?></p>
        </div>
    </div>

    <div class="menu-section">
        <h2 class="section-title">Menu</h2>

        <?php if ($food_items->num_rows > 0): ?>
            <div class="food-grid">
                <?php while ($item = $food_items->fetch_assoc()): ?>
                    <div class="food-card">
                        <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="food-image">
                        <div class="food-info">
                            <div class="food-name"><?php echo htmlspecialchars($item['name']); ?></div>
                            <div class="food-description"><?php echo htmlspecialchars($item['description']); ?></div>
                            <div class="food-footer">
                                <span class="price"><?php echo formatCurrency($item['price']); ?></span>
                                <span class="rating-small"><i class="fas fa-star"></i> <?php echo $item['rating']; ?></span>
                            </div>
                            <form method="POST" class="add-form">
                                <input type="hidden" name="food_item_id" value="<?php echo $item['id']; ?>">
                                <input type="number" name="quantity" value="1" min="1" class="quantity-input">
                                <button type="submit" name="add_to_cart" value="1" class="btn"><i class="fas fa-shopping-cart"></i> Add</button>
                            </form>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 2rem;">
                <p>No items available in this restaurant.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
