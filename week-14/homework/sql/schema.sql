CREATE DATABASE IF NOT EXISTS product_app_hw14 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE product_app_hw14;
CREATE TABLE IF NOT EXISTS categories (id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) NOT NULL,description TEXT,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE IF NOT EXISTS products (id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(200) NOT NULL,description TEXT,price DECIMAL(10,2) NOT NULL,category_id INT NULL,image VARCHAR(255),created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE SET NULL);

CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(50) NOT NULL UNIQUE,
 email VARCHAR(100) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 remember_token VARCHAR(255) DEFAULT NULL UNIQUE,
 remember_expires DATETIME DEFAULT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Optional sample catalog, safe to run again.
INSERT INTO categories(name,description) SELECT 'Electronics','Demo category' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name='Electronics');
INSERT INTO categories(name,description) SELECT 'Fashion','Demo category' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name='Fashion');
INSERT INTO categories(name,description) SELECT 'Accessories','Demo category' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name='Accessories');
INSERT INTO categories(name,description) SELECT 'Home & Living','Demo category' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name='Home & Living');
INSERT INTO products(name,description,price,category_id) SELECT 'MacBook Air M3','Demo product',25990000,(SELECT MIN(id) FROM categories WHERE name='Electronics') WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='MacBook Air M3');
INSERT INTO products(name,description,price,category_id) SELECT 'iPhone 16 Pro','Demo product',28990000,(SELECT MIN(id) FROM categories WHERE name='Electronics') WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='iPhone 16 Pro');
INSERT INTO products(name,description,price,category_id) SELECT 'Sony Wireless Headphones','Demo product',6490000,(SELECT MIN(id) FROM categories WHERE name='Electronics') WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Sony Wireless Headphones');
INSERT INTO products(name,description,price,category_id) SELECT 'Logitech MX Master 3S','Demo product',2390000,(SELECT MIN(id) FROM categories WHERE name='Electronics') WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Logitech MX Master 3S');
INSERT INTO products(name,description,price,category_id) SELECT 'Nike Air Force 1','Demo product',2929000,(SELECT MIN(id) FROM categories WHERE name='Fashion') WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Nike Air Force 1');
INSERT INTO products(name,description,price,category_id) SELECT 'Adidas Classic T-shirt','Demo product',650000,(SELECT MIN(id) FROM categories WHERE name='Fashion') WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Adidas Classic T-shirt');
INSERT INTO products(name,description,price,category_id) SELECT 'Uniqlo Oxford Shirt','Demo product',799000,(SELECT MIN(id) FROM categories WHERE name='Fashion') WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Uniqlo Oxford Shirt');
INSERT INTO products(name,description,price,category_id) SELECT 'Leather Wallet','Demo product',450000,(SELECT MIN(id) FROM categories WHERE name='Accessories') WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Leather Wallet');
INSERT INTO products(name,description,price,category_id) SELECT 'Classic Backpack','Demo product',890000,(SELECT MIN(id) FROM categories WHERE name='Accessories') WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Classic Backpack');
INSERT INTO products(name,description,price,category_id) SELECT 'Casio Classic Watch','Demo product',1290000,(SELECT MIN(id) FROM categories WHERE name='Accessories') WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Casio Classic Watch');
INSERT INTO products(name,description,price,category_id) SELECT 'Minimalist Desk Lamp','Demo product',590000,(SELECT MIN(id) FROM categories WHERE name='Home & Living') WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Minimalist Desk Lamp');
INSERT INTO products(name,description,price,category_id) SELECT 'Ceramic Coffee Mug','Demo product',190000,(SELECT MIN(id) FROM categories WHERE name='Home & Living') WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Ceramic Coffee Mug');
