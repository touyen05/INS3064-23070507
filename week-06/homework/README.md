# Homework 06 — Online Bookstore Database Design

## Task
Design an online bookstore database (10 tables, M:N junctions for books↔authors and books↔categories), with an ERD and a 3NF explanation.

## Files
| File | Description |
|---|---|
| `bookstore_erd.md` | ERD (Mermaid) and design notes |
| `bookstore_db.sql` | Schema with constraints and sample data |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin → SQL tab (or Import).
3. Run `bookstore_db.sql` from top to bottom. It starts with `DROP DATABASE IF EXISTS`, so it can be re-run safely.
4. Check the result in the `homework06_bookstore` database.
5. View `bookstore_erd.md` on GitHub to see the rendered diagram.

## What I built
A normalised (3NF) schema with PK, FK, NOT NULL, UNIQUE, CHECK and DEFAULT constraints and sample data for every table.

## What I learned
I learned how to design a bookstore database with tables for books, authors, customers and orders, and how to draw an ERD to plan it first.
I practiced deciding which relationships are one-to-many versus many-to-many, like books and authors.
I understood why planning the ERD before writing SQL makes the CREATE TABLE statements much easier to write correctly.

## Problems and how I solved them
I was not sure how to represent the many-to-many relationship between books and authors. I solved it by creating a separate junction table (book_authors) that links book IDs and author IDs together.

## Demo video
https://youtu.be/X86H5wkyr88
