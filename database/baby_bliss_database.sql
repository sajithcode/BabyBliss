-- Baby Bliss Database
-- Create database
CREATE DATABASE IF NOT EXISTS baby_bliss;
USE baby_bliss;

-- Categories table
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    icon VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    full_description TEXT,
    price DECIMAL(10,2) NOT NULL,
    original_price DECIMAL(10,2),
    category_id INT,
    brand VARCHAR(100),
    sku VARCHAR(50) UNIQUE,
    stock_quantity INT DEFAULT 0,
    rating DECIMAL(3,2) DEFAULT 0,
    reviews_count INT DEFAULT 0,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- Product images table
CREATE TABLE product_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT,
    image_url VARCHAR(255) NOT NULL,
    is_primary BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Product variants table (for sizes, colors, etc.)
CREATE TABLE product_variants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT,
    variant_type VARCHAR(50), -- 'size', 'color', etc.
    variant_value VARCHAR(100),
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Customers table
CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    city VARCHAR(100),
    state VARCHAR(100),
    zip_code VARCHAR(20),
    country VARCHAR(100) DEFAULT 'USA',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT,
    order_number VARCHAR(50) UNIQUE,
    total_amount DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    tax_amount DECIMAL(10,2) DEFAULT 0,
    shipping_fee DECIMAL(10,2) DEFAULT 0,
    status VARCHAR(50) DEFAULT 'pending',
    payment_method VARCHAR(50),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id)
);

-- Order items table
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    variant_info TEXT, -- JSON string for size, color, etc.
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Insert sample categories
INSERT INTO categories (name, description, icon) VALUES
('Clothing', 'Comfortable & stylish baby clothes', 'fas fa-tshirt'),
('Food', 'Nutritious baby food & snacks', 'fas fa-apple-alt'),
('Toys', 'Educational & fun toys', 'fas fa-puzzle-piece'),
('Sanitation', 'Safe & gentle hygiene products', 'fas fa-hand-sparkles');

-- Insert sample products
INSERT INTO products (name, description, full_description, price, original_price, category_id, brand, sku, stock_quantity, rating, reviews_count, image) VALUES
('Organic Cotton Onesie', 'Soft and comfortable organic cotton onesie perfect for everyday wear.', 'This adorable organic cotton onesie is perfect for your little one\'s everyday comfort. Made from 100% certified organic cotton, it\'s gentle on sensitive skin and designed to last through countless washes.\n\nFeatures:\n• 100% certified organic cotton\n• Hypoallergenic and gentle on sensitive skin\n• Easy snap closures for quick diaper changes\n• Pre-shrunk to maintain size and shape\n• Machine washable for easy care', 24.99, 29.99, 1, 'Baby Bliss Organics', 'OC-001', 25, 4.5, 23, 'images/products/onesie-1.jpg'),

('Soft Plush Teddy Bear', 'Cuddly and safe teddy bear made from hypoallergenic materials, perfect for your baby\'s first companion.', 'Meet your baby\'s new best friend! This incredibly soft plush teddy bear is designed with safety and comfort in mind. Made from premium hypoallergenic materials, it\'s perfect for cuddling, playing, and providing comfort during naptime.\n\nFeatures:\n• Ultra-soft plush fabric\n• Hypoallergenic filling material\n• Safety tested for infants and toddlers\n• Machine washable\n• Embroidered facial features (no small parts)', 18.99, NULL, 3, 'Cuddle Companions', 'TB-002', 15, 4.8, 56, 'images/products/teddy-1.jpg'),

('Organic Baby Food Puree Set', 'Nutritious organic fruit and vegetable purees made with love for your growing baby.', 'Introduce your baby to the wonderful world of solid foods with our premium organic puree collection. Each jar is carefully crafted using only the finest organic fruits and vegetables, with no artificial additives, preservatives, or sugar added.\n\nWhat\'s Included:\n• 12 jars of assorted organic purees\n• Apple & Pear blend\n• Sweet Potato & Carrot\n• Banana & Blueberry', 32.99, 39.99, 2, 'Pure Baby Nutrition', 'PB-003', 8, 4.7, 42, 'images/products/puree-1.jpg'),

('Baby Sleep Suit', 'Cozy sleep suit to keep your baby warm and comfortable all night.', 'Ensure your little one gets a peaceful night\'s sleep with our premium baby sleep suit. Made from soft, breathable fabric that regulates temperature for maximum comfort.', 32.99, NULL, 1, 'DreamLand Baby', 'BS-004', 20, 4.8, 15, 'images/products/sleepsuit-1.jpg'),

('Cute Romper Set', 'Adorable romper set with matching accessories for special occasions.', 'Make every moment special with our charming romper set. Perfect for playtime, family photos, or special occasions.', 18.99, NULL, 1, 'Little Angel', 'RS-005', 12, 4.3, 31, 'images/products/romper-1.jpg'),

('Gentle Baby Shampoo', 'Tear-free formula perfect for daily use on sensitive baby skin.', 'Our gentle baby shampoo is specially formulated for delicate baby skin and hair. The tear-free formula ensures bath time is always enjoyable.', 15.99, NULL, 4, 'Pure Care', 'GS-006', 50, 4.6, 28, 'images/products/shampoo-1.jpg'),

('Colorful Stacking Rings', 'Educational toy that helps develop hand-eye coordination and color recognition.', 'Help your baby learn while they play with our colorful stacking rings. Perfect for developing motor skills and learning colors.', 22.99, NULL, 3, 'Learn & Play', 'SR-007', 30, 4.4, 45, 'images/products/rings-1.jpg'),

('Baby Sleeping Bag', 'Safe alternative to blankets, keeping baby warm throughout the night.', 'Our baby sleeping bag provides a safe and comfortable sleeping environment. No more worries about loose blankets in the crib.', 45.99, NULL, 1, 'Safe Sleep Co', 'SB-008', 18, 4.7, 19, 'images/products/sleepbag-1.jpg');

-- Insert product images
INSERT INTO product_images (product_id, image_url, is_primary) VALUES
(1, 'images/products/onesie-1.jpg', TRUE),
(1, 'images/products/onesie-2.jpg', FALSE),
(1, 'images/products/onesie-3.jpg', FALSE),
(2, 'images/products/teddy-1.jpg', TRUE),
(2, 'images/products/teddy-2.jpg', FALSE),
(3, 'images/products/puree-1.jpg', TRUE),
(3, 'images/products/puree-2.jpg', FALSE),
(4, 'images/products/sleepsuit-1.jpg', TRUE),
(5, 'images/products/romper-1.jpg', TRUE),
(6, 'images/products/shampoo-1.jpg', TRUE),
(7, 'images/products/rings-1.jpg', TRUE),
(8, 'images/products/sleepbag-1.jpg', TRUE);

-- Insert product variants
INSERT INTO product_variants (product_id, variant_type, variant_value) VALUES
-- Onesie sizes
(1, 'size', '0-3M'),
(1, 'size', '3-6M'),
(1, 'size', '6-9M'),
(1, 'size', '9-12M'),
(1, 'size', '12-18M'),
-- Onesie colors
(1, 'color', 'Blue'),
(1, 'color', 'Pink'),
(1, 'color', 'White'),
(1, 'color', 'Yellow'),
-- Teddy bear sizes
(2, 'size', 'Small (8")'),
(2, 'size', 'Medium (12")'),
(2, 'size', 'Large (16")'),
-- Teddy bear colors
(2, 'color', 'Brown'),
(2, 'color', 'Cream'),
(2, 'color', 'Gray'),
-- Baby food pack sizes
(3, 'size', 'Single Pack (12 jars)'),
(3, 'size', 'Double Pack (24 jars)');

-- Insert sample customer
INSERT INTO customers (first_name, last_name, email, phone, address, city, state, zip_code) VALUES
('John', 'Doe', 'john.doe@email.com', '+1-555-123-4567', '123 Main Street', 'Anytown', 'CA', '12345'),
('Jane', 'Smith', 'jane.smith@email.com', '+1-555-987-6543', '456 Oak Avenue', 'Springfield', 'NY', '67890');

-- Insert sample order
INSERT INTO orders (customer_id, order_number, total_amount, subtotal, tax_amount, shipping_fee, status, payment_method) VALUES
(1, 'BB20250813001', 82.97, 76.97, 6.00, 0.00, 'completed', 'Cash on Delivery');

-- Insert sample order items
INSERT INTO order_items (order_id, product_id, quantity, price, variant_info) VALUES
(1, 1, 2, 24.99, '{"size": "6-9M", "color": "Blue"}'),
(1, 2, 1, 18.99, '{"size": "Medium (12\")", "color": "Brown"}'),
(1, 3, 1, 32.99, '{"size": "Single Pack (12 jars)"}');