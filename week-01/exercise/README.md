# Week 01 — Exercise: Introduction to PHP

## Task
Exercise A `hello.php`, B `personal.php` and C (bonus) `greeting.php`.

## Files
| File | Description |
|---|---|
| `hello.php` | echo/print and comments |
| `personal.php` | Personal info page with variables, array, date() and foreach |
| `greeting.php` | Greeting by hour using date('G') (bonus) |

## How to run
1. Start Apache in XAMPP.
2. Open `http://localhost/INS3064-23070507/week-01/exercise/hello.php`.
3. Open `personal.php` and `greeting.php` the same way.

## What I built
Three small PHP pages: output and comments, a styled HTML5 page driven by variables and a foreach loop, and a time-based greeting.

## What I learned
I practiced the basics of PHP syntax: variables, string concatenation with the . operator, and printing output with echo.
I learned how to use PHP's built-in date() function to get the current hour and change what the page shows based on that value.
I saw how if-elseif-else chains let a page react differently depending on a condition, instead of always showing the same content.

## Problems and how I solved them
At first greeting.php always showed the same greeting no matter what time it was, because I was comparing the hour as a string instead of a number. I fixed it by casting the hour to an integer before comparing it in the if-elseif chain.

## Demo video
https://youtu.be/y9kQqbTip04
