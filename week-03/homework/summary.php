<?php
// INS3064 - Week 03 - Homework 03 (step 3 of 3): summary.php
session_start();

// Start Over: destroy the whole session and go back to step 1.
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["restart"])) {
    $_SESSION = [];
    session_destroy();
    header("Location: register.php");
    exit;
}

// The survey step must be finished first.
if (empty($_SESSION["register"]) || empty($_SESSION["register"]["language"])) {
    header("Location: register.php");
    exit;
}

function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
}

$d = $_SESSION["register"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Summary</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 460px; margin: 40px auto; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #ecf0f1; width: 40%; }
        .thanks { background: #d4edda; padding: 12px; border-radius: 6px; }
        button { margin-top: 16px; padding: 8px 18px; }
    </style>
</head>
<body>
    <h1>Step 3: Summary</h1>
    <p class="thanks">Thank you, <?= e($d["name"]) ?>! Your answers are saved below.</p>
    <table>
        <tr><th>Name</th><td><?= e($d["name"]) ?></td></tr>
        <tr><th>Email</th><td><?= e($d["email"]) ?></td></tr>
        <tr><th>Age</th><td><?= (int) $d["age"] ?></td></tr>
        <tr><th>Gender</th><td><?= e($d["gender"]) ?></td></tr>
        <tr><th>Favourite language</th><td><?= e($d["language"]) ?></td></tr>
        <tr><th>Experience</th><td><?= e($d["level"]) ?></td></tr>
        <tr><th>Interests</th><td><?= e(implode(", ", $d["interests"])) ?></td></tr>
    </table>
    <form method="post">
        <button type="submit" name="restart" value="1">Start Over</button>
    </form>
</body>
</html>
