/*
 * INS3064 - Week 05 - Exercise C (bonus): Reporting
 * Name: Do To Uyen | Student ID: 23070507
 * Six business reports on shop_db.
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

-- Report 1: inventory value per category
SELECT c.category_name, SUM(p.price * p.stock) AS inventory_value
FROM categories c
LEFT JOIN products p ON p.category_id = c.category_id
GROUP BY c.category_id, c.category_name
ORDER BY inventory_value DESC;

-- Report 2: stock labels with CASE
SELECT product_name, stock,
       CASE
           WHEN stock = 0   THEN 'Out of stock'
           WHEN stock < 10  THEN 'Low stock'
           WHEN stock < 50  THEN 'In stock'
           ELSE 'Well stocked'
       END AS stock_label
FROM products;

-- Report 3: rank products by price inside each category
SELECT c.category_name, p.product_name, p.price,
       RANK() OVER (PARTITION BY p.category_id ORDER BY p.price DESC) AS price_rank
FROM products p
JOIN categories c ON c.category_id = p.category_id;

-- Report 4: price ranges
SELECT CASE
           WHEN price < 1000000  THEN 'Under 1M'
           WHEN price < 10000000 THEN '1M - 10M'
           ELSE 'Over 10M'
       END AS price_range,
       COUNT(*) AS product_count
FROM products
GROUP BY price_range;

-- Report 5: dashboard summary (one row)
SELECT COUNT(*)                         AS total_products,
       SUM(is_active = 1)               AS active_products,
       SUM(stock)                       AS total_units,
       SUM(price * stock)               AS inventory_value,
       ROUND(AVG(price), 2)             AS average_price
FROM products;

-- Report 6: top 3 products by calculated stock value
SELECT product_name, price * stock AS stock_value
FROM products
ORDER BY stock_value DESC
LIMIT 3;
