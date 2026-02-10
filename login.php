<?php
include 'config.php';

// If user is already logged in, redirect to appropriate page
if (isLoggedIn()) {
    $user_type = $_SESSION['user_type'];
    if ($user_type === 'admin') {
        header("Location: admin/dashboard.php");
    } elseif ($user_type === 'restaurant') {
        header("Location: restaurant/dashboard.php");
    } elseif ($user_type === 'delivery_boy') {
        header("Location: delivery/dashboard.php");
    } else {
        header("Location: customer/dashboard.php");
    }
    exit();
}

$error = '';
$success = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['login'])) {
        $email = trim($_POST['email']);
        $password = $_POST['password'];

        // Validate inputs
        if (empty($email) || empty($password)) {
            $error = "Email and password are required";
        } else {
            // Check user in database
            $stmt = $conn->prepare("SELECT id, name, password, user_type FROM users WHERE email = ? AND status = 'active'");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();
                if (password_verify($password, $user['password'])) {
                    // Login successful
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_type'] = $user['user_type'];
                    $_SESSION['email'] = $email;

                    // Redirect based on user type
                    if ($user['user_type'] === 'admin') {
                        header("Location: admin/dashboard.php");
                    } elseif ($user['user_type'] === 'restaurant') {
                        header("Location: restaurant/dashboard.php");
                    } elseif ($user['user_type'] === 'delivery_boy') {
                        header("Location: delivery/dashboard.php");
                    } else {
                        header("Location: customer/dashboard.php");
                    }
                    exit();
                } else {
                    $error = "Invalid password";
                }
            } else {
                $error = "User not found";
            }
        }
        $stmt->close();
    }
}

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['register'])) {
        $name = trim($_POST['reg_name']);
        $email = trim($_POST['reg_email']);
        $password = $_POST['reg_password'];
        $confirm_password = $_POST['reg_confirm_password'];
        $phone = trim($_POST['reg_phone']);
        $address = trim($_POST['reg_address']);
        $user_type = $_POST['user_type'] ?? 'customer';

        // Validate inputs
        if (empty($name) || empty($email) || empty($password) || empty($phone)) {
            $error = "All fields are required";
        } elseif ($password !== $confirm_password) {
            $error = "Passwords do not match";
        } elseif (strlen($password) < 6) {
            $error = "Password must be at least 6 characters";
        } else {
            // Check if email already exists
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $error = "Email already exists";
            } else {
                // Hash password
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);

                // Insert user into database
                $stmt = $conn->prepare("INSERT INTO users (name, email, password, phone, address, user_type) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("ssssss", $name, $email, $hashed_password, $phone, $address, $user_type);

                if ($stmt->execute()) {
                    $success = "Registration successful! Please login with your credentials.";
                    // Clear form
                    $_POST = [];
                } else {
                    $error = "Registration failed. Please try again.";
                }
            }
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Register - FoodHub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            max-width: 900px;
            width: 100%;
        }

        .form-wrapper {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }

        .form-wrapper h2 {
            margin-bottom: 1.5rem;
            color: #333;
            text-align: center;
        }

        .form-group {
            margin-bottom: 1.2rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 500;
        }

        input, select {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
        }

        .alert {
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        button {
            width: 100%;
            padding: 0.8rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.3s;
        }

        button:hover {
            transform: translateY(-2px);
        }

        .toggle-link {
            text-align: center;
            margin-top: 1rem;
            font-size: 0.9rem;
        }

        .toggle-link a {
            color: #667eea;
            text-decoration: none;
            cursor: pointer;
            font-weight: bold;
        }

        .toggle-link a:hover {
            text-decoration: underline;
        }

        .hidden {
            display: none;
        }

        #loginForm.hidden, #registerForm:not(.hidden) {
            display: none;
        }

        @media (max-width: 768px) {
            .container {
                grid-template-columns: 1fr;
            }
        }

        .back-link {
            display: inline-block;
            margin-bottom: 1rem;
            color: white;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <a href="index.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Home</a>

    <div class="container">
        <!-- Login Form -->
        <div class="form-wrapper" id="loginForm">
            <h2><i class="fas fa-sign-in-alt"></i> Login</h2>

            <?php if ($error && strpos($_POST['login'] ?? '', 'login') !== false): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit" name="login" value="1">Login</button>

                <div class="toggle-link">
                    Don't have an account? <a onclick="toggleForms()">Register here</a>
                </div>
            </form>

            <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #ddd; font-size: 0.85rem; color: #666;">
                <strong>Demo Credentials:</strong><br>
                Email: admin@fooddelivery.com<br>
                Password: admin123
            </div>
        </div>

        <!-- Registration Form -->
        <div class="form-wrapper hidden" id="registerForm">
            <h2><i class="fas fa-user-plus"></i> Register</h2>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <?php if ($error && strpos($_POST['register'] ?? '', 'register') !== false): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="reg_name">Full Name</label>
                    <input type="text" id="reg_name" name="reg_name" required value="<?php echo htmlspecialchars($_POST['reg_name'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="reg_email">Email Address</label>
                    <input type="email" id="reg_email" name="reg_email" required value="<?php echo htmlspecialchars($_POST['reg_email'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="reg_phone">Phone Number</label>
                    <input type="tel" id="reg_phone" name="reg_phone" required value="<?php echo htmlspecialchars($_POST['reg_phone'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="reg_address">Address</label>
                    <input type="text" id="reg_address" name="reg_address" placeholder="Optional" value="<?php echo htmlspecialchars($_POST['reg_address'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="user_type">Register as</label>
                    <select id="user_type" name="user_type">
                        <option value="customer" selected>Customer</option>
                        <option value="restaurant">Restaurant Owner</option>
                        <option value="delivery_boy">Delivery Boy</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="reg_password">Password</label>
                    <input type="password" id="reg_password" name="reg_password" required>
                </div>

                <div class="form-group">
                    <label for="reg_confirm_password">Confirm Password</label>
                    <input type="password" id="reg_confirm_password" name="reg_confirm_password" required>
                </div>

                <button type="submit" name="register" value="1">Register</button>

                <div class="toggle-link">
                    Already have an account? <a onclick="toggleForms()">Login here</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleForms() {
            const loginForm = document.getElementById('loginForm');
            const registerForm = document.getElementById('registerForm');
            
            loginForm.classList.toggle('hidden');
            registerForm.classList.toggle('hidden');
        }
    </script>
</body>
</html>
