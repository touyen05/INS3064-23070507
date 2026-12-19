# Week 03 — Homework 03: Registration Flow

## Task
Three-step flow with sessions: register, survey, summary.

## Files
| File | Description |
|---|---|
| `register.php` | Step 1: validated registration form |
| `survey.php` | Step 2: language, level and interests |
| `summary.php` | Step 3: summary with Start Over button |

## How to run
1. Start Apache in XAMPP.
2. Open `http://localhost/INS3064-23070507/week-03/homework/register.php`.
3. Fill in the form; you are redirected to `survey.php` and then `summary.php`.

## What I built
A multi-page form that keeps data in $_SESSION, validates on the server, redirects when data is missing and destroys the session on Start Over.

## What I learned
I learned how to pass data between several pages using PHP sessions, so the survey and summary pages can use what was entered on the registration page.
I practiced validating a multi-step form, including checking that the password and confirm password fields match.
I learned how to use session_destroy() to let the user start over and clear previously entered data.

## Problems and how I solved them
After submitting the survey, the summary page showed empty values. I solved it because I had forgotten to call session_start() at the top of summary.php, so it could not read the session data from the previous pages.

## Demo video
https://youtu.be/Q9XfIYimm54
