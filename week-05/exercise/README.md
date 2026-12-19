# Week 05 — Exercise: Introduction to SQL

## Task
Exercise A basic CRUD, B advanced queries, C (bonus) reporting on `shop_db`.

## Files
| File | Description |
|---|---|
| `crud_basic.sql` | INSERT 10 products, WHERE, BETWEEN, LIKE, IN, UPDATE, DELETE |
| `advanced_queries.sql` | ORDER BY, LIMIT/OFFSET, COUNT, AVG/MIN/MAX, SUM, HAVING |
| `reporting.sql` | Six reports with CASE and window functions (bonus) |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin → SQL tab.
3. Run each file from top to bottom (`crud_basic.sql`, `advanced_queries.sql`, `reporting.sql`). Every file starts with `DROP DATABASE IF EXISTS`, so it can be re-run safely.

## What I built
Query practice on the shop_db products table, from basic CRUD to grouped reports.

## What I learned
I practiced basic CRUD operations in SQL: INSERT to add data, UPDATE to change it, and DELETE to remove it.
I learned how to write more advanced SELECT queries using WHERE, ORDER BY and LIKE to filter and sort results.
I understood how to summarize data for a report using GROUP BY together with aggregate functions like COUNT and SUM.

## Problems and how I solved them
One of my UPDATE statements changed every row instead of just one. I solved it by always double-checking that I added a WHERE clause before running UPDATE or DELETE.

## Demo video
https://youtu.be/GN1-wov_Aj0
