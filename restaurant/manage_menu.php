<?php
include '../config.php';
requireRestaurant();

$user_id = $_SESSION['user_id'];

// Get restaurant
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

// Handle add food item
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_item'])) {
    $name = $_POST['item_name'];
    $description = $_POST['item_description'];
    $price = $_POST['item_price'];
    $category = $_POST['item_category'];
    $image_url = 'https://via.placeholder.com/250x200?text=' . urlencode($name);

    $stmt = $conn->prepare("INSERT INTO food_items (restaurant_id, name, description, price, category, image_url) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issdss", $restaurant_id, $name, $description, $price, $category, $image_url);
    $stmt->execute();
    $stmt->close();
    
    header("Location: manage_menu.php");
    exit();
}

// Get menu items
$stmt = $conn->prepare("SELECT * FROM food_items WHERE restaurant_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $restaurant_id);
$stmt->execute();
$menu_items = $stmt->get_result();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Menu - FoodHub</title>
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

        .add-form {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .form-group {
            margin-bottom: 1rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        input, textarea, select {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            font-family: inherit;
        }

        .form-columns {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        .btn {
            padding: 0.8rem 1.5rem;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .menu-items {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
        }

        .menu-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .menu-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
            background: #e9ecef;
        }

        .menu-info {
            padding: 1.5rem;
        }

        .menu-name {
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .menu-description {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .menu-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .price {
            font-weight: bold;
            color: #667eea;
        }

        .delete-btn {
            background: #ff6b6b;
            color: white;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .form-columns {
                grid-template-columns: 1fr;
            }

            .menu-items {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="logo"><i class="fas fa-utensils"></i> FoodHub Restaurant</div>
        <nav>
            <a href="dashboard.php" style="color: white; text-decoration: none; margin-right: 1.5rem;"><i class="fas fa-home"></i> Dashboard</a>
            <a href="../logout.php" style="color: white; text-decoration: none;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </header>

    <div class="container">
        <h1 class="page-title"><i class="fas fa-book"></i> Manage Menu</h1>

        <div class="add-form">
            <h2 style="margin-bottom: 1.5rem;">Add New Item</h2>
            <form method="POST">
                <div class="form-columns">
                    <div class="form-group">
                        <label>Item Name</label>
                        <input type="text" name="item_name" required>
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select name="item_category">
                            <option>main</option>
                            <option>appetizer</option>
                            <option>dessert</option>
                            <option>drinks</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="item_description"></textarea>
                </div>

                <div class="form-group">
                    <label>Price (₹)</label>
                    <input type="number" step="0.01" name="item_price" required>
                </div>

                <button type="submit" name="add_item" class="btn">
                    <i class="fas fa-plus"></i> Add Item
                </button>
            </form>
        </div>

        <h2 style="margin-bottom: 1.5rem; color: #333;">Menu Items</h2>

        <?php if ($menu_items->num_rows > 0): ?>
            <div class="menu-items">
                <?php while ($item = $menu_items->fetch_assoc()): ?>
                    <div class="menu-card">
                        <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="menu-image">
                        <div class="menu-info">
                            <div class="menu-name"><?php echo htmlspecialchars($item['name']); ?></div>
                            <div class="menu-description"><?php echo htmlspecialchars($item['description']); ?></div>
                            <div class="menu-footer">
                                <div class="price">₹<?php echo $item['price']; ?></div>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="delete_item" value="<?php echo $item['id']; ?>">
                                    <button type="submit" class="delete-btn" onclick="return confirm('Delete this item?')">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 2rem; background: white; border-radius: 10px;">
                <p>No menu items yet. Add your first item above!</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
