-- FoodHub Food Delivery System Database
-- Database: food_delivery
-- Created: February 2026

-- Drop existing database if it exists
DROP DATABASE IF EXISTS food_delivery;

-- Create database
CREATE DATABASE food_delivery DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE food_delivery;

-- =============================================
-- TABLE: users
-- Description: All user accounts (customers, restaurants, delivery boys, admins)
-- =============================================
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    user_type ENUM('customer', 'restaurant', 'delivery_boy', 'admin') NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_user_type (user_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- TABLE: restaurants
-- Description: Restaurant information and details
-- =============================================
CREATE TABLE restaurants (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    cuisine_type VARCHAR(50),
    ratings DECIMAL(3, 2) DEFAULT 0,
    delivery_charge INT DEFAULT 50,
    delivery_time INT DEFAULT 30,
    active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_active (active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- TABLE: food_items
-- Description: Food items/menu items offered by restaurants
-- =============================================
CREATE TABLE food_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    restaurant_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50),
    description TEXT,
    price DECIMAL(8, 2) NOT NULL,
    available BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE,
    INDEX idx_restaurant_id (restaurant_id),
    INDEX idx_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- TABLE: orders
-- Description: Customer orders
-- =============================================
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    customer_id INT NOT NULL,
    restaurant_id INT NOT NULL,
    delivery_boy_id INT,
    total_amount DECIMAL(10, 2) NOT NULL,
    delivery_charge DECIMAL(8, 2) DEFAULT 0,
    delivery_address TEXT NOT NULL,
    status ENUM('pending', 'accepted', 'preparing', 'ready', 'out_for_delivery', 'delivered') DEFAULT 'pending',
    payment_method VARCHAR(50) DEFAULT 'cash',
    estimated_delivery_time DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE RESTRICT,
    FOREIGN KEY (delivery_boy_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_customer_id (customer_id),
    INDEX idx_restaurant_id (restaurant_id),
    INDEX idx_delivery_boy_id (delivery_boy_id),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- TABLE: order_items
-- Description: Individual items within each order
-- =============================================
CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    food_item_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(8, 2) NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (food_item_id) REFERENCES food_items(id) ON DELETE RESTRICT,
    INDEX idx_order_id (order_id),
    INDEX idx_food_item_id (food_item_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- TABLE: order_tracking
-- Description: Order status tracking and location history
-- =============================================
CREATE TABLE order_tracking (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    status VARCHAR(50) NOT NULL,
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    INDEX idx_order_id (order_id),
    INDEX idx_timestamp (timestamp)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- TABLE: cart
-- Description: Shopping cart items for customers
-- =============================================
CREATE TABLE cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    customer_id INT NOT NULL,
    restaurant_id INT NOT NULL,
    food_item_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE,
    FOREIGN KEY (food_item_id) REFERENCES food_items(id) ON DELETE CASCADE,
    INDEX idx_customer_id (customer_id),
    INDEX idx_restaurant_id (restaurant_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- TABLE: reviews
-- Description: Customer reviews and ratings
-- =============================================
CREATE TABLE reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    customer_id INT NOT NULL,
    restaurant_id INT NOT NULL,
    rating INT DEFAULT 5,
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE,
    INDEX idx_order_id (order_id),
    INDEX idx_customer_id (customer_id),
    INDEX idx_restaurant_id (restaurant_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- SAMPLE DATA
-- =============================================

-- Insert admin user (password: admin123 hashed with bcrypt)
INSERT INTO users (name, email, password, user_type, phone, address) VALUES 
('Admin User', 'admin@fooddelivery.com', '$2y$10$gHl50KvLXkR1f7fN9FwvC.fKp9KO6EQxJ0b6Lf5.yp0z7a8Jk5Ixy', 'admin', '1234567890', 'Admin Building');

-- Insert sample restaurant owner
INSERT INTO users (name, email, password, user_type, phone, address) VALUES 
('Pizza Palace', 'restaurant@fooddelivery.com', '$2y$10$gHl50KvLXkR1f7fN9FwvC.fKp9KO6EQxJ0b6Lf5.yp0z7a8Jk5Ixy', 'restaurant', '9876543210', '123 Food Street');

-- Insert sample restaurant
INSERT INTO restaurants (user_id, name, description, cuisine_type, ratings, delivery_charge, delivery_time, active) VALUES 
(2, 'Pizza Palace', 'Delicious authentic Italian pizzas and pasta', 'Italian', 4.50, 50, 30, 1);

-- Insert sample food items
INSERT INTO food_items (restaurant_id, name, category, description, price, available) VALUES
(1, 'Margherita Pizza', 'Pizza', 'Classic Margherita with fresh mozzarella and basil', 299.99, 1),
(1, 'Pepperoni Pizza', 'Pizza', 'Delicious pepperoni with melted cheese', 349.99, 1),
(1, 'Garlic Bread', 'Appetizer', 'Crispy garlic bread with herbs', 99.99, 1),
(1, 'Caesar Salad', 'Salad', 'Fresh Caesar salad with croutons', 149.99, 1),
(1, 'Pasta Carbonara', 'Pasta', 'Classic Italian pasta carbonara', 279.99, 1);

-- Create indexes for better query performance
ALTER TABLE users ADD FULLTEXT INDEX ft_name_email (name, email);
ALTER TABLE restaurants ADD FULLTEXT INDEX ft_name_description (name, description);
ALTER TABLE food_items ADD FULLTEXT INDEX ft_name_description (name, description);

-- =============================================
-- DATABASE INITIALIZATION COMPLETE
-- =============================================
-- 
-- Default Login Credentials:
-- Email: admin@fooddelivery.com
-- Password: admin123
-- User Type: Admin
--
-- Sample Restaurant:
-- Email: restaurant@fooddelivery.com
-- Password: admin123
-- User Type: Restaurant
--
-- =============================================
