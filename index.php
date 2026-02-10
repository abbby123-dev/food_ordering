<?php
include 'config.php';

// Check if user is logged in and redirect to appropriate dashboard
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodHub - Order Food Online</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            background: #f5f7f6;
        }

        header {
            background: linear-gradient(135deg, #1b5e20 0%, #2e7d32 100%);
            color: white;
            padding: 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.15);
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav-links {
            display: flex;
            gap: 1.5rem;
            list-style: none;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            transition: opacity 0.3s;
            font-weight: 500;
        }

        .nav-links a:hover {
            opacity: 0.8;
        }

        .hero {
            background: linear-gradient(135deg, #1b5e20 0%, #2e7d32 100%);
            color: white;
            padding: 6rem 2rem;
            text-align: center;
            margin-bottom: 3rem;
        }

        .hero h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }

        .cta-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }

        .btn {
            padding: 1rem 2rem;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 1rem;
            display: inline-block;
        }

        .btn-primary {
            background: #ffd700;
            color: #1b5e20;
            font-weight: bold;
        }

        .btn-primary:hover {
            background: #ffed4e;
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(255, 215, 0, 0.3);
        }

        .btn-secondary {
            background: transparent;
            color: white;
            border: 2px solid #ffd700;
        }

        .btn-secondary:hover {
            background: #ffd700;
            color: #1b5e20;
        }

        .banner-section {
            background: white;
            padding: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }

        .banner-container {
            max-width: 1200px;
            margin: 0 auto;
            overflow: hidden;
            border-radius: 10px;
        }

        .banner-image {
            width: 100%;
            height: auto;
            display: block;
            max-height: 400px;
            object-fit: cover;
        }

        .how-it-works {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .step-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            position: relative;
        }

        .step-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }

        .step-number {
            position: absolute;
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 40px;
            height: 40px;
            background: #ffd700;
            color: #1b5e20;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .step-icon {
            font-size: 2.5rem;
            color: #2e7d32;
            margin-bottom: 1rem;
            margin-top: 1rem;
        }

        .step-card h3 {
            color: #1b5e20;
            margin-bottom: 0.5rem;
        }

        .step-card p {
            color: #666;
            font-size: 0.95rem;
        }

        .testimonials {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .testimonial-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-left: 4px solid #ffd700;
            transition: transform 0.3s;
        }

        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }

        .stars {
            color: #ffd700;
            font-size: 1.2rem;
            margin-bottom: 1rem;
            letter-spacing: 2px;
        }

        .testimonial-text {
            color: #555;
            font-style: italic;
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .author-avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #1b5e20 0%, #2e7d32 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.1rem;
        }

        .author-name {
            color: #333;
            font-weight: bold;
            margin: 0;
        }

        .author-city {
            color: #999;
            font-size: 0.9rem;
            margin: 0;
        }

        .newsletter-section {
            background: linear-gradient(135deg, rgba(27, 94, 32, 0.1) 0%, rgba(46, 125, 50, 0.1) 100%);
            padding: 3rem 2rem;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 3rem;
            border: 2px solid #ffd700;
        }

        .newsletter-section p {
            font-size: 1.1rem;
            color: #333;
            margin-bottom: 2rem;
        }

        .newsletter-form {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
            max-width: 500px;
            margin: 0 auto;
        }

        .newsletter-form input {
            flex: 1;
            min-width: 250px;
            padding: 1rem;
            border: 2px solid #2e7d32;
            border-radius: 5px;
            font-size: 1rem;
            outline: none;
            transition: border-color 0.3s;
        }

        .newsletter-form input:focus {
            border-color: #ffd700;
        }

        .newsletter-form input::placeholder {
            color: #999;
        }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .section-title {
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #333;
            text-align: center;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .feature-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }

        .feature-ico2e7d32
            font-size: 3rem;
            color: #ff6b6b;
            margin-bottom: 1rem;
        }

        .feature-title {
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
        }

        .feature-desc {
            color: #666;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .stat-number {
            font-size:d700rem;
            font-weight: bold;
            color: #ff6b6b;
        }

        .stat-label {
            color: #666;
            margin-top: 0.5rem;
        }

        .food-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .food-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
        }

        .food-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }

        .food-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
        }

        .food-info {
            padding: 1.5rem;
        }

        .food-card h3 {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .food-card .cuisine {
            color: #999;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .food-card .price {
            color: #2e7d32;
            font-weight: bold;
            font-size: 1.1rem;
            margin: 0;
        }

        footer {
            background: #2c3e50;
            color: white;
            padding: 3rem 2rem;
            margin-top: 3rem;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .footer-section h3 {
            margin-bottom: 1rem;
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section a {
            color: #bdc3c7;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-section a:hover {
            color: #ffd700;
        }

        .footer-bottom {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #34495e;
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2rem;
            }

            .cta-buttons {
                flex-direction: column;
            }

            .section-title {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <div class="logo">
                <i class="fas fa-utensils"></i> FoodHub
            </div>
            <ul class="nav-links">
                <li><a href="#features">Features</a></li>
                <li><a href="#stats">Stats</a></li>
                <li><a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero">
        <h1>Welcome to FoodHub</h1>
        <p>Order delicious food from your favorite restaurants and get it delivered to your doorstep!</p>
        <div class="cta-buttons">
            <a href="login.php" class="btn btn-primary"><i class="fas fa-shopping-cart"></i> Order Now</a>
            <a href="#features" class="btn btn-secondary"><i class="fas fa-arrow-down"></i> Learn More</a>
        </div>
    </section>

    <div class="banner-section">
        <div class="banner-container">
            <img src="https://via.placeholder.com/1200x300?text=FoodHub+Banner+Logo" alt="FoodHub Banner" class="banner-image">
        </div>
    </div>

    <div class="container">
        <h2 class="section-title" id="features">Why Choose FoodHub?</h2>

        <div class="features">
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-utensils"></i></div>
                <div class="feature-title">500+ Restaurants</div>
                <div class="feature-desc">Choose from hundreds of restaurants offering diverse cuisines</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-rocket"></i></div>
                <div class="feature-title">Fast Delivery</div>
                <div class="feature-desc">Get your food delivered in 30-45 minutes, hot and fresh</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                <div class="feature-title">Safe & Secure</div>
                <div class="feature-desc">Your orders and payments are protected with latest security</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-star"></i></div>
                <div class="feature-title">Best Rated</div>
                <div class="feature-desc">4.8/5 rating based on thousands of customer reviews</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-credit-card"></i></div>
                <div class="feature-title">Easy Payment</div>
                <div class="feature-desc">Multiple payment options - Cash, Card, or Online</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-headset"></i></div>
                <div class="feature-title">24/7 Support</div>
                <div class="feature-desc">Round-the-clock customer service to help you anytime</div>
            </div>
        </div>

        <h2 class="section-title">Featured Dishes</h2>

        <div class="food-grid">
            <div class="food-card">
                <img src="https://via.placeholder.com/300x200?text=Pizza+Margherita" alt="Delicious Pizza">
                <div class="food-info">
                    <h3>Pizza Margherita</h3>
                    <p class="cuisine">Italian</p>
                    <p class="price">Ksh 800</p>
                </div>
            </div>
            <div class="food-card">
                <img src="https://via.placeholder.com/300x200?text=Beef+Burger" alt="Tasty Burger">
                <div class="food-info">
                    <h3>Beef Burger</h3>
                    <p class="cuisine">American</p>
                    <p class="price">Ksh 600</p>
                </div>
            </div>
            <div class="food-card">
                <img src="https://via.placeholder.com/300x200?text=Chicken+Biryani" alt="Fragrant Biryani">
                <div class="food-info">
                    <h3>Chicken Biryani</h3>
                    <p class="cuisine">Indian</p>
                    <p class="price">Ksh 750</p>
                </div>
            </div>
            <div class="food-card">
                <img src="https://via.placeholder.com/300x200?text=Salmon+Sushi" alt="Fresh Sushi">
                <div class="food-info">
                    <h3>Salmon Sushi</h3>
                    <p class="cuisine">Japanese</p>
                    <p class="price">Ksh 1200</p>
                </div>
            </div>
            <div class="food-card">
                <img src="https://via.placeholder.com/300x200?text=Carbonara+Pasta" alt="Creamy Pasta">
                <div class="food-info">
                    <h3>Carbonara Pasta</h3>
                    <p class="cuisine">Italian</p>
                    <p class="price">Ksh 700</p>
                </div>
            </div>
            <div class="food-card">
                <img src="https://via.placeholder.com/300x200?text=Grilled+Chicken" alt="Grilled Chicken">
                <div class="food-info">
                    <h3>Grilled Chicken</h3>
                    <p class="cuisine">African</p>
                    <p class="price">Ksh 650</p>
                </div>
            </div>
        </div>

        <h2 class="section-title" id="stats">FoodHub by the Numbers</h2>

        <div class="stats">
            <div class="stat-card">
                <div class="stat-number">500+</div>
                <div class="stat-label">Partner Restaurants</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">10,000+</div>
                <div class="stat-label">Food Items</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">50,000+</div>
                <div class="stat-label">Happy Customers</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">4.8⭐</div>
                <div class="stat-label">Average Rating</div>
            </div>
        </div>

        <h2 class="section-title">How FoodHub Works</h2>

        <div class="how-it-works">
            <div class="step-card">
                <div class="step-number">1</div>
                <div class="step-icon"><i class="fas fa-search"></i></div>
                <h3>Browse Restaurants</h3>
                <p>Find your favorite restaurants and explore their menus</p>
            </div>
            <div class="step-card">
                <div class="step-number">2</div>
                <div class="step-icon"><i class="fas fa-shopping-basket"></i></div>
                <h3>Add to Cart</h3>
                <p>Select delicious items and add them to your cart</p>
            </div>
            <div class="step-card">
                <div class="step-number">3</div>
                <div class="step-icon"><i class="fas fa-credit-card"></i></div>
                <h3>Check Out</h3>
                <p>Proceed to checkout with secure payment options</p>
            </div>
            <div class="step-card">
                <div class="step-number">4</div>
                <div class="step-icon"><i class="fas fa-truck"></i></div>
                <h3>Fast Delivery</h3>
                <p>Track your order and receive hot, fresh food</p>
            </div>
        </div>

        <h2 class="section-title">What Our Customers Say</h2>

        <div class="testimonials">
            <div class="testimonial-card">
                <div class="stars">★★★★★</div>
                <p class="testimonial-text">"FoodHub makes ordering food so easy! The delivery is always fast and the food is always fresh. Highly recommended!"</p>
                <div class="testimonial-author">
                    <div class="author-avatar">JM</div>
                    <div>
                        <p class="author-name">John Mwangi</p>
                        <p class="author-city">Nairobi</p>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="stars">★★★★★</div>
                <p class="testimonial-text">"Best food delivery app I've used. Great variety of restaurants and reasonable prices. I order every week!"</p>
                <div class="testimonial-author">
                    <div class="author-avatar">SK</div>
                    <div>
                        <p class="author-name">Sarah Kipchoge</p>
                        <p class="author-city">Kisumu</p>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="stars">★★★★★</div>
                <p class="testimonial-text">"Amazing service! The customer support team is very helpful and responsive. FoodHub is my go-to for food delivery."</p>
                <div class="testimonial-author">
                    <div class="author-avatar">AK</div>
                    <div>
                        <p class="author-name">Ahmed Karanja</p>
                        <p class="author-city">Mombasa</p>
                    </div>
                </div>
            </div>
        </div>

        <h2 class="section-title">Subscribe to Our Newsletter</h2>

        <div class="newsletter-section">
            <p>Get exclusive offers and updates delivered to your inbox</p>
            <form class="newsletter-form">
                <input type="email" placeholder="Enter your email address" required>
                <button type="submit" class="btn btn-primary"><i class="fas fa-envelope"></i> Subscribe</button>
            </form>
        </div>

        <div style="text-align: center; background: linear-gradient(135deg, #1b5e20 0%, #2e7d32 100%); color: white; padding: 4rem 2rem; border-radius: 10px; margin-bottom: 3rem; margin-top: 3rem;">
            <h2 style="font-size: 2rem; margin-bottom: 1rem;">Ready to Order?</h2>
            <p style="margin-bottom: 2rem;">Sign up now and get started with amazing food delivery!</p>
            <a href="login.php" class="btn btn-primary"><i class="fas fa-sign-up-alt"></i> Get Started Free</a>
        </div>
    </div>

    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>About FoodHub</h3>
                <p>FoodHub is your trusted online food delivery partner, delivering delicious meals right to your doorstep.</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Contact Us</h3>
                <ul>
                    <li><a href="mailto:info@foodhub.com">info@foodhub.com</a></li>
                    <li><a href="tel:+1234567890">+1 (234) 567-890</a></li>
                    <li>123 Food Street, City, Country</li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Follow Us</h3>
                <ul>
                    <li><a href="#"><i class="fab fa-facebook"></i> Facebook</a></li>
                    <li><a href="#"><i class="fab fa-twitter"></i> Twitter</a></li>
                    <li><a href="#"><i class="fab fa-instagram"></i> Instagram</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 FoodHub. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
