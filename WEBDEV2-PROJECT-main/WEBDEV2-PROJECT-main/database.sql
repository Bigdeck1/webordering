-- Pastil-an Database Schema

CREATE DATABASE IF NOT EXISTS pastilan_db;
USE pastilan_db;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Menu Items Table
CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    category ENUM('pastil', 'rice', 'sides', 'drinks', 'desserts') NOT NULL,
    image_url VARCHAR(255),
    is_available BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'preparing', 'completed', 'cancelled') DEFAULT 'pending',
    delivery_address TEXT,
    payment_method VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Order Items Table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    menu_item_id INT,
    quantity INT NOT NULL,
    price_at_time DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE SET NULL
);

-- Seed Data for Menu Items (based on current temp data)
INSERT INTO menu_items (name, description, price, category, image_url) VALUES
('Classic Tuna Pastil', 'Tuna flakes sauteed with peppers and spices, wrapped in banana leaves with steamed rice.', 75.00, 'pastil', 'assets/images/tuna-pastil.png'),
('Beef Pastil Special', 'Tender shredded beef seasoned with local spices, served on rice and wrapped in banana leaves.', 95.00, 'pastil', 'assets/images/beef-pastil.png'),
('Chicken Adobo Pastil', 'Classic Filipino-style chicken, shredded and seasoned with rice in banana leaf wrapping.', 95.00, 'pastil', 'assets/images/chicken-pastil.png'),
('Garlic Fried Rice', 'Fragrant fried rice with garlic and seasoned with salt and pepper, a perfect side for any dish.', 45.00, 'rice', 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=300&h=200&fit=crop'),
('Java Rice', 'Yellow rice infused with tomato and garlic, a perfect side for any dish.', 55.00, 'rice', 'https://images.unsplash.com/photo-1536304993881-ff6e9eefa2a6?w=300&h=200&fit=crop'),
('Atchara', 'Sweet and sour pickled green papaya, a traditional Filipino side dish.', 35.00, 'sides', 'https://images.unsplash.com/photo-1534938665420-4ca8d3e48f84?w=300&h=200&fit=crop'),
('Ensaladang Talong', 'Grilled eggplant salad with tomatoes, onions, and vinegar dressing.', 65.00, 'sides', 'https://images.unsplash.com/photo-1540420773420-3366772f4999?w=300&h=200&fit=crop'),
('Calamansi Juice', 'Refreshing Filipino citrus juice, sweetened to perfection.', 45.00, 'drinks', 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=300&h=200&fit=crop'),
('Buko Juice', 'Fresh coconut water served cold with coconut meat strips.', 55.00, 'drinks', 'https://images.unsplash.com/photo-1536657464919-892534f60d6e?w=300&h=200&fit=crop'),
('Halo-Halo', 'Mixed Filipino dessert with shaved ice, sweet beans, fruits, and ice cream.', 85.00, 'desserts', 'assets/images/halo-halo.png'),
('Leche Flan', 'Creamy Filipino caramel custard made with egg yolks and condensed milk.', 65.00, 'desserts', 'assets/images/leche-flan.png');

-- Seed an Admin User
-- Password is 'admin123' (hashed using BCRYPT)
INSERT INTO users (full_name, email, password, role) VALUES
('System Admin', 'admin@pastilan.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
