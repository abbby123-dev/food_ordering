<?php
/**
 * Database Connection Configuration
 */

$servername = "localhost";
$username = "root";
$password = "";
$database = "food_delivery";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8");

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Helper function to check user type
function getUserType() {
    return isset($_SESSION['user_type']) ? $_SESSION['user_type'] : null;
}

// Helper function to redirect if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

// Helper function to redirect if not admin
function requireAdmin() {
    if (!isLoggedIn() || $_SESSION['user_type'] !== 'admin') {
        header("Location: index.php");
        exit();
    }
}

// Helper function to redirect if not restaurant
function requireRestaurant() {
    if (!isLoggedIn() || $_SESSION['user_type'] !== 'restaurant') {
        header("Location: index.php");
        exit();
    }
}

// Helper function to redirect if not delivery boy
function requireDeliveryBoy() {
    if (!isLoggedIn() || $_SESSION['user_type'] !== 'delivery_boy') {
        header("Location: index.php");
        exit();
    }
}

// Helper function to get user details
function getUserDetails($user_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Helper function to get restaurant details
function getRestaurantDetails($restaurant_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM restaurants WHERE id = ?");
    $stmt->bind_param("i", $restaurant_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Helper function to generate order number
function generateOrderNumber() {
    return "ORD" . date("YmdHis") . rand(1000, 9999);
}

// Helper function to format currency
function formatCurrency($amount) {
    return "$" . number_format($amount, 2);
}
?>
