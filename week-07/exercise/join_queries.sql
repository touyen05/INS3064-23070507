/*
 * INS3064 - Week 07 - Exercise A: JOIN queries
 * Name: Do To Uyen | Student ID: 23070507
 * Six JOIN queries on shop_db (customers, orders, order_items, products).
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

CREATE TABLE customers (
    customer_id  INT AUTO_INCREMENT PRIMARY KEY,
    full_name    VARCHAR(100) NOT NULL,
    email        VARCHAR(150) NOT NULL UNIQUE,
    city         VARCHAR(80)  NULL
) ENGINE=InnoDB;

CREATE TABLE orders (
    order_id     INT AUTO_INCREMENT PRIMARY KEY,
    customer_id  INT NOT NULL,
    order_date   DATE NOT NULL,
    status       ENUM('pending','shipped','delivered','cancelled') NOT NULL DEFAULT 'pending',
    CONSTRAINT fk_orders_customer FOREIGN KEY (customer_id) REFERENCES customers(customer_id)
) ENGINE=InnoDB;

CREATE TABLE order_items (
    order_item_id  INT AUTO_INCREMENT PRIMARY KEY,
    order_id       INT NOT NULL,
    product_id     INT NOT NULL,
    quantity       INT NOT NULL,
    unit_price     DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_oi_order   FOREIGN KEY (order_id)   REFERENCES orders(order_id),
    CONSTRAINT fk_oi_product FOREIGN KEY (product_id) REFERENCES products(product_id)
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

INSERT INTO customers (full_name, email, city) VALUES
    ('Nguyen Van An',   'an@example.com',    'Hanoi'),
    ('Tran Thu Trang',  'trang@example.com', 'Da Nang'),
    ('Le Minh Duc',     'duc@example.com',   'Hanoi'),
    ('Pham Hong Anh',   'anh@example.com',   'Hue'),
    ('Hoang Mai Linh',  'linh@example.com',  'Hanoi'),
    ('Vu Quang Huy',    'huy@example.com',   'Can Tho');   -- never ordered

INSERT INTO orders (customer_id, order_date, status) VALUES
    (1, '2026-01-10', 'delivered'), (2, '2026-01-25', 'delivered'),
    (1, '2026-02-05', 'shipped'),   (3, '2026-02-18', 'delivered'),
    (4, '2026-03-02', 'delivered'), (2, '2026-03-15', 'cancelled'),
    (1, '2026-03-28', 'delivered'), (5, '2026-04-09', 'shipped'),
    (3, '2026-04-21', 'pending'),   (2, '2026-05-07', 'delivered'),
    (4, '2026-05-19', 'delivered'), (1, '2026-06-03', 'shipped'),
    (1, '2026-06-20', 'delivered');

INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
    (1, 1, 1, 22990000), (1, 8, 2, 190000),
    (2, 2, 1, 19990000), (2, 6, 1, 5990000),
    (3, 3, 1, 27990000),
    (4, 5, 1, 16990000), (4, 7, 1, 2490000),
    (5, 4, 1, 31990000),
    (6, 6, 2, 5990000),
    (7, 8, 5, 190000),   (7, 7, 2, 2490000),
    (8, 1, 1, 22990000), (8, 6, 1, 5990000),
    (9, 2, 1, 19990000),
    (10, 3, 1, 27990000),(10, 8, 3, 190000),
    (11, 5, 2, 16990000),
    (12, 6, 3, 5990000), (12, 7, 1, 2490000),
    (13, 5, 1, 16990000);

-- 1. INNER JOIN: every order with its customer
SELECT o.order_id, c.full_name, o.order_date, o.status
FROM orders o
INNER JOIN customers c ON c.customer_id = o.customer_id
ORDER BY o.order_id;

-- 2. LEFT JOIN: every product with its category name (even without a category)
SELECT p.product_name, c.category_name
FROM products p
LEFT JOIN categories c ON c.category_id = p.category_id
ORDER BY c.category_name, p.product_name;

-- 3. Empty categories: categories that have no products
SELECT c.category_name
FROM categories c
LEFT JOIN products p ON p.category_id = c.category_id
WHERE p.product_id IS NULL;

-- 4. Line items: order, customer, product, quantity and line total
SELECT o.order_id, c.full_name, p.product_name, oi.quantity, oi.quantity * oi.unit_price AS line_total
FROM order_items oi
JOIN orders o    ON o.order_id = oi.order_id
JOIN customers c ON c.customer_id = o.customer_id
JOIN products p  ON p.product_id = oi.product_id
ORDER BY o.order_id, p.product_name;

-- 5. Customer order counts (customers without orders show 0)
SELECT c.full_name, COUNT(o.order_id) AS order_count
FROM customers c
LEFT JOIN orders o ON o.customer_id = c.customer_id
GROUP BY c.customer_id, c.full_name
ORDER BY order_count DESC, c.full_name;

-- 6. Products that were never ordered
SELECT p.product_name
FROM products p
LEFT JOIN order_items oi ON oi.product_id = p.product_id
WHERE oi.order_item_id IS NULL;
