<?php
include '../config.php';
requireRestaurant();

$user_id = $_SESSION['user_id'];

// Get or create restaurant
$stmt = $conn->prepare("SELECT * FROM restaurants WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$restaurant = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_restaurant'])) {
    $name = $_POST['restaurant_name'];
    $description = $_POST['description'];
    $cuisine = $_POST['cuisine_type'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $delivery_time = $_POST['delivery_time'];
    $delivery_charge = $_POST['delivery_charge'];

    if ($restaurant) {
        $stmt = $conn->prepare("UPDATE restaurants SET restaurant_name=?, description=?, cuisine_type=?, phone=?, email=?, address=?, delivery_time=?, delivery_charge=? WHERE user_id=?");
        $stmt->bind_param("ssssssdi", $name, $description, $cuisine, $phone, $email, $address, $delivery_time, $delivery_charge, $user_id);
    } else {
        $stmt = $conn->prepare("INSERT INTO restaurants (user_id, restaurant_name, description, cuisine_type, phone, email, address, delivery_time, delivery_charge) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssssdi", $user_id, $name, $description, $cuisine, $phone, $email, $address, $delivery_time, $delivery_charge);
    }
    $stmt->execute();
    $stmt->close();

    if (!$restaurant) {
        $stmt = $conn->prepare("SELECT * FROM restaurants WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $restaurant = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    }

    $success = "Restaurant information saved successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Restaurant - FoodHub</title>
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
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .page-title {
            font-size: 2rem;
            margin-bottom: 2rem;
            color: #333;
        }

        .form-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #333;
        }

        input, textarea {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            font-family: inherit;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
        }

        .button-group {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn {
            flex: 1;
            padding: 0.8rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s;
            font-size: 1rem;
        }

        .btn-submit {
            background: #667eea;
            color: white;
        }

        .btn-submit:hover {
            background: #5568d3;
        }

        .btn-back {
            background: #e9ecef;
            color: #333;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-back:hover {
            background: #dee2e6;
        }

        .alert {
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1.5rem;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .form-columns {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        @media (max-width: 768px) {
            .form-columns {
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
        <h1 class="page-title"><i class="fas fa-cog"></i> Manage Restaurant</h1>

        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="form-card">
            <form method="POST">
                <div class="form-group">
                    <label>Restaurant Name</label>
                    <input type="text" name="restaurant_name" required value="<?php echo htmlspecialchars($restaurant['restaurant_name'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description"><?php echo htmlspecialchars($restaurant['description'] ?? ''); ?></textarea>
                </div>

                <div class="form-columns">
                    <div class="form-group">
                        <label>Cuisine Type</label>
                        <input type="text" name="cuisine_type" required value="<?php echo htmlspecialchars($restaurant['cuisine_type'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="tel" name="phone" required value="<?php echo htmlspecialchars($restaurant['phone'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required value="<?php echo htmlspecialchars($restaurant['email'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label>Address</label>
                    <textarea name="address" required><?php echo htmlspecialchars($restaurant['address'] ?? ''); ?></textarea>
                </div>

                <div class="form-columns">
                    <div class="form-group">
                        <label>Delivery Time (minutes)</label>
                        <input type="number" name="delivery_time" required value="<?php echo htmlspecialchars($restaurant['delivery_time'] ?? 30); ?>">
                    </div>
                    <div class="form-group">
                        <label>Delivery Charge</label>
                        <input type="number" step="0.01" name="delivery_charge" required value="<?php echo htmlspecialchars($restaurant['delivery_charge'] ?? 0); ?>">
                    </div>
                </div>

                <div class="button-group">
                    <button type="submit" name="save_restaurant" class="btn btn-submit">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                    <a href="dashboard.php" class="btn btn-back">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
