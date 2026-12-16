# Homework 14 — Security Methods

## Task
Harden the product app: CSRF protection, XSS escaping, prepared statements, security headers, rate limiting and safe uploads.

## Files
| File | Description |
|---|---|
| `app/core/Csrf.php` | CSRF tokens |
| `app/core/Security.php` | Security headers |
| `app/core/RateLimiter.php` | Login rate limiting |
| `SECURITY_CHECKLIST.md` | Security audit checklist |
| `sql/schema.sql` | `product_app_hw14` database with demo products |

## How to run
1. Start Apache and MySQL in XAMPP (Apache must allow `.htaccess`).
2. Import `sql/schema.sql` in phpMyAdmin.
3. Open `http://localhost/INS3064-23070507/week-14/homework/public/index.php` and register a demo account.

## What I built
The Homework 13 app with CSRF tokens, output escaping, security headers, login rate limiting and hardened file uploads.

## What I learned
I learned how CSRF tokens work: generating a random token per session and checking it on every form submission to block requests from other sites.
I practiced adding HTTP security headers like X-Frame-Options and X-Content-Type-Options to reduce common attacks such as clickjacking.
I learned how to limit login attempts per user to slow down brute-force attacks, building on the rate limiting idea from Week 9.

## Problems and how I solved them
My forms stopped working after adding CSRF protection because I forgot to include the hidden token field in one of the forms. I fixed it by adding the CSRF token input to every form and checking it in the matching controller action.

## Demo video
https://youtu.be/adFCYv9q8E0
