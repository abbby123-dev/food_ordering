<?php
/**
 * Database Setup File
 * Run this file once to create the database and tables
 * Access: http://localhost/food_ordering/db_setup.php
 */

// Database credentials
$servername = "localhost";
$username = "root";
$password = "";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS food_delivery";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

// Select database
$conn->select_db("food_delivery");

// Create users table
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address VARCHAR(255),
    user_type ENUM('customer', 'delivery_boy', 'admin', 'restaurant') DEFAULT 'customer',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sql) === TRUE) {
    echo "Table 'users' created successfully<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// Create restaurants table
$sql = "CREATE TABLE IF NOT EXISTS restaurants (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    restaurant_name VARCHAR(100) NOT NULL,
    description TEXT,
    cuisine_type VARCHAR(50),
    phone VARCHAR(20),
    email VARCHAR(100),
    address VARCHAR(255),
    city VARCHAR(50),
    rating FLOAT DEFAULT 4.5,
    delivery_time INT,
    delivery_charge DECIMAL(5,2),
    image_url VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";
if ($conn->query($sql) === TRUE) {
    echo "Table 'restaurants' created successfully<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// Create food items table
$sql = "CREATE TABLE IF NOT EXISTS food_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    restaurant_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(50),
    image_url VARCHAR(255),
    availability ENUM('available', 'unavailable') DEFAULT 'available',
    rating FLOAT DEFAULT 4.5,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE
)";
if ($conn->query($sql) === TRUE) {
    echo "Table 'food_items' created successfully<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// Create orders table
$sql = "CREATE TABLE IF NOT EXISTS orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_number VARCHAR(20) UNIQUE,
    customer_id INT NOT NULL,
    restaurant_id INT NOT NULL,
    delivery_boy_id INT,
    total_amount DECIMAL(10,2) NOT NULL,
    delivery_charge DECIMAL(5,2),
    discount DECIMAL(10,2) DEFAULT 0,
    final_amount DECIMAL(10,2),
    delivery_address VARCHAR(255),
    order_status ENUM('pending', 'accepted', 'preparing', 'ready', 'out_for_delivery', 'delivered', 'cancelled') DEFAULT 'pending',
    payment_status ENUM('pending', 'paid', 'failed') DEFAULT 'pending',
    payment_method ENUM('cash', 'card', 'online') DEFAULT 'cash',
    special_instructions TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES users(id),
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id),
    FOREIGN KEY (delivery_boy_id) REFERENCES users(id)
)";
if ($conn->query($sql) === TRUE) {
    echo "Table 'orders' created successfully<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// Create order items table
$sql = "CREATE TABLE IF NOT EXISTS order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    food_item_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (food_item_id) REFERENCES food_items(id)
)";
if ($conn->query($sql) === TRUE) {
    echo "Table 'order_items' created successfully<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// Create order tracking table
$sql = "CREATE TABLE IF NOT EXISTS order_tracking (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    status VARCHAR(50) NOT NULL,
    latitude FLOAT,
    longitude FLOAT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
)";
if ($conn->query($sql) === TRUE) {
    echo "Table 'order_tracking' created successfully<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// Create reviews table
$sql = "CREATE TABLE IF NOT EXISTS reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    customer_id INT NOT NULL,
    restaurant_id INT,
    delivery_boy_id INT,
    rating INT,
    comment TEXT,
    review_type ENUM('restaurant', 'delivery') DEFAULT 'restaurant',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (customer_id) REFERENCES users(id),
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id),
    FOREIGN KEY (delivery_boy_id) REFERENCES users(id)
)";
if ($conn->query($sql) === TRUE) {
    echo "Table 'reviews' created successfully<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// Create cart table
$sql = "CREATE TABLE IF NOT EXISTS cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    customer_id INT NOT NULL,
    food_item_id INT NOT NULL,
    quantity INT NOT NULL,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (food_item_id) REFERENCES food_items(id) ON DELETE CASCADE
)";
if ($conn->query($sql) === TRUE) {
    echo "Table 'cart' created successfully<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// Insert sample admin user
$admin_password = password_hash("admin123", PASSWORD_BCRYPT);
$sql = "INSERT IGNORE INTO users (name, email, password, phone, user_type, address) VALUES ('Admin', 'admin@fooddelivery.com', '$admin_password', '1234567890', 'admin', 'Admin Address')";
if ($conn->query($sql) === TRUE) {
    echo "Sample admin user created successfully (Email: admin@fooddelivery.com, Password: admin123)<br>";
} else {
    echo "Admin user might already exist<br>";
}

// Insert sample restaurant
$sql = "INSERT IGNORE INTO restaurants (user_id, restaurant_name, description, cuisine_type, phone, email, address, city, delivery_time, delivery_charge, image_url) VALUES 
(1, 'Pizza Palace', 'Best pizza in town', 'Italian', '1111111111', 'pizza@example.com', '123 Pizza Street', 'New York', 30, 2.50, 'https://via.placeholder.com/250x200?text=Pizza+Palace')";
if ($conn->query($sql) === TRUE) {
    echo "Sample restaurant created successfully<br>";
} else {
    echo "Sample restaurant might already exist<br>";
}

// Insert sample food items
$sql = "INSERT IGNORE INTO food_items (restaurant_id, name, description, price, category, image_url, rating) VALUES 
(1, 'Margherita Pizza', 'Fresh mozzarella, tomato, and basil', 12.99, 'pizza', 'https://via.placeholder.com/250x200?text=Margherita', 4.8),
(1, 'Pepperoni Pizza', 'Classic pepperoni pizza', 13.99, 'pizza', 'https://via.placeholder.com/250x200?text=Pepperoni', 4.7),
(1, 'Vegetarian Pizza', 'Fresh vegetables and cheese', 11.99, 'pizza', 'https://via.placeholder.com/250x200?text=Veggie', 4.6)";
if ($conn->query($sql) === TRUE) {
    echo "Sample food items created successfully<br>";
} else {
    echo "Sample food items might already exist<br>";
}

echo "<br><strong>Database setup completed successfully!</strong><br>";
echo "You can now delete this file or it will remain for future setup.<br>";
echo "Login with - Email: admin@fooddelivery.com | Password: admin123<br>";

$conn->close();
?>
