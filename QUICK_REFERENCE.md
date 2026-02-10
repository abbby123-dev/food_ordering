# FoodHub - Quick Reference Guide

Fast reference for common development tasks and code snippets.

## 🚀 Quick Start (5 Minutes)

1. **Run Database Setup**
   ```
   http://localhost/food_ordering/db_setup.php
   ```

2. **Login as Admin**
   - Email: `admin@fooddelivery.com`
   - Password: `admin123`

3. **Test Full Flow**
   - Create customer account → Browse Pizza Palace → Add items → Checkout

---

## 🔑 Common Code Snippets

### Protect Page with Login
```php
<?php
require_once '../config.php';
requireLogin();
// Page content here
?>
```

### Protect Page for Restaurant Only
```php
<?php
require_once '../config.php';
requireRestaurant();
// Only restaurant owners can access
?>
```

### Check User Type
```php
<?php
$type = getUserType();

if ($type === 'customer') {
    // Customer-specific code
} elseif ($type === 'restaurant') {
    // Restaurant-specific code
} elseif ($type === 'delivery_boy') {
    // Delivery-specific code
} elseif ($type === 'admin') {
    // Admin-specific code
}
?>
```

### Get Current User ID
```php
<?php
$user_id = $_SESSION['user_id']; // Always available if logged in
$user_details = getUserDetails($user_id);
echo $user_details['name'];
?>
```

### Query Database
```php
<?php
$sql = "SELECT * FROM restaurants WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$restaurant_id]);
$restaurants = $stmt->fetchAll();
?>
```

### Insert Record
```php
<?php
$sql = "INSERT INTO food_items (restaurant_id, name, price) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->execute([$restaurant_id, $name, $price]);
$id = $conn->lastInsertId();
?>
```

### Update Record
```php
<?php
$sql = "UPDATE orders SET status = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$status, $order_id]);
?>
```

### Delete Record
```php
<?php
$sql = "DELETE FROM cart WHERE id = ? AND customer_id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$item_id, $_SESSION['user_id']]);
?>
```

### Redirect User
```php
<?php
header("Location: dashboard.php");
exit;
?>
```

### Show Success Message
```php
<?php
if ($_GET['success']) {
    echo '<div class="alert alert-success">' . $_GET['message'] . '</div>';
}
?>
```

---

## 📋 HTML Form Templates

### Login Form
```html
<form method="POST">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
</form>
```

### Text Input
```html
<input type="text" name="field_name" class="form-control" placeholder="Enter text" required>
```

### Select Dropdown
```html
<select name="category" class="form-control" required>
    <option value="">Select Category</option>
    <option value="Pizza">Pizza</option>
    <option value="Burger">Burger</option>
</select>
```

### Textarea
```html
<textarea name="description" class="form-control" placeholder="Add description" required></textarea>
```

### Price Input
```html
<input type="number" name="price" class="form-control" placeholder="Price" step="0.01" required>
```

### Hidden Input (for restaurant_id)
```html
<input type="hidden" name="restaurant_id" value="<?php echo $_SESSION['restaurant_id'] ?? ''; ?>">
```

---

## 🎨 CSS Quick Classes

### Alert Boxes
```html
<div class="alert alert-success">Success message</div>
<div class="alert alert-danger">Error message</div>
<div class="alert alert-warning">Warning message</div>
<div class="alert alert-info">Info message</div>
```

### Buttons
```html
<button class="btn btn-primary">Primary Button</button>
<button class="btn btn-danger">Danger Button</button>
<button class="btn btn-success">Success Button</button>
<button class="btn btn-secondary">Secondary Button</button>
```

### Cards
```html
<div class="card">
    <div class="card-header">Card Title</div>
    <div class="card-body">Card content</div>
</div>
```

### Grid Layout
```html
<div class="row">
    <div class="col-md-4">Column 1</div>
    <div class="col-md-4">Column 2</div>
    <div class="col-md-4">Column 3</div>
</div>
```

### Status Badges
```html
<span class="badge badge-warning">Pending</span>
<span class="badge badge-info">Accepted</span>
<span class="badge badge-warning">Preparing</span>
<span class="badge badge-success">Ready</span>
<span class="badge badge-primary">Out for Delivery</span>
<span class="badge badge-dark">Delivered</span>
```

---

## 🔒 Security Checklist

### Before Every Query
```
✓ Use prepared statements with ?
✓ Never concatenate user input
✓ Validate user input on server side
✓ Escape output with htmlspecialchars()
```

### Before Using User Input
```php
$input = trim($_POST['field'] ?? '');
if (empty($input)) {
    throw new Exception("Field is required");
}
```

### Password Hashing
```php
// Hash password during registration
$hashed = password_hash($password, PASSWORD_BCRYPT);

// Verify password during login
if (password_verify($input_password, $hashed_password)) {
    // Password is correct
}
```

---

## 📊 Database Query Examples

### Get All Restaurants
```sql
SELECT * FROM restaurants WHERE active = 1 ORDER BY ratings DESC
```

### Get Restaurant Menu
```sql
SELECT * FROM food_items WHERE restaurant_id = ? AND available = 1
```

### Get Customer Orders
```sql
SELECT o.*, r.name as restaurant_name, COUNT(oi.id) as item_count
FROM orders o
JOIN restaurants r ON o.restaurant_id = r.id
LEFT JOIN order_items oi ON o.id = oi.order_id
WHERE o.customer_id = ?
GROUP BY o.id
ORDER BY o.created_at DESC
```

### Get Order Details
```sql
SELECT oi.*, f.name, f.price
FROM order_items oi
JOIN food_items f ON oi.food_item_id = f.id
WHERE oi.order_id = ?
```

### Get Orders for Restaurant
```sql
SELECT * FROM orders 
WHERE restaurant_id = ? 
ORDER BY FIELD(status, 'pending', 'accepted', 'preparing', 'ready', 'out_for_delivery')
```

### Get Delivery Boy Orders
```sql
SELECT * FROM orders 
WHERE delivery_boy_id = ? AND status IN ('out_for_delivery', 'delivered')
ORDER BY created_at DESC
```

### Get System Statistics
```sql
-- Total customers
SELECT COUNT(*) as total FROM users WHERE user_type = 'customer'

-- Total restaurants
SELECT COUNT(*) as total FROM users WHERE user_type = 'restaurant'

-- Total orders
SELECT COUNT(*) as total FROM orders

-- Total revenue
SELECT SUM(total_amount) as total FROM orders WHERE status = 'delivered'
```

---

## 🛠️ File Structure Patterns

### Page Template
```php
<?php
require_once '../config.php';
requireLogin();

// Process form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Validate input
        $field = trim($_POST['field'] ?? '');
        if (empty($field)) {
            throw new Exception("Field required");
        }
        
        // Process
        $sql = "INSERT INTO table (field) VALUES (?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$field]);
        
        $_SESSION['success'] = "Success!";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

// Fetch data for display
$sql = "SELECT * FROM table";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Page Title</title>
</head>
<body>
    <!-- Display alerts -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <!-- Display form -->
    <form method="POST">
        <input type="text" name="field" required>
        <button type="submit">Submit</button>
    </form>
    
    <!-- Display data -->
    <table>
        <tr>
            <th>Column</th>
        </tr>
        <?php foreach ($result as $row): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['field']); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
```

---

## 🔧 Common Tasks

### Add a New Page
1. Create file in appropriate module (customer/, restaurant/, etc.)
2. Add `<?php require_once '../config.php'; requireLogin(); ?>`
3. Add navigation link in header/sidebar
4. Test with appropriate user role

### Add a Form Field
1. Add input to HTML form
2. Add validation in PHP
3. Add to database query
4. Display feedback to user

### Add a Database Column
1. Create the column in db_setup.php
2. Update relevant queries
3. Update forms if user-editable
4. Test data persistence

### Fix a Bug
1. Check browser console (F12) for JS errors
2. Check server logs (XAMPP/logs)
3. Add debug statements: `echo "<pre>"; print_r($var); echo "</pre>";`
4. Check database directly (phpMyAdmin)
5. Verify SQL query with correct parameters

### Add Navigation
```html
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <a class="navbar-brand" href="/food_ordering/">FoodHub</a>
    <ul class="navbar-nav ml-auto">
        <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="../logout.php">Logout</a></li>
    </ul>
</nav>
```

---

## 📱 Mobile Responsive Tricks

### Make Responsive
```html
<meta name="viewport" content="width=device-width, initial-scale=1">
```

### Responsive Grid
```html
<div class="row">
    <div class="col-12 col-md-6 col-lg-4">Content</div>
</div>
```

### Hide on Mobile
```html
<div class="d-none d-md-block">Hidden on mobile</div>
```

### Show on Mobile Only
```html
<div class="d-md-none">Mobile only</div>
```

---

## 🐛 Debugging Essentials

### Print Variable
```php
<?php echo "<pre>"; print_r($variable); echo "</pre>"; ?>
```

### Check Session
```php
<?php echo "<pre>"; print_r($_SESSION); echo "</pre>"; ?>
```

### Check POST Data
```php
<?php if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<pre>"; print_r($_POST); echo "</pre>";
} ?>
```

### Check Database Connection
```php
<?php
try {
    $test = $conn->query("SELECT 1");
    echo "Database OK";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
```

### Log to File
```php
<?php error_log("Debug: " . print_r($var, true)); ?>
// Check: c:\xampp\apache\logs\error.log
```

---

## ✅ Pre-Deploy Checklist

```
□ Test all user roles (customer, restaurant, delivery, admin)
□ Test order creation and status updates
□ Test cart operations
□ Verify database backups
□ Enable error logging
□ Disable error display (display_errors = 0)
□ Set secure session timeout
□ Enable HTTPS
□ Test on different browsers
□ Test on mobile devices
□ Load test with concurrent users
□ Review all forms for validation
□ Check SQL injection protection (prepared statements)
□ Verify password hashing
□ Test payment flow
□ Set up monitoring/alerts
```

---

## 🎓 Learning Resources

- PHP Official Docs: https://www.php.net/docs.php
- MySQL Docs: https://dev.mysql.com/doc/
- Bootstrap Docs: https://getbootstrap.com/
- OWASP Security: https://owasp.org/

---

## 📞 Quick Support

**Common Error Messages:**

| Error | Solution |
|-------|----------|
| "Undefined variable" | Check variable is defined before use |
| "Database connection failed" | Verify MySQL running, check credentials |
| "Headers already sent" | No output before header() |
| "Call to undefined function" | Check function defined, file included |
| "Access denied for user" | Check database credentials in config.php |

---

**Remember: Test → Code → Test → Deploy**

Keep this guide open while developing! 🚀
