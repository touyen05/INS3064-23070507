# Week 06 — Exercise: Database Design

## Task
Exercise A blog database, B e-commerce database, C (bonus) normalisation.

## Files
| File | Description |
|---|---|
| `blog_db.sql` | blog_users, categories, posts, comments, tags, post_tags |
| `ecommerce_db.sql` | customers, categories, products, orders, order_items |
| `normalize.sql` | Flat table split into 4 normalised tables (bonus) |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin → SQL tab.
3. Run each file from top to bottom (`blog_db.sql`, `ecommerce_db.sql`, `normalize.sql`). Every file starts with `DROP DATABASE IF EXISTS`, so it can be re-run safely.

## What I built
Three designs with InnoDB tables, ON DELETE rules, a composite-key junction table, purchase-time price in order_items, and a flat table normalised to 3NF.

## What I learned
I practiced designing database schemas for a blog and an e-commerce site, thinking about which entities need their own table.
I learned the basic idea of normalization: splitting repeated data into separate tables and linking them with foreign keys.
I understood how normalizing data avoids storing the same information multiple times and makes updates easier.

## Problems and how I solved them
My first e-commerce design repeated the category name in every product row. I solved it by creating a separate categories table and linking products to it with a category_id foreign key.

## Demo video
https://youtu.be/3gkYNb1omRk
