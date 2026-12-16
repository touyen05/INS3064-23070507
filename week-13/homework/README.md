# Homework 13 — Product Studio (Authentication)

## Task
Add registration, login/logout, sessions, a profile page, change password and Remember me to the product app.

## Files
| File | Description |
|---|---|
| `app/core/Auth.php` | Session and remember-me handling |
| `app/controllers/AuthController.php` | Register, login, logout |
| `app/controllers/UserController.php` | Profile and change password |
| `sql/schema.sql` | `product_app_hw13` database |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Import `sql/schema.sql` in phpMyAdmin.
3. Open `http://localhost/INS3064-23070507/week-13/homework/public/index.php` and register an account.

## What I built
A session-based login system that protects product and category pages and lets users update their email and password.

## What I learned
I learned how to implement registration and login with password hashing using PHP's password_hash and password_verify functions instead of storing plain text passwords.
I practiced using PHP sessions to keep a user logged in and to protect pages so only logged-in users can access the product management pages.
I learned how a 'Remember me' feature works using a long-lived cookie together with a token stored in the database.

## Problems and how I solved them
My protected pages were still accessible without logging in. I fixed it by adding a check at the top of each controller that redirects to the login page if no user is stored in the session.

## Demo video
https://youtu.be/F0JKLmzoCrM
