-- Tạo database
CREATE DATABASE IF NOT EXISTS ecommerce CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ecommerce;

-- Bảng users
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bảng categories
CREATE TABLE IF NOT EXISTS categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bảng products
CREATE TABLE IF NOT EXISTS products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    category_id INT,
    thumbnail VARCHAR(255),
    stock INT DEFAULT 0,
    descriptions TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Bảng product_images
CREATE TABLE IF NOT EXISTS product_images (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Bảng cart_items (mới thêm)
CREATE TABLE IF NOT EXISTS cart_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    session_id VARCHAR(255), -- Để lưu giỏ hàng cho khách chưa đăng nhập
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart_item (user_id, product_id),
    UNIQUE KEY unique_session_cart_item (session_id, product_id)
);

-- Bảng orders (mới thêm cho chức năng order)
CREATE TABLE IF NOT EXISTS orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    user_id INT,
    session_id VARCHAR(255),
    customer_name VARCHAR(255) NOT NULL,
    customer_email VARCHAR(255) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    customer_address TEXT NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    tax_amount DECIMAL(10,2) NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'confirmed', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    payment_method ENUM('cod', 'bank_transfer', 'credit_card') DEFAULT 'cod',
    payment_status ENUM('pending', 'paid', 'failed') DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Bảng order_items (mới thêm cho chức năng order)
CREATE TABLE IF NOT EXISTS order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    product_price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

-- Thêm dữ liệu mẫu cho categories
INSERT INTO categories (name) VALUES 
('Chim'),
('Chó'),
('Mèo'),
('Thú cưng khác'),
('Phụ kiện');

-- Thêm dữ liệu mẫu cho products
INSERT INTO products (name, price, category_id, stock, descriptions, thumbnail) VALUES 
('Mèo Munkin', 3000000, 3, 5, 'Mèo Munkin đáng yêu, 2-3 tháng tuổi, đã tiêm phòng', 'img_6891a001ad421.png'),
('Mèo Ald', 2000000, 3, 3, 'Mèo Ald thuần chủng, tính cách hiền lành', 'img_6891a14d553cb.png'),
('Chó Husky', 8000000, 2, 2, 'Chó Husky Siberia, 6 tháng tuổi, rất thông minh', 'img_6891a14d5576d.jpg'),
('Chim Vẹt', 1500000, 1, 8, 'Chim vẹt biết nói, màu sắc đẹp', 'img_6891a160bf418.png'),
('Chó Poodle', 5000000, 2, 4, 'Chó Poodle mini, lông xoăn, rất dễ thương', 'img_6891a160bf906.png'),
('Mèo Ba Tư', 4000000, 3, 3, 'Mèo Ba Tư lông dài, mặt phẳng', 'img_6891a17338965.jpg'),
('Chim Sơn Ca', 800000, 1, 12, 'Chim sơn ca hót hay, dễ nuôi', 'img_6891a17338d6a.jpg'),
('Thức ăn mèo', 200000, 5, 100, 'Thức ăn mèo cao cấp, đầy đủ dinh dưỡng', 'img_6891a1840d98f.png'),
('Vòng cổ chó', 150000, 5, 50, 'Vòng cổ chó da thật, điều chỉnh được', 'img_6891a1840df54.jpg'),
('Chuồng chim', 500000, 5, 20, 'Chuồng chim đẹp, rộng rãi', 'img_6891a1be3afad.png');

-- Thêm dữ liệu mẫu cho product_images
INSERT INTO product_images (product_id, image_url) VALUES 
(1, 'img_6891a1be3b2cc.png'),
(1, 'img_6891a1dcd3800.jpg'),
(2, 'img_6891a1f395445.jpg'),
(2, 'img_6891a1f395817.jpg'),
(3, 'img_6891a1f395c77.png'),
(4, 'thumb_68919f7beb585.png'),
(5, 'thumb_6891a0e2198c6.png'),
(6, 'thumb_6891a14d54e7e.png'),
(7, 'thumb_6891a160bedde.png'),
(8, 'thumb_6891a17338300.jpg');

-- Tạo tài khoản admin mặc định
-- Password: password (đã được hash bằng password_hash)
INSERT INTO users (name, email, phone, password, role) VALUES 
('Admin', 'admin@example.com', '0123456789', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Tạo tài khoản user mẫu
-- Password: password
INSERT INTO users (name, email, phone, password, role) VALUES 
('User Test', 'user@example.com', '0987654321', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');
