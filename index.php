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
            background: #f8f9fa;
        }

        /* Header & Navigation */
        header {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            color: white;
            padding: 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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
            gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            transition: opacity 0.3s;
        }

        .nav-links a:hover {
            opacity: 0.8;
        }

        .cart-icon {
            position: relative;
            cursor: pointer;
            font-size: 1.5rem;
            transition: transform 0.3s;
        }

        .cart-icon:hover {
            transform: scale(1.1);
        }

        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #ff4757;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: bold;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 4rem 2rem;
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

        .search-box {
            max-width: 500px;
            margin: 0 auto;
            display: flex;
            gap: 0.5rem;
        }

        .search-box input {
            flex: 1;
            padding: 0.8rem 1rem;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
        }

        .search-box button {
            padding: 0.8rem 1.5rem;
            background: #ff6b6b;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }

        .search-box button:hover {
            background: #ff5252;
        }

        /* Categories */
        .categories {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
            overflow-x: auto;
            display: flex;
            gap: 1rem;
        }

        .category-btn {
            padding: 0.7rem 1.5rem;
            border: 2px solid #ddd;
            background: white;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s;
            white-space: nowrap;
            font-weight: 500;
        }

        .category-btn:hover,
        .category-btn.active {
            background: #ff6b6b;
            color: white;
            border-color: #ff6b6b;
        }

        /* Main Content */
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .section-title {
            font-size: 2rem;
            margin-bottom: 2rem;
            color: #333;
        }

        /* Food Grid */
        .food-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .food-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
        }

        .food-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 25px rgba(0,0,0,0.15);
        }

        .food-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: #e9ecef;
        }

        .food-info {
            padding: 1.5rem;
        }

        .food-name {
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .food-description {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .food-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .food-price {
            font-size: 1.3rem;
            font-weight: bold;
            color: #ff6b6b;
        }

        .rating {
            display: flex;
            gap: 0.3rem;
            align-items: center;
            color: #ffc107;
        }

        .add-to-cart-btn {
            padding: 0.6rem 1rem;
            background: #ff6b6b;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }

        .add-to-cart-btn:hover {
            background: #ff5252;
        }

        .quick-stats {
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
            font-size: 2.5rem;
            font-weight: bold;
            color: #ff6b6b;
        }

        .stat-label {
            color: #666;
            margin-top: 0.5rem;
        }

        /* Footer */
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

        .footer-section ul li {
            margin-bottom: 0.5rem;
        }

        .footer-section a {
            color: #bdc3c7;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-section a:hover {
            color: #ff6b6b;
        }

        .footer-bottom {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #34495e;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }

            .hero h1 {
                font-size: 2rem;
            }

            .food-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
                gap: 1rem;
            }
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 2rem;
            border-radius: 10px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 5px 30px rgba(0,0,0,0.3);
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 2rem;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover {
            color: #000;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            padding: 1rem;
            border-bottom: 1px solid #eee;
        }

        .cart-total {
            font-size: 1.3rem;
            font-weight: bold;
            margin: 1rem 0;
            text-align: right;
        }

        .checkout-btn {
            width: 100%;
            padding: 1rem;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: bold;
            transition: background 0.3s;
        }

        .checkout-btn:hover {
            background: #218838;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <nav>
            <div class="logo">
                <i class="fas fa-utensils"></i>
                FoodHub
            </div>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#menu">Menu</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
            <div class="cart-icon" onclick="openCart()">
                <i class="fas fa-shopping-cart"></i>
                <span class="cart-count" id="cartCount">0</span>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <h1>Welcome to FoodHub</h1>
        <p>Order your favorite food from the best restaurants in your area</p>
        <div class="search-box">
            <input type="text" placeholder="Search for food, restaurant...">
            <button><i class="fas fa-search"></i> Search</button>
        </div>
    </section>

    <!-- Quick Stats -->
    <div class="container">
        <div class="quick-stats">
            <div class="stat-card">
                <div class="stat-number">500+</div>
                <div class="stat-label">Restaurants</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">10,000+</div>
                <div class="stat-label">Food Items</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">30 mins</div>
                <div class="stat-label">Average Delivery</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">4.8⭐</div>
                <div class="stat-label">Customer Rating</div>
            </div>
        </div>
    </div>

    <!-- Categories -->
    <div class="container">
        <h2 class="section-title">Order by Category</h2>
        <div class="categories">
            <button class="category-btn active" onclick="filterCategory('all')">All</button>
            <button class="category-btn" onclick="filterCategory('burger')">Burgers</button>
            <button class="category-btn" onclick="filterCategory('pizza')">Pizza</button>
            <button class="category-btn" onclick="filterCategory('chicken')">Chicken</button>
            <button class="category-btn" onclick="filterCategory('dessert')">Desserts</button>
            <button class="category-btn" onclick="filterCategory('drinks')">Drinks</button>
        </div>
    </div>

    <!-- Food Menu -->
    <div class="container">
        <h2 class="section-title" id="menu">Popular Items</h2>
        <div class="food-grid" id="foodGrid">
            <!-- Food items will be populated by JavaScript -->
        </div>
    </div>

    <!-- Cart Modal -->
    <div id="cartModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeCart()">&times;</span>
            <h2>Your Cart</h2>
            <div id="cartItems"></div>
            <div class="cart-total">Total: <span id="totalPrice">$0.00</span></div>
            <button class="checkout-btn" onclick="checkout()">Proceed to Checkout</button>
        </div>
    </div>

    <!-- Footer -->
    <footer id="contact">
        <div class="footer-content">
            <div class="footer-section">
                <h3>About FoodHub</h3>
                <p>FoodHub is your trusted online food delivery partner, delivering delicious meals right to your doorstep.</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#menu">Menu</a></li>
                    <li><a href="#">Track Order</a></li>
                    <li><a href="#">Restaurants</a></li>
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

    <script>
        // Food items data
        const foodItems = [
            {
                id: 1,
                name: 'Classic Burger',
                price: 8.99,
                category: 'burger',
                image: 'https://via.placeholder.com/250x200?text=Classic+Burger',
                description: 'Juicy beef patty with fresh lettuce and tomato',
                rating: 4.5
            },
            {
                id: 2,
                name: 'Pepperoni Pizza',
                price: 12.99,
                category: 'pizza',
                image: 'https://via.placeholder.com/250x200?text=Pepperoni+Pizza',
                description: 'Loaded with cheese and pepperoni slices',
                rating: 4.7
            },
            {
                id: 3,
                name: 'Crispy Fried Chicken',
                price: 9.99,
                category: 'chicken',
                image: 'https://via.placeholder.com/250x200?text=Fried+Chicken',
                description: 'Golden crispy chicken with special seasoning',
                rating: 4.6
            },
            {
                id: 4,
                name: 'Chocolate Cake',
                price: 5.99,
                category: 'dessert',
                image: 'https://via.placeholder.com/250x200?text=Chocolate+Cake',
                description: 'Rich and moist chocolate cake',
                rating: 4.8
            },
            {
                id: 5,
                name: 'Orange Juice',
                price: 3.99,
                category: 'drinks',
                image: 'https://via.placeholder.com/250x200?text=Orange+Juice',
                description: 'Fresh squeezed orange juice',
                rating: 4.4
            },
            {
                id: 6,
                name: 'Margherita Pizza',
                price: 11.99,
                category: 'pizza',
                image: 'https://via.placeholder.com/250x200?text=Margherita+Pizza',
                description: 'Classic pizza with basil and mozzarella',
                rating: 4.7
            },
            {
                id: 7,
                name: 'BBQ Burger',
                price: 10.99,
                category: 'burger',
                image: 'https://via.placeholder.com/250x200?text=BBQ+Burger',
                description: 'Burger with smoky BBQ sauce and bacon',
                rating: 4.6
            },
            {
                id: 8,
                name: 'Grilled Chicken Breast',
                price: 11.99,
                category: 'chicken',
                image: 'https://via.placeholder.com/250x200?text=Grilled+Chicken',
                description: 'Fresh grilled chicken with herbs',
                rating: 4.5
            },
            {
                id: 9,
                name: 'Strawberry Cheesecake',
                price: 6.99,
                category: 'dessert',
                image: 'https://via.placeholder.com/250x200?text=Cheesecake',
                description: 'Creamy cheesecake with strawberry topping',
                rating: 4.9
            },
            {
                id: 10,
                name: 'Iced Coffee',
                price: 4.99,
                category: 'drinks',
                image: 'https://via.placeholder.com/250x200?text=Iced+Coffee',
                description: 'Cold brew coffee with ice',
                rating: 4.3
            },
            {
                id: 11,
                name: 'Double Cheeseburger',
                price: 11.99,
                category: 'burger',
                image: 'https://via.placeholder.com/250x200?text=Double+Burger',
                description: 'Two beef patties with double cheese',
                rating: 4.7
            },
            {
                id: 12,
                name: 'Spicy Chicken Pizza',
                price: 13.99,
                category: 'pizza',
                image: 'https://via.placeholder.com/250x200?text=Spicy+Pizza',
                description: 'Pizza with spicy chicken and jalapeños',
                rating: 4.6
            }
        ];

        let cart = [];
        let currentCategory = 'all';

        // Initialize page
        function init() {
            displayFoodItems(foodItems);
        }

        // Display food items
        function displayFoodItems(items) {
            const foodGrid = document.getElementById('foodGrid');
            foodGrid.innerHTML = '';

            items.forEach(item => {
                const stars = '⭐'.repeat(Math.floor(item.rating));
                const foodCard = document.createElement('div');
                foodCard.className = 'food-card';
                foodCard.innerHTML = `
                    <img src="${item.image}" alt="${item.name}" class="food-image">
                    <div class="food-info">
                        <div class="food-name">${item.name}</div>
                        <div class="food-description">${item.description}</div>
                        <div class="food-footer">
                            <div>
                                <div class="food-price">$${item.price}</div>
                                <div class="rating">${stars}</div>
                            </div>
                            <button class="add-to-cart-btn" onclick="addToCart(${item.id})">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                `;
                foodGrid.appendChild(foodCard);
            });
        }

        // Filter by category
        function filterCategory(category) {
            currentCategory = category;
            const buttons = document.querySelectorAll('.category-btn');
            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');

            const filtered = category === 'all' ? foodItems : foodItems.filter(item => item.category === category);
            displayFoodItems(filtered);
        }

        // Add to cart
        function addToCart(itemId) {
            const item = foodItems.find(food => food.id === itemId);
            const existingItem = cart.find(cartItem => cartItem.id === itemId);

            if (existingItem) {
                existingItem.quantity++;
            } else {
                cart.push({
                    ...item,
                    quantity: 1
                });
            }

            updateCart();
            alert(`${item.name} added to cart!`);
        }

        // Update cart
        function updateCart() {
            document.getElementById('cartCount').textContent = cart.length;
            displayCart();
        }

        // Display cart items
        function displayCart() {
            const cartItems = document.getElementById('cartItems');
            cartItems.innerHTML = '';
            let total = 0;

            if (cart.length === 0) {
                cartItems.innerHTML = '<p style="text-align: center; padding: 2rem;">Your cart is empty</p>';
                document.getElementById('totalPrice').textContent = '$0.00';
                return;
            }

            cart.forEach((item, index) => {
                const itemTotal = item.price * item.quantity;
                total += itemTotal;
                const cartItem = document.createElement('div');
                cartItem.className = 'cart-item';
                cartItem.innerHTML = `
                    <div>
                        <strong>${item.name}</strong><br>
                        $${item.price} x ${item.quantity} = $${itemTotal.toFixed(2)}
                    </div>
                    <button onclick="removeFromCart(${index})" style="background: #ff6b6b; color: white; border: none; padding: 0.5rem 1rem; border-radius: 5px; cursor: pointer;">
                        <i class="fas fa-trash"></i>
                    </button>
                `;
                cartItems.appendChild(cartItem);
            });

            document.getElementById('totalPrice').textContent = '$' + total.toFixed(2);
        }

        // Remove from cart
        function removeFromCart(index) {
            cart.splice(index, 1);
            updateCart();
        }

        // Open cart modal
        function openCart() {
            document.getElementById('cartModal').style.display = 'block';
            displayCart();
        }

        // Close cart modal
        function closeCart() {
            document.getElementById('cartModal').style.display = 'none';
        }

        // Checkout
        function checkout() {
            if (cart.length === 0) {
                alert('Your cart is empty!');
                return;
            }

            const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            alert(`Thank you for your order!\nTotal: $${total.toFixed(2)}\n\nYour food will be delivered in 30 minutes.`);
            cart = [];
            updateCart();
            closeCart();
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('cartModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }

        // Initialize on page load
        window.addEventListener('DOMContentLoaded', init);
    </script>
</body>
</html>
