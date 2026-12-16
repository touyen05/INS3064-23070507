# Homework 04 — University Database

## Task
Create a University Course Registration database with departments, instructors, students, courses, semesters and enrollments, plus sample data.

## Files
| File | Description |
|---|---|
| `university_db.sql` | Schema (6 tables, constraints) and sample data |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin → SQL tab (or Import).
3. Run `university_db.sql` from top to bottom. It starts with `DROP DATABASE IF EXISTS`, so it can be re-run safely.
4. Check the result in the `university_db` database.

## What I built
A re-runnable SQL script that creates 6 related tables with primary/foreign keys, a CHECK constraint on grades and Vietnamese sample data.

## What I learned
I learned how to design a university database with tables for students, courses and enrollments, connected with foreign keys.
I practiced normalizing data so that information like course names is not repeated in every row.
I understood why foreign key constraints help keep data consistent between related tables.

## Problems and how I solved them
I initially got a foreign key constraint error because I tried to create the enrollments table before the students and courses tables existed. I solved it by creating the tables in the correct order, parent tables first.

## Demo video
https://youtu.be/eHEQiqOfg0o
