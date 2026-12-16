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
TODO: write 2-3 sentences in your own words.

## Problems and how I solved them
TODO: describe one real problem you hit and how you solved it.

## Demo video
TODO: paste YouTube link
