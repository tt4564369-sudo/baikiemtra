CREATE DATABASE IF NOT EXISTS shop_db
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop_db;

DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    price DECIMAL(12,2) NOT NULL DEFAULT 0,
    quantity INT NOT NULL DEFAULT 0,
    category_id INT NOT NULL,
    CONSTRAINT fk_products_categories
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO categories (name) VALUES
('Điện thoại'),
('Phụ kiện'),
('Laptop');

INSERT INTO products (name, price, quantity, category_id) VALUES
('Điện thoại Samsung Galaxy A15', 4590000, 12, 1),
('Điện thoại iPhone 13', 10990000, 8, 1),
('Tai nghe Bluetooth', 450000, 25, 2),
('Chuột không dây Logitech', 320000, 30, 2),
('Laptop ASUS Vivobook', 14500000, 5, 3);
