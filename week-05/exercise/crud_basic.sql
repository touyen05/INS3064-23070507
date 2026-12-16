/*
 * INS3064 - Week 05 - Exercise A: Basic CRUD
 * Name: Do To Uyen | Student ID: 23070507
 * INSERT 10 products, then WHERE / BETWEEN / LIKE / IN / UPDATE / DELETE.
 * Re-runnable: starts with DROP DATABASE IF EXISTS.
 */

DROP DATABASE IF EXISTS shop_db;
CREATE DATABASE shop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop_db;

CREATE TABLE categories (
    category_id    INT AUTO_INCREMENT PRIMARY KEY,
    category_name  VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE products (
    product_id    INT AUTO_INCREMENT PRIMARY KEY,
    product_name  VARCHAR(150)  NOT NULL,
    price         DECIMAL(10,2) NOT NULL,
    stock         INT           NOT NULL DEFAULT 0,
    is_active     TINYINT(1)    NOT NULL DEFAULT 1,
    category_id   INT           NULL,
    updated_at    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_products_category FOREIGN KEY (category_id)
        REFERENCES categories(category_id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO categories (category_name) VALUES
    ('Phones'), ('Laptops'), ('Tablets'), ('Audio'), ('Accessories'), ('Cameras');

-- 1. INSERT: add 10 products
INSERT INTO products (product_name, price, stock, is_active, category_id) VALUES
    ('iPhone 15',            22990000,  25, 1, 1),
    ('Samsung Galaxy S24',   19990000,  40, 1, 1),
    ('MacBook Air M2',       27990000,  15, 1, 2),
    ('Dell XPS 13',          31990000,   8, 1, 2),
    ('iPad Air',             16990000,  20, 1, 3),
    ('AirPods Pro',           5990000,  60, 1, 4),
    ('Logitech MX Master 3',  2490000,  35, 1, 5),
    ('USB-C Cable',            190000, 200, 1, 5),
    ('Old Nokia 3310',         890000,   0, 0, 1),
    ('Broken Tablet X',       1200000,   3, 0, 3);

-- 2. WHERE: products that cost more than 20 million
SELECT product_name, price FROM products WHERE price > 20000000;

-- 3. BETWEEN: products priced from 2 million to 20 million
SELECT product_name, price FROM products WHERE price BETWEEN 2000000 AND 20000000;

-- 4. LIKE: names that contain "Pro" or start with "i"
SELECT product_name FROM products WHERE product_name LIKE '%Pro%' OR product_name LIKE 'i%';

-- 5. IN: products in the Phones or Tablets categories
SELECT product_name, category_id FROM products WHERE category_id IN (1, 3);

-- 6. UPDATE: change the iPhone 15 price
UPDATE products SET price = 21990000 WHERE product_name = 'iPhone 15';
SELECT product_name, price FROM products WHERE product_name = 'iPhone 15';

-- 7. DELETE: remove inactive products
DELETE FROM products WHERE is_active = 0;
SELECT COUNT(*) AS remaining_products FROM products;
