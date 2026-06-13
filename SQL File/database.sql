CREATE DATABASE IF NOT EXISTS `ultimate_db`;
USE `ultimate_db`;

CREATE TABLE IF NOT EXISTS `users` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    role ENUM('admin','staff','customer') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `users` (fullname, email, password, phone, role) VALUES ('مدير النظام', 'admin@admin.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '1234567890', 'admin');
INSERT IGNORE INTO `users` (fullname, email, password, phone, role) VALUES ('موظف', 'staff@demo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0987654321', 'staff');
INSERT IGNORE INTO `users` (fullname, email, password, phone, role) VALUES ('زبون', 'customer@demo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '1122334455', 'customer');

CREATE TABLE IF NOT EXISTS `categories` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100),
    image VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `categories` (name, slug, image, is_active) VALUES ('إلكترونيات', 'electronics', 'electronics.jpg', True);
INSERT IGNORE INTO `categories` (name, slug, image, is_active) VALUES ('ملابس', 'clothing', 'clothing.jpg', True);
INSERT IGNORE INTO `categories` (name, slug, image, is_active) VALUES ('خضروات', 'vegetables', 'veg.jpg', True);

CREATE TABLE IF NOT EXISTS `products` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(200),
    description TEXT,
    price DECIMAL(10,2),
    stock_quantity INT,
    category_id INT,
    image VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `products` (name, slug, description, price, stock_quantity, category_id, image, is_active) VALUES ('هاتف ذكي', 'smartphone', 'هاتف حديث', 2500.0, 10, 1, 'phone.jpg', True);
INSERT IGNORE INTO `products` (name, slug, description, price, stock_quantity, category_id, image, is_active) VALUES ('تي شيرت', 'tshirt', 'قطن 100%', 50.0, 100, 2, 'tshirt.jpg', True);
INSERT IGNORE INTO `products` (name, slug, description, price, stock_quantity, category_id, image, is_active) VALUES ('طماطم', 'tomato', 'طماطم طازجة', 10.0, 200, 3, 'tomato.jpg', True);

CREATE TABLE IF NOT EXISTS `carts` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `carts` (user_id) VALUES (2);
INSERT IGNORE INTO `carts` (user_id) VALUES (3);

CREATE TABLE IF NOT EXISTS `cart_items` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cart_id INT,
    product_id INT,
    quantity INT,
    FOREIGN KEY (cart_id) REFERENCES carts(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `cart_items` (cart_id, product_id, quantity) VALUES (1, 1, 1);
INSERT IGNORE INTO `cart_items` (cart_id, product_id, quantity) VALUES (2, 2, 2);

CREATE TABLE IF NOT EXISTS `orders` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10,2),
    status ENUM('pending','paid','shipped','delivered','cancelled') DEFAULT 'pending',
    shipping_address TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `orders` (user_id, order_date, total, status, shipping_address) VALUES (2, '2024-03-10 12:00:00', 2500.0, 'paid', 'عنوان العميل 1');
INSERT IGNORE INTO `orders` (user_id, order_date, total, status, shipping_address) VALUES (3, '2024-03-10 13:00:00', 100.0, 'pending', 'عنوان العميل 2');

CREATE TABLE IF NOT EXISTS `order_items` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    quantity INT,
    price_at_time DECIMAL(10,2),
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `order_items` (order_id, product_id, quantity, price_at_time) VALUES (1, 1, 1, 2500.0);
INSERT IGNORE INTO `order_items` (order_id, product_id, quantity, price_at_time) VALUES (2, 2, 2, 50.0);

