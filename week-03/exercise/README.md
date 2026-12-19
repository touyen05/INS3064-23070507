# Week 03 — Exercise: Dynamic Websites and Forms

## Task
Exercise A `contact.php`, B `calculator.php`, C (bonus) `login.php`.

## Files
| File | Description |
|---|---|
| `contact.php` | POST form with server-side validation, errors and kept values |
| `calculator.php` | Two numbers and an operator, division-by-zero check |
| `login.php` | Session login that locks after 3 failed attempts (bonus) |

## How to run
1. Start Apache in XAMPP.
2. Open `http://localhost/INS3064-23070507/week-03/exercise/contact.php`.
3. Open `calculator.php` and `login.php` (admin / 123456) the same way.

## What I built
Three form pages that validate input on the server, escape output with htmlspecialchars() and keep user values after submit.

## What I learned
I learned how to validate form input on the server side with filter_var(), for example checking that an email address has a valid format.
I practiced handling division by zero in the calculator by checking the second number before dividing and showing an error message instead of crashing.
I learned how to use a session variable as a counter to lock the login form after 3 failed attempts.

## Problems and how I solved them
My calculator crashed with a warning when dividing by zero. I solved it by checking if the second number is 0 before doing the division and showing a friendly error message instead.

## Demo video
https://youtu.be/ANasgh1pQoo
