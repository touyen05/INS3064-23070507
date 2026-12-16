# Homework 11 — Contact Manager (OOP + MVC)

## Task
Refactor Homework 10 into PHP OOP with MVC, a router and class autoloading.

## Files
| File | Description |
|---|---|
| `public/index.php` | Front controller and autoloader |
| `app/core/` | Database (PDO singleton) and Router |
| `app/models/` | ContactModel and base Model |
| `app/controllers/` | ContactController |
| `app/views/contacts/` | index, form, delete views |
| `config/database.php` | DB settings |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Import `week-10/homework/sql/schema.sql` (database `contact_manager`).
3. Open `http://localhost/INS3064-23070507/week-11/homework/public/index.php`.

## What I built
The Homework 10 app split into models, views and controllers with a front controller, router and PDO singleton.

## What I learned
I learned the basic idea of MVC: separating the code that talks to the database (models), the code that decides what to do (controllers) and the code that displays HTML (views).
I practiced writing a simple front controller and router that decides which controller method to call based on the URL.
I learned how to use a PDO singleton so the whole application shares one database connection instead of creating a new one everywhere.

## Problems and how I solved them
After splitting the code into MVC, my classes were not found automatically. I fixed it by writing a simple autoloader in the front controller that maps class names to their file paths.

## Demo video
https://youtu.be/Z-e7UOmBRXU
