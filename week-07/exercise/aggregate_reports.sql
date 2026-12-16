/*
 * INS3064 - Week 07 - Exercise B: Aggregate reports
 * Name: Do To Uyen | Student ID: 23070507
 * Five reports with SUM, AVG, GROUP BY and HAVING. Cancelled orders are excluded from revenue.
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

-- 1. Revenue by category
SELECT c.category_name, SUM(oi.quantity * oi.unit_price) AS revenue
FROM order_items oi
JOIN orders o     ON o.order_id = oi.order_id
JOIN products p   ON p.product_id = oi.product_id
JOIN categories c ON c.category_id = p.category_id
WHERE o.status <> 'cancelled'
GROUP BY c.category_id, c.category_name
ORDER BY revenue DESC;

-- 2. Top 5 customers by total spending
SELECT cu.full_name, SUM(oi.quantity * oi.unit_price) AS total_spent
FROM customers cu
JOIN orders o        ON o.customer_id = cu.customer_id
JOIN order_items oi  ON oi.order_id = o.order_id
WHERE o.status <> 'cancelled'
GROUP BY cu.customer_id, cu.full_name
ORDER BY total_spent DESC
LIMIT 5;

-- 3. Average order value
SELECT ROUND(AVG(order_total), 2) AS average_order_value
FROM (
    SELECT o.order_id, SUM(oi.quantity * oi.unit_price) AS order_total
    FROM orders o
    JOIN order_items oi ON oi.order_id = o.order_id
    WHERE o.status <> 'cancelled'
    GROUP BY o.order_id
) AS totals;

-- 4. Monthly revenue
SELECT DATE_FORMAT(o.order_date, '%Y-%m') AS month, SUM(oi.quantity * oi.unit_price) AS revenue
FROM orders o
JOIN order_items oi ON oi.order_id = o.order_id
WHERE o.status <> 'cancelled'
GROUP BY month
ORDER BY month;

-- 5. HAVING: categories whose average product price is above 10 million
SELECT c.category_name, ROUND(AVG(p.price), 0) AS avg_price
FROM categories c
JOIN products p ON p.category_id = c.category_id
GROUP BY c.category_id, c.category_name
HAVING AVG(p.price) > 10000000;
