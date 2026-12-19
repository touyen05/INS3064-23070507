# Week 02 — Exercise: Programming with PHP

## Task
Exercise A `bmi.php`, B `multiplication.php`, C (bonus) `primes.php`.

## Files
| File | Description |
|---|---|
| `bmi.php` | BMI calculator with categories and 3 test cases |
| `multiplication.php` | 2-9 multiplication table with nested for loops |
| `primes.php` | isPrime() function and a 5-column prime grid (bonus) |

## How to run
1. Start Apache in XAMPP.
2. Open `http://localhost/INS3064-23070507/week-02/exercise/bmi.php`.
3. Open `multiplication.php` and `primes.php` the same way.

## What I built
A BMI calculator with input validation, a coloured multiplication table, and a prime number grid with twin primes highlighted.

## What I learned
I practiced nested for loops to build the multiplication table, where the outer loop controls the row and the inner loop controls the column.
I learned how to write a small function to check if a number is prime, by testing divisibility up to the square root of the number.
I understood how simple conditionals (if) can be used to highlight specific table cells, like multiples of 10 or perfect squares.

## Problems and how I solved them
My prime checker was marking 1 as a prime number, which is wrong. I fixed it by adding a check that returns false immediately when the number is less than 2.

## Demo video
https://youtu.be/uHjVxkn67ho
