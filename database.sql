CREATE DATABASE IF NOT EXISTS restaurant_db;
USE restaurant_db;

CREATE TABLE IF NOT EXISTS food_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    category VARCHAR(100) NOT NULL,
    image_url VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    food_item_id INT NOT NULL,
    quantity INT DEFAULT 1,
    FOREIGN KEY (food_item_id) REFERENCES food_items(id)
);

INSERT INTO food_items (name, description, price, category, image_url) VALUES
('Truffle Mushroom Burger', 'Juicy beef patty topped with swiss cheese, roasted mushrooms, and truffle mayo.', 14.99, 'Burgers', 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=800&q=80'),
('Margherita Pizza', 'Classic tomato sauce, fresh mozzarella, and basil on a wood-fired crust.', 12.50, 'Pizza', 'https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&fit=crop&w=800&q=80'),
('Caesar Salad', 'Crisp romaine lettuce, parmesan cheese, croutons, and signature caesar dressing.', 9.99, 'Salads', 'https://images.unsplash.com/photo-1550304943-4f24f54ddde9?auto=format&fit=crop&w=800&q=80'),
('Spicy Tuna Roll', 'Fresh tuna, spicy mayo, and cucumber wrapped in seaweed and rice.', 11.00, 'Sushi', 'https://images.unsplash.com/photo-1579871494447-9811cf80d66c?auto=format&fit=crop&w=800&q=80'),
('Grilled Salmon', 'Wild-caught salmon fillet served with seasonal vegetables and quinoa.', 18.99, 'Main Course', 'https://images.unsplash.com/photo-1467003909585-2f8a7270028d?auto=format&fit=crop&w=800&q=80'),
('Chocolate Lava Cake', 'Warm chocolate cake with a molten center, served with vanilla ice cream.', 7.50, 'Dessert', 'https://images.unsplash.com/photo-1624353365286-3f8d62daad51?auto=format&fit=crop&w=800&q=80');
