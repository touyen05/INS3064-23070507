# Week 01 — Homework 01: Portfolio

## Task
Build a single-file personal portfolio page in PHP.

## Files
| File | Description |
|---|---|
| `portfolio.php` | Portfolio page with inline CSS |

## How to run
1. Start Apache in XAMPP.
2. Open `http://localhost/INS3064-23070507/week-01/homework/portfolio.php`.

## What I built
A one-file portfolio with name, student ID, bio, education, skills with levels, hobbies and a Last updated timestamp (d M Y, H:i).

## What I learned
I learned how to store related data in PHP arrays (for education, skills and hobbies) and loop over them with foreach instead of repeating HTML by hand.
I practiced mixing PHP and HTML in one file, using short echo tags to print dynamic values inside the markup.
I learned that date() needs date_default_timezone_set() first, otherwise the 'Last updated' time does not match my real local time.

## Problems and how I solved them
My 'Last updated' timestamp was showing a time several hours behind my real time. I solved it by adding date_default_timezone_set("Asia/Ho_Chi_Minh") at the top of the file before calling date().

## Demo video
https://youtu.be/Jc122V4iR-c
