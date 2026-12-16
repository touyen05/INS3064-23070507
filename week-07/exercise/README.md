# Week 07 — Exercise: Advanced SQL

## Task
Exercise A JOIN queries, B aggregate reports, C (bonus) complex queries on `shop_db`.

## Files
| File | Description |
|---|---|
| `join_queries.sql` | Six JOIN queries |
| `aggregate_reports.sql` | Five aggregate reports with GROUP BY and HAVING |
| `complex_queries.sql` | Month-over-month growth and customers who bought every category (bonus) |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin → SQL tab.
3. Run each file from top to bottom (`join_queries.sql`, `aggregate_reports.sql`, `complex_queries.sql`). Every file starts with `DROP DATABASE IF EXISTS`, so it can be re-run safely.

## What I built
Each file builds shop_db with customers, orders and order_items, then runs the queries.

## What I learned
I practiced writing JOIN queries across multiple tables to answer more complex questions.
I learned how to use GROUP BY together with HAVING to filter grouped results, for example finding customers with more than a certain number of orders.
I got my first experience with subqueries, using a query inside another query's WHERE clause.

## Problems and how I solved them
My HAVING clause was not filtering correctly because I used WHERE instead of HAVING on an aggregated column. I solved it by learning that HAVING must be used to filter after GROUP BY, while WHERE filters before grouping.

## Demo video
TODO: paste YouTube link
