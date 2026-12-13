CREATE DATABASE IF NOT EXISTS db_toko_online;
USE db_toko_online;

CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(64) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'customer') DEFAULT 'admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS products (
    product_id VARCHAR(64) PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category VARCHAR(80) DEFAULT 'Umum',
    price INT NOT NULL,
    stock INT DEFAULT 10,
    image VARCHAR(255) DEFAULT 'default.jpg',
    description TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    address TEXT NOT NULL,
    total_price INT NOT NULL,
    order_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'paid', 'shipped') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id VARCHAR(64) NOT NULL,
    qty INT NOT NULL,
    price INT NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users (username, password, full_name, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin Toko Online', 'admin');

INSERT INTO products (product_id, name, category, price, stock, image, description) VALUES
('sku001', 'Kemeja Flanel Kasual', 'Pakaian', 145000, 20, 'default.jpg', 'Bahan katun flanel nyaman dipakai harian.'),
('sku002', 'Sepatu Sneakers Kanvas', 'Sepatu', 275000, 15, 'default.jpg', 'Sol karet anti-slip, cocok untuk kuliah dan kerja.'),
('sku003', 'Tas Ransel Laptop 15 inch', 'Aksesoris', 195000, 12, 'default.jpg', 'Tahan percikan air dengan kompartemen laptop.');
