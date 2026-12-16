# Homework 07 — Bookstore Queries

## Task
Write 10 advanced queries on the Homework 06 bookstore: JOINs, GROUP BY, subqueries, HAVING, a view and a monthly revenue report.

## Files
| File | Description |
|---|---|
| `bookstore_queries.sql` | 10 numbered queries incl. view `v_book_sales_summary` |

## How to run
1. Import `week-06/homework/bookstore_db.sql` first.
2. Run `bookstore_queries.sql` in phpMyAdmin (database `homework06_bookstore`).
3. Compare each result with its expected-output comment.

## What I built
Ten numbered queries using explicit JOINs (no `SELECT *`), subqueries, HAVING, a reporting view and a month-by-month revenue report.

## What I learned
I learned how to write 10 different advanced SQL queries on the bookstore database, combining JOIN, GROUP BY and views.
I practiced creating a SQL view (v_book_sales_summary) to simplify a complex query that I reuse often.
I understood why selecting specific columns is better practice than using SELECT * when querying a view.

## Problems and how I solved them
My query using SELECT * from the view returned extra columns I did not need and made the output confusing. I solved it by replacing SELECT * with an explicit list of the columns I actually wanted.

## Demo video
https://youtu.be/6fFUY_EL0YY
