# FoodHub - Developer Guide

Reference documentation for developers maintaining and extending the FoodHub food delivery system.

## 📚 Architecture Overview

### System Architecture
```
┌─────────────────────────────────────────────────────────┐
│                   Frontend (HTML/CSS/JS)                │
├─────────────────────────────────────────────────────────┤
│                   PHP Application Logic                 │
│  (Customer/Restaurant/Delivery/Admin Modules)          │
├─────────────────────────────────────────────────────────┤
│                    config.php (Core)                    │
│  (Database Connection, Auth, Helpers)                  │
├─────────────────────────────────────────────────────────┤
│                    MySQL Database                       │
│  (9 Tables with Relationships)                         │
└─────────────────────────────────────────────────────────┘
```

### Module Structure
- **Customer Module**: Browse, order, track delivery
- **Restaurant Module**: Menu management, order processing
- **Delivery Module**: Order delivery and tracking
- **Admin Module**: System management and analytics

---

## 🗄️ Database Schema

### Users Table
```sql
users (
  id INT PRIMARY KEY,
  name VARCHAR(100),
  email VARCHAR(100) UNIQUE,
  password VARCHAR(255),
  user_type ENUM('customer', 'restaurant', 'delivery_boy', 'admin'),
  phone VARCHAR(20),
  address TEXT,
  created_at TIMESTAMP
)
```

**Indexes:** email (for login lookup)

### Restaurants Table
```sql
restaurants (
  id INT PRIMARY KEY,
  user_id INT FOREIGN KEY → users,
  name VARCHAR(100),
  description TEXT,
  cuisine_type VARCHAR(50),
  ratings DECIMAL(3,2),
  delivery_charge INT,
  delivery_time INT,
  active BOOLEAN,
  created_at TIMESTAMP
)
```

**Relationships:** One restaurant per user_id

### Food Items Table
```sql
food_items (
  id INT PRIMARY KEY,
  restaurant_id INT FOREIGN KEY → restaurants,
  name VARCHAR(100),
  category VARCHAR(50),
  description TEXT,
  price DECIMAL(8,2),
  available BOOLEAN,
  created_at TIMESTAMP
)
```

**Indexes:** restaurant_id (for menu queries)

### Orders Table
```sql
orders (
  id INT PRIMARY KEY,
  order_number VARCHAR(50) UNIQUE,
  customer_id INT FOREIGN KEY → users,
  restaurant_id INT FOREIGN KEY → restaurants,
  delivery_boy_id INT FOREIGN KEY → users (nullable),
  total_amount DECIMAL(10,2),
  delivery_charge DECIMAL(8,2),
  delivery_address TEXT,
  status ENUM('pending', 'accepted', 'preparing', 'ready', 'out_for_delivery', 'delivered'),
  payment_method VARCHAR(50),
  estimated_delivery_time DATETIME,
  created_at TIMESTAMP,
  updated_at TIMESTAMP
)
```

**Indexes:** 
- customer_id (for customer orders)
- restaurant_id (for restaurant orders)
- delivery_boy_id (for delivery assignments)
- status (for filtering)

### Order Items Table
```sql
order_items (
  id INT PRIMARY KEY,
  order_id INT FOREIGN KEY → orders,
  food_item_id INT FOREIGN KEY → food_items,
  quantity INT,
  price DECIMAL(8,2),
  subtotal DECIMAL(10,2)
)
```

### Cart Table
```sql
cart (
  id INT PRIMARY KEY,
  customer_id INT FOREIGN KEY → users,
  restaurant_id INT FOREIGN KEY → restaurants,
  food_item_id INT FOREIGN KEY → food_items,
  quantity INT,
  added_at TIMESTAMP
)
```

**Indexes:** customer_id (for retrieving cart)

### Order Tracking Table
```sql
order_tracking (
  id INT PRIMARY KEY,
  order_id INT FOREIGN KEY → orders,
  status VARCHAR(50),
  latitude DECIMAL(10,8),
  longitude DECIMAL(11,8),
  timestamp TIMESTAMP
)
```

### Reviews Table
```sql
reviews (
  id INT PRIMARY KEY,
  order_id INT FOREIGN KEY → orders,
  customer_id INT FOREIGN KEY → users,
  restaurant_id INT FOREIGN KEY → restaurants,
  rating INT (1-5),
  comment TEXT,
  created_at TIMESTAMP
)
```

---

## 🔐 Core Helper Functions (config.php)

### Authentication Functions

#### `isLoggedIn()`
```php
// Check if user is authenticated
if (!isLoggedIn()) {
    header("Location: /food_ordering/login.php");
}
```

#### `getUserType()`
```php
// Get current user's type
$type = getUserType(); // Returns: 'customer', 'restaurant', 'delivery_boy', 'admin'
```

#### `requireLogin()`
```php
// Force login required (used at top of protected pages)
requireLogin(); // Dies and redirects if not logged in
```

#### `requireRestaurant()`
```php
// Ensure only restaurant owners can access
requireRestaurant(); // Dies if not restaurant user type
```

#### `requireDeliveryBoy()`
```php
// Ensure only delivery boys can access
requireDeliveryBoy();
```

#### `requireAdmin()`
```php
// Ensure only admins can access
requireAdmin();
```

### Utility Functions

#### `formatCurrency($amount)`
```php
echo formatCurrency(1500); // Output: Rs. 1,500.00
```

#### `generateOrderNumber()`
```php
$order_num = generateOrderNumber(); // ORD-1704067200-ABC123
```

#### `getUserDetails($user_id)`
```php
$user = getUserDetails(1);
echo $user['name']; // Get user by ID
```

#### `getRestaurantDetails($restaurant_id)`
```php
$rest = getRestaurantDetails(1);
echo $rest['name']; // Get restaurant info
```

---

## 🔄 Common Workflows

### Adding a New Food Item (Restaurant)

**File:** `restaurant/manage_menu.php`

```php
if ($_POST['action'] === 'add_item') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $restaurant_id = $_SESSION['restaurant_id'];
    
    $sql = "INSERT INTO food_items (restaurant_id, name, price, category, description, available)
            VALUES (?, ?, ?, ?, ?, 1)";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([$restaurant_id, $name, $price, $category, $description]);
}
```

### Creating an Order (Checkout)

**File:** `customer/checkout.php`

```php
// 1. Create order
$order_number = generateOrderNumber();
$total = $_POST['total'];
$delivery_charge = 50; // From restaurant
$delivery_address = $_POST['address'];
$payment = $_POST['payment'];

$sql = "INSERT INTO orders (order_number, customer_id, restaurant_id, total_amount, 
        delivery_charge, delivery_address, status, payment_method, created_at)
        VALUES (?, ?, ?, ?, ?, ?, 'pending', ?, NOW())";

$stmt = $conn->prepare($sql);
$stmt->execute([$order_number, $_SESSION['user_id'], $restaurant_id, $total, 
                $delivery_charge, $delivery_address, $payment]);

$order_id = $conn->lastInsertId();

// 2. Add order items from cart
$cart_sql = "SELECT * FROM cart WHERE customer_id = ? AND restaurant_id = ?";
$cart_stmt = $conn->prepare($cart_sql);
$cart_stmt->execute([$_SESSION['user_id'], $restaurant_id]);

foreach ($cart_stmt as $item) {
    $item_sql = "INSERT INTO order_items (order_id, food_item_id, quantity, subtotal)
                 VALUES (?, ?, ?, ?)";
    $item_stmt = $conn->prepare($item_sql);
    $item_stmt->execute([$order_id, $item['food_item_id'], $item['quantity'], 
                         $item['quantity'] * $item['price']]);
}

// 3. Clear cart
$clear_sql = "DELETE FROM cart WHERE customer_id = ? AND restaurant_id = ?";
$clear_stmt = $conn->prepare($clear_sql);
$clear_stmt->execute([$_SESSION['user_id'], $restaurant_id]);
```

### Updating Order Status

**File:** `restaurant/manage_orders.php` (to be created)

```php
if ($_POST['action'] === 'update_status') {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status']; // 'accepted', 'preparing', 'ready'
    
    $sql = "UPDATE orders SET status = ?, updated_at = NOW() WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$new_status, $order_id]);
    
    // Add tracking record
    $track_sql = "INSERT INTO order_tracking (order_id, status, timestamp) 
                  VALUES (?, ?, NOW())";
    $track_stmt = $conn->prepare($track_sql);
    $track_stmt->execute([$order_id, $new_status]);
}
```

---

## 🎨 Frontend Standards

### HTML Structure
```php
<?php require_once '../config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Page Title</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="path/to/bootstrap.css">
</head>
<body>
    <!-- Header/Navigation -->
    <!-- Main Content -->
    <!-- Footer -->
    <script src="path/to/bootstrap.js"></script>
</body>
</html>
```

### CSS Color Scheme
```css
/* Primary Colors */
--primary: #667eea;      /* Purple */
--secondary: #ff6b6b;    /* Red */
--success: #51cf66;      /* Green */
--warning: #ffd43b;      /* Yellow */
--danger: #ff6b6b;       /* Red */
--dark: #212529;         /* Dark Gray */
--light: #f8f9fa;        /* Light Gray */
```

### Status Badge Colors
```css
.badge-pending { background-color: #ffc107; }      /* Yellow */
.badge-accepted { background-color: #17a2b8; }    /* Cyan */
.badge-preparing { background-color: #fd7e14; }   /* Orange */
.badge-ready { background-color: #28a745; }       /* Green */
.badge-out_for_delivery { background-color: #667eea; } /* Blue */
.badge-delivered { background-color: #20c997; }   /* Teal */
```

### Form Input Class
```php
<input type="text" class="form-control" name="field_name" placeholder="Placeholder" required>
```

---

## 🔌 Form Submission Pattern

### POST Handler Pattern
```php
<?php
require_once '../config.php';
requireLogin();

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Validate input
        $name = trim($_POST['name'] ?? '');
        if (empty($name)) {
            throw new Exception("Name is required");
        }
        
        // Process data
        $sql = "INSERT INTO table (name) VALUES (?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$name]);
        
        $response['success'] = true;
        $response['message'] = "Created successfully";
        
    } catch (Exception $e) {
        $response['message'] = $e->getMessage();
    }
}

// Redirect on success
if ($response['success']) {
    $_SESSION['success'] = $response['message'];
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>
```

---

## 🚀 API Endpoints (Future)

Planned REST API structure:

```
GET  /api/restaurants                  - List restaurants
GET  /api/restaurants/{id}             - Restaurant details
GET  /api/restaurants/{id}/menu        - Restaurant menu

POST /api/cart/add                     - Add to cart
GET  /api/cart                         - Get cart
DELETE /api/cart/{item_id}             - Remove from cart

POST /api/orders                       - Create order
GET  /api/orders/{id}                  - Get order details
GET  /api/orders/{id}/tracking         - Track order

POST /api/orders/{id}/update-status    - Update order status

GET  /api/user/profile                 - User details
PUT  /api/user/profile                 - Update profile

GET  /api/restaurants/{id}/orders      - Restaurant's orders (auth required)
```

---

## 🧪 Testing Checklist

### Unit Tests
- [ ] Order number generation is unique
- [ ] Currency formatting works correctly
- [ ] Password hashing/verification secure
- [ ] User type validation working
- [ ] Access control blocking unauthorized users

### Integration Tests
- [ ] Complete order workflow (browse → cart → checkout → confirm)
- [ ] Cart persistence across pages
- [ ] Order status updates correctly
- [ ] Multiple restaurants support
- [ ] Admin statistics accurate

### Security Tests
- [ ] SQL injection prevention (prepared statements)
- [ ] XSS prevention (input sanitization)
- [ ] CSRF tokens (add to POST forms)
- [ ] Session hijacking prevention
- [ ] Password requirements enforced

---

## 🐛 Debugging Commands

### Check Database Connection
```php
try {
    $result = $conn->query("SELECT 1");
    echo "Database connected";
} catch (Exception $e) {
    echo "Connection failed: " . $e->getMessage();
}
```

### View User Session
```php
echo "<pre>";
print_r($_SESSION);
echo "</pre>";
```

### Log Errors
```php
error_log("Debug message", 0);
error_log("Error: " . $e->getMessage(), 0);
```

### Check Query Results
```php
$sql = "SELECT * FROM users";
$result = $conn->query($sql);
echo "Found " . count($result) . " users";
```

---

## 📦 Deployment Checklist

- [ ] Set `$host`, `$db`, `$user`, `$pass` in config.php
- [ ] Set `ini_set('display_errors', 0)` for production
- [ ] Enable HTTPS (SSL certificate)
- [ ] Set proper file permissions (644 for files, 755 for folders)
- [ ] Set up database backups
- [ ] Enable error logging instead of display
- [ ] Test all authentication flows
- [ ] Test payment processing
- [ ] Load test with multiple concurrent users
- [ ] Security audit for SQL injection/XSS
- [ ] Set session timeout values
- [ ] Set password reset mechanism
- [ ] Set up email notification service

---

## 🔮 Future Enhancement Ideas

### Phase 2 Features
1. **Real-time Updates**
   - WebSocket for live order updates
   - Live delivery tracking on map

2. **Advanced Search**
   - Full-text search on restaurants/food items
   - Filters by cuisine, price range, delivery time
   - Sorting options

3. **Loyalty Program**
   - Points system
   - Referral bonuses
   - VIP tiers

4. **Payment Gateway**
   - Stripe integration
   - PayPal integration
   - Wallet system

5. **Notifications**
   - Email notifications
   - SMS alerts
   - Push notifications (mobile)

6. **Analytics**
   - Customer behavior tracking
   - Restaurant performance metrics
   - Delivery analytics

### Phase 3 Features
1. Mobile app (React Native)
2. Marketplace (Third-party delivery partners)
3. Subscription plans
4. API for third-party integrations
5. AI-based recommendations
6. Advanced fraud detection

---

## 📞 Troubleshooting Guide

### Issue: "Database connection failed"
**Solution:**
- Check MySQL is running
- Verify host/user/password in config.php
- Check database exists

### Issue: "Login loop / Redirect to login"
**Solution:**
- Clear session: `session_destroy()`
- Check session.save_path directory exists
- Verify user_type in database

### Issue: "Order not created"
**Solution:**
- Check cart has items
- Verify restaurant_id matches
- Check order table for insert errors
- Look at error logs

### Issue: "Cart items disappear"
**Solution:**
- Verify cart table exists
- Check customer_id in cart matches session
- Ensure delete query not triggered
- Check database for data retention

---

## 📖 Code Comments Convention

```php
// Single line comment for brief explanations

/**
 * Function description
 * 
 * @param Type $param Description
 * @return Type Description
 */
function myFunction($param) {
    // Implementation
}

// TODO: Future enhancement
// FIXME: Known issue that needs fixing
// NOTE: Important information to remember
```

---

## 🎯 Performance Optimization Tips

1. **Database**
   - Add indexes for frequently queried columns
   - Use LIMIT in pagination
   - Cache frequently accessed data

2. **PHP**
   - Use prepared statements (prevents SQL injection)
   - Cache database connections
   - Minimize file includes

3. **Frontend**
   - Minimize CSS/JavaScript
   - Compress images
   - Lazy load content

4. **General**
   - Enable query caching
   - Use CDN for static assets
   - Implement rate limiting

---

## ✅ Development Standards

1. **Variable Naming**
   - Use camelCase for PHP variables: `$userName`
   - Use snake_case for database columns: `user_name`
   - Use UPPERCASE for constants: `DB_HOST`

2. **Code Style**
   - 4 spaces for indentation (no tabs)
   - Braces on same line: `if ($x) {`
   - Always use prepared statements for queries

3. **Error Handling**
   - Wrap database operations in try-catch
   - Log errors to file instead of displaying
   - Show user-friendly error messages

4. **Security**
   - Always validate user input
   - Use prepared statements
   - Hash passwords with PASSWORD_BCRYPT
   - Sanitize output with htmlspecialchars()

---

**Happy Coding! 🚀**

For questions or improvements, refer to the README.md and TESTING_GUIDE.md files.
