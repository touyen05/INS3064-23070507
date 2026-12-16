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
TODO: write 2-3 sentences in your own words.

## Problems and how I solved them
TODO: describe one real problem you hit and how you solved it.

## Demo video
TODO: paste YouTube link
