# Homework 10 — PHP & MySQL Contact Manager

## Task
Build a contact manager with PDO: add, list/search/sort, edit and delete contacts.

## Files
| File | Description |
|---|---|
| `config.php` | PDO connection |
| `index.php` | List with search, sort and paging |
| `add.php` | Add contact with validation |
| `edit.php` | Edit contact |
| `delete.php` | Delete contact |
| `style.css` | Styles |
| `sql/schema.sql` | `contact_manager` database (rebuilt from the columns used in the code) |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Import `sql/schema.sql` in phpMyAdmin.
3. Open `http://localhost/INS3064-23070507/week-10/homework/index.php`.

## What I built
A CRUD app using PDO prepared statements, server-side validation, duplicate-email check and output escaping.

## What I learned
I learned how to connect to MySQL from PHP using PDO instead of the older mysqli functions, and why PDO prepared statements protect against SQL injection.
I practiced building a full CRUD flow: listing contacts with search and sort, adding, editing and deleting them.
I learned to check for a duplicate email before inserting a new contact, and to escape output with htmlspecialchars to prevent XSS.

## Problems and how I solved them
My search feature was not working with LIKE queries because I forgot to wrap the search term with % wildcards. I fixed it by concatenating % on both sides of the bound parameter before binding it to the prepared statement.

## Demo video
https://youtu.be/EETQ2umOxMU
