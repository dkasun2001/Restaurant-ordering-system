# Gourmet Haven Order System

A basic restaurant ordering system built with PHP and MySQL.

## Features

- **Food Menu**: View delicious food items with details.
- **Order Cart**: Add items, update quantities, remove items.
- **Checkout**: Calculate totals and place orders.
- **Responsive Design**: Modern, dark-themed UI with glassmorphism effects.

## Setup Instructions

1. **Database Setup**:
   - Create a MySQL database (default name: `restaurant_db`).
   - Import the `database.sql` file into your database to create tables and seed data.
   - *Tip*: You can often do this via phpMyAdmin -> Import.

2. **Configuration**:
   - Open `db.php` and check the database credentials:
     ```php
     $host = 'localhost';
     $dbname = 'restaurant_db';
     $username = 'root'; // Update if needed
     $password = '';     // Update if needed
     ```

3. **Running the App**:
   - Serve the project folder using a PHP server (e.g., XAMPP, WAMP, MAMP).
   - Or use the built-in PHP server:
     ```bash
     php -S localhost:8000
     ```
   - Open your browser to `http://localhost:8000`.

## Architecture

- `index.php`: Main menu page.
- `cart.php`: Cart management page.
- `actions.php`: Backend logic for CRUD operations (Add, Update, Delete).
- `db.php`: Database connection.
- `style.css`: Custom styling.
