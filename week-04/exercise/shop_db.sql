/*
 * INS3064 - Week 04 - Exercise B: shop_db
 * Name: Do To Uyen | Student ID: 23070507
 * Categories and products.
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

-- Bonus: sample data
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

SELECT * FROM products;
