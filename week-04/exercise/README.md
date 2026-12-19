# Week 04 — Exercise: Introduction to MySQL

## Task
Exercise A `student_management`, B `shop_db`, C (bonus) `library_db`.

## Files
| File | Description |
|---|---|
| `student_management.sql` | classes and students (ON DELETE SET NULL) |
| `shop_db.sql` | categories and products |
| `library_db.sql` | books, members, borrowings (bonus) |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin → SQL tab.
3. Run each file from top to bottom (`student_management.sql`, `shop_db.sql`, `library_db.sql`). Every file starts with `DROP DATABASE IF EXISTS`, so it can be re-run safely.

## What I built
Three small databases with primary keys, foreign keys, UNIQUE, ENUM, DECIMAL and default values, plus sample data.

## What I learned
I practiced writing CREATE TABLE statements with primary keys and foreign keys to connect related tables, such as students and library, and shop.
I learned the importance of adding DROP DATABASE IF EXISTS before CREATE DATABASE so the script can be run again without errors.
I understood how choosing the right data types (INT, VARCHAR, DATE) affects how the database stores and validates data.

## Problems and how I solved them
When I ran my script a second time, MySQL gave an error that the database already existed. I fixed it by adding DROP DATABASE IF EXISTS at the start of each script.

## Demo video
https://youtu.be/6gocdmxZm8U
