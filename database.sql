-- Drop existing tables if they exist (clean import)
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS foods;
DROP TABLE IF EXISTS users;

-- Create database (if not exists)
CREATE DATABASE IF NOT EXISTS chopstop_db;
USE chopstop_db;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    role ENUM('customer', 'admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Foods table (fixed trailing comma issue)
CREATE TABLE foods (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(50),
    image VARCHAR(255),
    status ENUM('available', 'sold_out') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(20) UNIQUE NOT NULL,
    user_id INT,
    total DECIMAL(10,2) NOT NULL,
    delivery_fee DECIMAL(10,2) DEFAULT 1500,
    tax DECIMAL(10,2) DEFAULT 0,
    grand_total DECIMAL(10,2) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(50),
    state VARCHAR(50),
    payment_method VARCHAR(50),
    status ENUM('pending', 'processing', 'out_for_delivery', 'delivered', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Order items table
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    food_id INT,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (food_id) REFERENCES foods(id) ON DELETE SET NULL
);

-- Insert sample admin (password: admin123)
INSERT INTO users (fullname, email, phone, password, role) VALUES 
('Admin User', 'admin@chopstop.com', '08000000000', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert sample foods
INSERT INTO foods (name, description, price, category, image) VALUES
('Smoky Party Jollof', 'Parboiled long-grain rice cooked in rich tomato and bell pepper base with grilled chicken', 4500, 'Rice', 'jollof.jpg'),
('Spicy Beef Suya', 'Thinly sliced grilled beef marinated in authentic Hausa Yaji spice', 3200, 'Grills', 'suya.jpg'),
('Egusi Soup & Pounded Yam', 'Melon seed soup with assorted meats and spinach, served with pounded yam', 5500, 'Soups', 'egusi.jpg'),
('Chapman Drink', 'Signature Nigerian cocktail with bitters, citrus, and cucumber', 1500, 'Drinks', 'chapman.jpg'),
('Fried Rice & Chicken', 'Savory fried rice with mixed vegetables and grilled chicken', 4500, 'Rice', 'friedrice.jpg'),
('Zobo Drink', 'Chilled hibiscus tea with ginger and pineapple', 1200, 'Drinks', 'zobo.jpg');