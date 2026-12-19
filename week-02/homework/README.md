# Week 02 — Homework 02: Grade Calculator

## Task
Compute average, highest, lowest and letter grade for 5 students and rank them.

## Files
| File | Description |
|---|---|
| `grade_calculator.php` | Grade report table with 2+ functions and edge cases |

## How to run
1. Start Apache in XAMPP.
2. Open `http://localhost/INS3064-23070507/week-02/homework/grade_calculator.php`.

## What I built
A ranked HTML table sorted by average with coloured letter grades. Edge cases covered: identical scores, a zero and a perfect 100.

## What I learned
I learned how to store multiple students and their scores in a PHP array of arrays, then loop through it with foreach to calculate statistics.
I practiced calculating an average with array_sum() and count(), and finding the highest and lowest value with max() and min().
I learned how to turn a numeric average into a letter grade using an if-elseif chain.

## Problems and how I solved them
My average calculation was giving a wrong result because I divided by the wrong count. I fixed it by making sure I used count() on the same scores array I summed with array_sum().

## Demo video
https://youtu.be/fxX-O7WFHdY
