# Homework 12 — Product Studio (CRUD)

## Task
Build a product management system with MVC and PDO: product and category CRUD, image upload, search, filter and paging.

## Files
| File | Description |
|---|---|
| `public/index.php` | Front controller |
| `app/` | Core, models, controllers and views |
| `sql/schema.sql` | `product_app` database |
| `config/database.php` | DB settings |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Import `sql/schema.sql` in phpMyAdmin.
3. Open `http://localhost/INS3064-23070507/week-12/homework/public/index.php`.

## What I built
Product and category CRUD with validated image upload (type and size checks, random file names), search, category filter and 10 items per page.

## What I learned
I learned how to handle file uploads safely in PHP: checking the file type and size, and renaming the file randomly so users cannot guess or overwrite other files.
I practiced building search, category filtering and pagination together in one product listing page.
I learned how to organize a bigger MVC project with separate models and controllers for products and categories.

## Problems and how I solved them
My image upload first accepted any file type, which was a security risk. I fixed it by checking the uploaded file's MIME type and extension against an allow-list before moving it to the uploads folder.

## Demo video
https://youtu.be/a6J2H86VzWk
