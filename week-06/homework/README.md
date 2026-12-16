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
TODO: write 2-3 sentences in your own words.

## Problems and how I solved them
TODO: describe one real problem you hit and how you solved it.

## Demo video
TODO: paste YouTube link
