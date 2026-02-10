<?php
include '../config.php';
requireLogin();

if ($_SESSION['user_type'] !== 'customer') {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get all restaurants
$stmt = $conn->prepare("SELECT * FROM restaurants WHERE status = 'active' ORDER BY rating DESC");
$stmt->execute();
$restaurants = $stmt->get_result();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Restaurants - FoodHub</title>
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
        }

        .user-menu a {
            color: white;
            text-decoration: none;
        }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .search-section {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .search-box {
            display: flex;
            gap: 0.5rem;
        }

        .search-box input {
            flex: 1;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }

        .search-box button {
            padding: 0.8rem 1.5rem;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .restaurants-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
        }

        .restaurant-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            cursor: pointer;
        }

        .restaurant-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 25px rgba(0,0,0,0.15);
        }

        .restaurant-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
            background: #e9ecef;
        }

        .restaurant-info {
            padding: 1.5rem;
        }

        .restaurant-name {
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .restaurant-details {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            font-size: 0.9rem;
            color: #666;
        }

        .cuisine-type {
            background: #f0f0f0;
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            display: inline-block;
            margin-bottom: 1rem;
        }

        .rating {
            color: #ffc107;
            font-weight: bold;
        }

        .btn {
            width: 100%;
            padding: 0.8rem;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }

        .btn:hover {
            background: #5568d3;
        }

        .empty-message {
            text-align: center;
            padding: 3rem;
            color: #666;
        }

        @media (max-width: 768px) {
            .restaurants-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="logo"><i class="fas fa-utensils"></i> FoodHub</div>
        <nav class="user-menu">
            <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </header>

    <div class="container">
        <div class="search-section">
            <h2>Find Your Favorite Restaurant</h2>
            <div class="search-box" style="margin-top: 1rem;">
                <input type="text" id="searchInput" placeholder="Search restaurants...">
                <button onclick="searchRestaurants()"><i class="fas fa-search"></i> Search</button>
            </div>
        </div>

        <div class="restaurants-grid" id="restaurantsGrid">
            <?php if ($restaurants->num_rows > 0): ?>
                <?php while ($restaurant = $restaurants->fetch_assoc()): ?>
                    <div class="restaurant-card">
                        <img src="<?php echo htmlspecialchars($restaurant['image_url']); ?>" alt="<?php echo htmlspecialchars($restaurant['restaurant_name']); ?>" class="restaurant-image">
                        <div class="restaurant-info">
                            <div class="restaurant-name"><?php echo htmlspecialchars($restaurant['restaurant_name']); ?></div>
                            <div class="cuisine-type"><?php echo htmlspecialchars($restaurant['cuisine_type']); ?></div>
                            <div class="restaurant-details">
                                <span class="rating"><i class="fas fa-star"></i> <?php echo $restaurant['rating']; ?></span>
                                <span><i class="fas fa-clock"></i> <?php echo $restaurant['delivery_time']; ?> min</span>
                                <span>₹<?php echo $restaurant['delivery_charge']; ?></span>
                            </div>
                            <button class="btn" onclick="window.location.href='view_restaurant.php?id=<?php echo $restaurant['id']; ?>'">View Menu</button>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-message" style="grid-column: 1/-1;">
                    <i class="fas fa-inbox" style="font-size: 3rem; color: #ddd; margin-bottom: 1rem;"></i>
                    <p>No restaurants available at the moment.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function searchRestaurants() {
            const query = document.getElementById('searchInput').value.toLowerCase();
            // Implementation would filter restaurants on the server
        }
    </script>
</body>
</html>
