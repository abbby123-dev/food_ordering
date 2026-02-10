# FoodHub - Complete Food Delivery System

A full-featured food delivery platform built with PHP and MySQL. This system includes customer ordering, restaurant management, delivery tracking, and admin controls.

## 📋 System Features

### Customer Features
- Browse restaurants and food items
- Add items to cart and checkout
- Multiple payment methods (Cash, Card, Online)
- Order tracking with real-time status updates
- Order history and details
- User authentication and profile management

### Restaurant Features
- Manage restaurant profile and settings
- Add/manage food items and menu
- View and process orders
- Monitor order status (pending, accepted, preparing, ready, out for delivery, delivered)
- Track revenue and daily sales

### Delivery Boy Features
- View assigned orders
- Update delivery status
- Mark orders as delivered
- Track completed deliveries

### Admin Features
- Dashboard with key statistics
- Manage users (customers, restaurants, delivery boys)
- Monitor all orders in the system
- Manage restaurant partnerships
- System-wide analytics

## 🚀 Getting Started

### Prerequisites
- XAMPP or similar local server (Apache, MySQL, PHP)
- Modern web browser
- PHP 7.4 or higher
- MySQL 5.7 or higher

### Installation Steps

1. **Extract Files**
   - Place all files in `c:\xampp\htdocs\food_ordering\`

2. **Setup Database**
   - Open `http://localhost/food_ordering/db_setup.php` in your browser
   - This will automatically create:
     - Database: `food_delivery`
     - All necessary tables
     - Sample admin user and restaurant data

3. **Access the Application**
   - Home Page: `http://localhost/food_ordering/`
   - Login: `http://localhost/food_ordering/login.php`

## 👥 Default User Accounts

### Admin Account
```
Email: admin@fooddelivery.com
Password: admin123
Role: Admin
```

## 📁 Directory Structure

```
food_ordering/
├── index.php                    # Home page
├── login.php                   # Login/Registration
├── logout.php                  # Logout handler
├── config.php                  # Database configuration
├── db_setup.php                # Database initialization
│
├── customer/                   # Customer portal
│   ├── dashboard.php          # Customer home
│   ├── browse_restaurants.php # Browse restaurant list
│   ├── view_restaurant.php    # View menu & add to cart
│   ├── my_cart.php            # Shopping cart
│   ├── checkout.php           # Order checkout
│   ├── order_confirmation.php # Order confirmation
│   ├── my_orders.php          # Order history
│   ├── track_order.php        # Order tracking
│   └── order_details.php      # Order details
│
├── restaurant/                # Restaurant portal
│   ├── dashboard.php          # Restaurant home
│   ├── manage_restaurant.php  # Profile settings
│   └── manage_menu.php        # Menu management
│
├── delivery/                  # Delivery boy portal
│   └── dashboard.php          # Delivery assignments
│
└── admin/                     # Admin controls
    ├── dashboard.php          # Admin home
    ├── manage_users.php       # User management
    ├── manage_restaurants.php # Restaurant management
    └── manage_orders.php      # Order management
```

## 🔐 User Roles & Registration

### Customer
- Register as a customer
- Browse and order food
- Track deliveries
- Rate restaurants

### Restaurant Owner
- Register as "Restaurant Owner"
- Manage restaurant and menu
- Process orders
- View analytics

### Delivery Boy
- Register as "Delivery Boy"
- Receive delivery assignments
- Update delivery status

### Admin
- Created by default or promoted by creator
- Manages all aspects of the platform

## 💳 Payment Methods
- Cash on Delivery
- Credit/Debit Card
- Online Payment

## 📊 Database Schema

### Main Tables
- **users**: All user accounts
- **restaurants**: Restaurant details
- **food_items**: Menu items
- **orders**: Customer orders
- **order_items**: Items in each order
- **order_tracking**: Location/status tracking
- **cart**: Shopping cart items
- **reviews**: Customer reviews

## 🔄 Order Workflow

1. Customer browses restaurants
2. Adds items to cart
3. Proceeds to checkout
4. Places order with delivery address and payment method
5. Order sent to restaurant
6. Restaurant accepts and prepares order
7. Order marked ready
8. Delivery boy assigned
9. Order out for delivery
10. Order delivered
11. Customer can rate and review

## 🛠️ Customization

### Change Delivery Charge
- Edit in `restaurant/manage_restaurant.php`

### Change Delivery Time
- Edit in `restaurant/manage_restaurant.php`

### Add New Food Categories
- Modify `view_restaurant.php` category buttons

### Change Colors/Styling
- Edit CSS in respective PHP files
- Primary color: `#667eea`
- Secondary color: `#ff6b6b`

## 📱 Features Overview

### Search & Filter
- Filter by restaurant
- Filter by cuisine type
- Filter by delivery time

### Rating System
- Rate restaurants (1-5 stars)
- Rate delivery service
- View average ratings

### Order Updates
- Real-time status updates
- Estimated delivery time
- Delivery boy contact info

### Notifications
- Order confirmation
- Status update notifications
- Delivery updates

## 🔒 Security Features

- Password hashing using BCrypt
- SQL injection prevention with prepared statements
- Session-based authentication
- Role-based access control
- Input validation and sanitization

## 📞 Support & Maintenance

### Common Issues

**Database Connection Error**
- Check MySQL is running
- Verify credentials in `config.php`
- Ensure database exists

**Login Issues**
- Clear browser cache & cookies
- Check email is correct
- Verify password
- Use demo credentials if needed

**Order Not Showing**
- Refresh the page
- Clear browser cache
- Check user is logged in correctly

## 🚀 Future Enhancements

Possible features to add:
- Email notifications
- SMS alerts
- User reviews and ratings
- Promotional codes and discounts
- Multiple restaurant orders in one checkout
- Wallet and loyalty program
- Third-party payment gateway integration
- Mobile app
- Map integration for delivery tracking

## 📝 License

This is a demo/educational project for a food delivery system.

## 👨‍💻 Developer Notes

- Built with vanilla PHP (no framework)
- MySQL for database
- Bootstrap/Font Awesome for styling
- Pure JavaScript for interactions
- Responsive design for all devices

## 🎯 Quick Start Checklist

- [ ] Extract files to `c:\xampp\htdocs\food_ordering\`
- [ ] Run `http://localhost/food_ordering/db_setup.php`
- [ ] Login with admin@fooddelivery.com / admin123
- [ ] Test customer account creation
- [ ] Test restaurant registration
- [ ] Place a test order
- [ ] Track order status

## 📧 Sample Test Scenarios

### Scenario 1: Customer Ordering
1. Register as customer
2. Browse Pizza Palace restaurant
3. Add Margherita Pizza to cart
4. Proceed to checkout
5. Place order
6. Track order in real-time

### Scenario 2: Restaurant Management
1. Register as restaurant owner
2. Complete restaurant profile
3. Add food items to menu
4. View incoming orders
5. Update order status to "preparing"

### Scenario 3: Admin Management
1. Login as admin
2. View system statistics
3. Monitor total orders and revenue
4. Manage restaurant partnerships

---

**Happy Ordering! 🍕🍔🍜**
