# Homework 09 — Robust Calculator

## Task
Build a calculator that handles invalid input and errors safely (validation, error handling, logging).

## Files
| File | Description |
|---|---|
| `calculator.php` | Calculator page with validation and error handling |
| `.htaccess` | Blocks public access to the error log |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Open `http://localhost/INS3064-23070507/week-09/homework/calculator.php`.

## What I built
A calculator that validates input, handles errors such as division by zero, hides raw PHP errors from visitors and logs them to a protected file.

## What I learned
I learned how to validate user input properly instead of letting PHP throw raw warnings, for example checking for division by zero before doing the calculation.
I practiced hiding PHP's default error messages from visitors with error_reporting and display_errors settings, so users only see a friendly message.
I learned how to log errors to a file instead of showing them on the page, and how to protect that log file from public access with .htaccess.

## Problems and how I solved them
At first my error log file was publicly accessible if someone guessed its URL. I fixed it by adding a .htaccess file in the same folder that denies all direct access to it.

## Demo video
https://youtu.be/yb_e0-fQ7HI
