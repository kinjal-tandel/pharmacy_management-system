# Pharmacy Management System

A web-based Pharmacy Management System developed using PHP, MySQL, HTML, CSS and JavaScript. The application provides separate modules for customers, administrators and delivery personnel to manage pharmacy products, orders and deliveries.

## Project Overview

The Pharmacy Management System is designed to simplify pharmacy operations through an online platform. Customers can browse products and place orders, administrators can manage products and customer orders, and delivery personnel can manage assigned deliveries.

## Features

### Customer Module
- Customer registration and login.
- Browse available pharmacy products.
- Add products to shopping cart.
- Checkout and place orders.
- View previous orders.
- Customer logout.

### Admin Module
- Admin login and logout.
- Admin dashboard.
- Manage pharmacy products.
- View customer orders and order details.
- Manage delivery personnel.
- Assign delivery personnel to orders.
- Update order status.

### Delivery Module
- Delivery personnel login and logout.
- Delivery dashboard.
- View assigned orders.
- Update delivery status.

## Technologies Used

- **Frontend:** HTML, CSS, JavaScript
- **Backend:** PHP
- **Database:** MySQL
- **Local Server:** XAMPP
- **Database Management:** phpMyAdmin
- **Version Control:** Git and GitHub

## Project Structure

```text
pharmacy-management-system/
│
├── images/
│
├── DB/
│   └── pharmacy_db.sql
│
├── admin.php
├── admin_login.php
├── admin_logout.php
├── admin_order_details.php
├── admin_orders.php
├── admin_product.php
├── admin_delivery_people.php
├── assign_delivery.php
│
├── cart.php
├── checkout.php
├── create_admin.php
│
├── customer_login.php
├── customer_logout.php
├── customer_register.php
│
├── delivery_dashboard.php
├── delivery_login.php
├── delivery_logout.php
├── delivery_update_status.php
│
├── index.php
├── my_orders.php
├── place_order.php
├── products.php
├── success.php
├── update_order_status.php
│
├── db.php
├── style.css
├── README.md
└── .gitignore
```

## Installation and Setup

Follow these steps to run the project locally:

1. Install XAMPP on your computer.
2. Clone this repository:

```bash
git clone https://github.com/YOUR_USERNAME/pharmacy-management-system.git
```

3. Move the project folder into the XAMPP `htdocs` directory.
4. Start Apache and MySQL from the XAMPP Control Panel.
5. Open phpMyAdmin:

```text
http://localhost/phpmyadmin
```

6. Create a database named `pharmacydb`.
7. Import the SQL file available inside the `DB` folder.
8. Configure the database connection in `db.php`.
9. Open the application in your browser:

```text
http://localhost/pharmacy-management-system/
```

## Database Configuration

The project uses MySQL to store and manage customer information, products, orders and delivery details.

Update the database connection settings in `db.php` according to your local environment.

## Future Improvements

- Online payment gateway integration.
- Medicine stock management and inventory alerts.
- Improved order tracking.
- Email notifications.
- Enhanced reporting and analytics.

## Screenshots

### Customer Homepage
![Homepage](screenshots/homepage.png)

### Products Page
![Products](screenshots/products.png)

### Shopping Cart
![Cart](screenshots/cart.png)

### Admin Dashboard
![Admin Dashboard](screenshots/admin-dashboard.png)

### Order Management
![Orders](screenshots/orders.png)

### Delivery Dashboard
![Delivery Dashboard](screenshots/delivery-dashboard.png)


## Project Purpose

This project demonstrates the practical implementation of PHP, MySQL and web development concepts through a multi-module pharmacy management application.

