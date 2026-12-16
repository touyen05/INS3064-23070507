/*
 * INS3064 - Week 06 - Exercise B: E-commerce database design
 * Name: Do To Uyen | Student ID: 23070507
 * customers, categories, products, orders and order_items (purchase-time price).
 * Re-runnable: starts with DROP DATABASE IF EXISTS.
 */

DROP DATABASE IF EXISTS ecommerce_db;
CREATE DATABASE ecommerce_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ecommerce_db;

CREATE TABLE customers (
    customer_id  INT AUTO_INCREMENT PRIMARY KEY,
    full_name    VARCHAR(100) NOT NULL,
    email        VARCHAR(150) NOT NULL UNIQUE,
    address      VARCHAR(255) NULL
) ENGINE=InnoDB;

CREATE TABLE categories (
    category_id    INT AUTO_INCREMENT PRIMARY KEY,
    category_name  VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE products (
    product_id    INT AUTO_INCREMENT PRIMARY KEY,
    category_id   INT NULL,
    product_name  VARCHAR(150) NOT NULL,
    price         DECIMAL(10,2) NOT NULL CHECK (price >= 0),
    stock         INT NOT NULL DEFAULT 0,
    CONSTRAINT fk_prod_cat FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE orders (
    order_id     INT AUTO_INCREMENT PRIMARY KEY,
    customer_id  INT NOT NULL,
    order_date   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status       ENUM('pending','shipped','delivered','cancelled') NOT NULL DEFAULT 'pending',
    CONSTRAINT fk_orders_customer FOREIGN KEY (customer_id) REFERENCES customers(customer_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- unit_price stores the price at the time of purchase, so later price changes
-- in products do not rewrite old orders.
CREATE TABLE order_items (
    order_id    INT NOT NULL,
    product_id  INT NOT NULL,
    quantity    INT NOT NULL CHECK (quantity > 0),
    unit_price  DECIMAL(10,2) NOT NULL,
    PRIMARY KEY (order_id, product_id),
    CONSTRAINT fk_oi_order   FOREIGN KEY (order_id)   REFERENCES orders(order_id)     ON DELETE CASCADE,
    CONSTRAINT fk_oi_product FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO customers (full_name, email, address) VALUES ('Nguyen Van An', 'an@example.com', 'Hanoi');
INSERT INTO categories (category_name) VALUES ('Phones');
INSERT INTO products (category_id, product_name, price, stock) VALUES (1, 'iPhone 15', 22990000, 10);
INSERT INTO orders (customer_id, status) VALUES (1, 'pending');
INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (1, 1, 2, 22990000);

SELECT o.order_id, c.full_name, p.product_name, oi.quantity, oi.unit_price
FROM orders o
JOIN customers c   ON c.customer_id = o.customer_id
JOIN order_items oi ON oi.order_id = o.order_id
JOIN products p    ON p.product_id = oi.product_id;
