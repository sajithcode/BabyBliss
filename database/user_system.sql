-- User system tables for Baby Bliss
USE baby_bliss;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    city VARCHAR(100),
    state VARCHAR(100),
    zip_code VARCHAR(20),
    country VARCHAR(100) DEFAULT 'USA',
    role ENUM('client', 'seller', 'admin') DEFAULT 'client',
    status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
    profile_image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Sessions table for user login management
CREATE TABLE user_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    session_token VARCHAR(255) NOT NULL,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Add seller_id to products table
ALTER TABLE products ADD COLUMN seller_id INT AFTER category_id;
ALTER TABLE products ADD FOREIGN KEY (seller_id) REFERENCES users(id);

-- Update orders table to reference users instead of customers
ALTER TABLE orders ADD COLUMN user_id INT AFTER customer_id;
ALTER TABLE orders ADD FOREIGN KEY (user_id) REFERENCES users(id);

-- Insert default admin user (password: admin123)
INSERT INTO users (username, email, password, first_name, last_name, role) VALUES 
('admin', 'admin@babybliss.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 'User', 'admin');

-- Insert sample seller (password: seller123)
INSERT INTO users (username, email, password, first_name, last_name, role, phone, address, city, state, zip_code) VALUES 
('seller1', 'seller@babybliss.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Sarah', 'Johnson', 'seller', '+1-555-111-2222', '789 Business Ave', 'Commerce City', 'CA', '54321');

-- Insert sample client (password: client123)
INSERT INTO users (username, email, password, first_name, last_name, role, phone, address, city, state, zip_code) VALUES 
('client1', 'client@babybliss.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Michael', 'Davis', 'client', '+1-555-333-4444', '456 Family Lane', 'Hometown', 'NY', '98765');

-- Update existing products to assign them to the sample seller
UPDATE products SET seller_id = 2 WHERE id IN (1, 2, 3, 4, 5, 6, 7, 8);

-- Order status history table (optional for tracking status changes)
CREATE TABLE order_status_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    old_status VARCHAR(50),
    new_status VARCHAR(50) NOT NULL,
    changed_by INT,
    changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    notes TEXT,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (changed_by) REFERENCES users(id) ON DELETE SET NULL
);
