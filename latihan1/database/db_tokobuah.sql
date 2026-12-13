CREATE DATABASE IF NOT EXISTS db_tokobuah;
USE db_tokobuah;

CREATE TABLE IF NOT EXISTS products (
    product_id VARCHAR(64) PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price INT NOT NULL,
    image VARCHAR(255) DEFAULT 'default.jpg',
    description TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(64) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    role ENUM('admin', 'customer') DEFAULT 'admin',
    last_login TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users (username, password, email, full_name, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@tokobuah.test', 'Administrator', 'admin');

INSERT INTO products (product_id, name, price, image, description) VALUES
('prod001', 'Apel Malang Segar (1 kg)', 32000, 'default.jpg', 'Apel Malang pilihan langsung dari kebun.'),
('prod002', 'Mangga Harum Manis (1 kg)', 28000, 'default.jpg', 'Mangga matang pohon rasa manis segar.'),
('prod003', 'Jeruk Keprok Batu (1 kg)', 25000, 'default.jpg', 'Jeruk manis kaya vitamin C.');
