<?php
include '../config.php';
requireAdmin();

// Create stub pages for management
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - FoodHub</title>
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

        .coming-soon {
            background: white;
            padding: 3rem;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .coming-soon i {
            font-size: 4rem;
            color: #ddd;
            margin-bottom: 1rem;
        }

        .coming-soon h2 {
            color: #333;
            margin-bottom: 1rem;
        }

        .btn {
            display: inline-block;
            margin-top: 1.5rem;
            padding: 0.8rem 1.5rem;
            background: #ff6b6b;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <header>
        <div style="font-size: 1.5rem; font-weight: bold;"><i class="fas fa-crown"></i> FoodHub Admin</div>
        <nav>
            <a href="dashboard.php" style="color: white; text-decoration: none; margin-right: 1.5rem;"><i class="fas fa-home"></i> Back</a>
            <a href="../logout.php" style="color: white; text-decoration: none;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </header>

    <div class="container">
        <h1 class="page-title"><i class="fas fa-users"></i> Manage Users</h1>
        <div class="coming-soon">
            <i class="fas fa-tools"></i>
            <h2>Management Portal</h2>
            <p>Display all users with admin controls</p>
            <p style="font-size: 0.9rem; color: #666; margin-top: 1rem;">This page would typically display:</p>
            <ul style="list-style: none; margin-top: 1rem; color: #666;">
                <li>✓ List of all users by type</li>
                <li>✓ Activate/Deactivate users</li>
                <li>✓ View user details</li>
                <li>✓ Delete users</li>
            </ul>
            <a href="dashboard.php" class="btn">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
