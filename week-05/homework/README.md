# Homework 05 — SQL Queries

## Task
Write 10 queries on the Homework 04 `university_db` database, each with a purpose comment and an expected-output block.

## Files
| File | Description |
|---|---|
| `university_queries.sql` | 10 commented queries (SELECT, WHERE, ORDER BY, LIMIT, LIKE, GROUP BY/HAVING, JOINs) |

## How to run
1. Import `week-04/homework/university_db.sql` first.
2. In phpMyAdmin run `university_queries.sql` (it starts with `USE university_db;`).
3. Compare each result with the expected-output comment above the query.

## What I built
Ten queries from basic SELECT to a multi-table JOIN, each documented with its purpose and expected result.

## What I learned
I learned how to combine data from multiple tables using JOIN to answer questions that need information from more than one table.
I practiced using GROUP BY with aggregate functions to summarize university data, like counting students per course.
I understood the difference between INNER JOIN and LEFT JOIN when some related rows might be missing.

## Problems and how I solved them
My JOIN query was returning duplicate rows. I solved it by checking my join condition more carefully and making sure I was joining on the correct matching columns.

## Demo video
https://youtu.be/eyz01X2-Bx0
